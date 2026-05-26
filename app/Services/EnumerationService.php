<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Market;
use App\Models\MarketLine;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EnumerationService
{
    public function __construct(
        private readonly ShopNumberGenerator $numberGenerator,
        private readonly ShopPhotoService    $photoService,
        private readonly QrCodeService       $qrCodeService,
    ) {}

    /**
     * Create a new enumerated shop with geometry, QR code, and photos.
     */
    public function createShop(array $data, User $enumerator): Shop
    {
        $market = Market::findOrFail($data['market_id']);
        $line   = MarketLine::findOrFail($data['market_line_id']);

        return DB::transaction(function () use ($data, $enumerator, $market, $line) {
            $shopNumber = $this->numberGenerator->generate($market, $line);
            $qrString   = $this->numberGenerator->generateQrString($shopNumber);

            $shop = Shop::create([
                'shop_number'       => $shopNumber,
                'market_id'         => $market->id,
                'market_line_id'    => $line->id,
                'shop_category_id'  => $data['category_id'],
                'owner_name'        => $data['owner_name'],
                'owner_phone'       => $data['owner_phone'],
                'owner_email'       => $data['owner_email'] ?? null,
                'owner_nin'         => $data['owner_nin'] ?? null,
                'business_name'     => $data['business_name'] ?? null,
                'dimensions_length' => $data['dimensions_length'],
                'dimensions_width'  => $data['dimensions_width'],
                'qr_code_string'    => $qrString,
                'enumeration_date'  => now()->toDateString(),
                'enumerator_id'     => $enumerator->enumerator?->id,
                'status'            => 'active',
            ]);

            // Set PostGIS geometry (MySQL 8)
            $shop->setGeometry(
                (float) $data['geometry']['lat'],
                (float) $data['geometry']['lng']
            );

            // Generate QR code image
            $this->qrCodeService->generateForShop($shop);

            // Store photos if provided
            if (! empty($data['photos'])) {
                $this->photoService->store($shop, $data['photos']);
            }

            AuditLog::record('shop_created', $shop, [], [
                'shop_number' => $shopNumber,
                'market'      => $market->code,
                'line'        => $line->code,
            ]);

            return $shop->load(['market', 'line', 'category', 'photos', 'enumerator']);
        });
    }

    /**
     * Update an existing shop.
     */
    public function updateShop(Shop $shop, array $data, User $actor): Shop
    {
        return DB::transaction(function () use ($shop, $data, $actor) {
            $old = $shop->only([
                'owner_name', 'owner_phone', 'owner_email',
                'dimensions_length', 'dimensions_width', 'status',
            ]);

            $shop->update(array_filter([
                'shop_category_id'  => $data['category_id'] ?? null,
                'owner_name'        => $data['owner_name'] ?? null,
                'owner_phone'       => $data['owner_phone'] ?? null,
                'owner_email'       => $data['owner_email'] ?? null,
                'owner_nin'         => $data['owner_nin'] ?? null,
                'business_name'     => $data['business_name'] ?? null,
                'dimensions_length' => $data['dimensions_length'] ?? null,
                'dimensions_width'  => $data['dimensions_width'] ?? null,
                'status'            => $data['status'] ?? null,
            ], fn ($v) => $v !== null));

            if (isset($data['geometry'])) {
                $shop->setGeometry(
                    (float) $data['geometry']['lat'],
                    (float) $data['geometry']['lng']
                );
            }

            if (! empty($data['photos'])) {
                $this->photoService->store($shop, $data['photos']);
            }

            AuditLog::record('shop_updated', $shop, $old, array_filter($data, fn ($k) => $k !== 'photos', ARRAY_FILTER_USE_KEY));

            return $shop->fresh(['market', 'line', 'category', 'photos', 'enumerator']);
        });
    }

    /**
     * Bulk create shops from offline sync queue.
     * Each item in $items is the same shape as createShop $data.
     * Returns ['created' => [], 'failed' => []]
     */
    public function bulkSync(array $items, User $enumerator): array
    {
        $created = [];
        $failed  = [];

        foreach ($items as $index => $item) {
            try {
                // Skip if phone already exists (duplicate from offline queue)
                if (Shop::where('owner_phone', $item['owner_phone'])->exists()) {
                    $failed[] = ['index' => $index, 'reason' => 'Phone number already registered', 'data' => $item];
                    continue;
                }

                $created[] = $this->createShop($item, $enumerator);
            } catch (\Throwable $e) {
                $failed[] = ['index' => $index, 'reason' => $e->getMessage(), 'data' => $item];
            }
        }

        return ['created' => $created, 'failed' => $failed];
    }
}
