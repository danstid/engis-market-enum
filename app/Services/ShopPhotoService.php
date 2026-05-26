<?php

namespace App\Services;

use App\Models\Shop;
use App\Models\ShopPhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ShopPhotoService
{
    private const MAX_PHOTOS = 5;
    private const DISK       = 'public';

    /**
     * Store uploaded photos for a shop.
     * Returns array of created ShopPhoto models.
     *
     * @param  UploadedFile[]  $files
     * @return ShopPhoto[]
     */
    public function store(Shop $shop, array $files): array
    {
        $existing = $shop->photos()->count();
        $slots    = self::MAX_PHOTOS - $existing;

        if ($slots <= 0) {
            return [];
        }

        $files   = array_slice($files, 0, $slots);
        $created = [];
        $order   = $existing;

        foreach ($files as $file) {
            $path = $file->store(
                "shops/{$shop->market_id}/{$shop->shop_number}",
                self::DISK
            );

            $created[] = ShopPhoto::create([
                'shop_id'    => $shop->id,
                'path'       => $path,
                'disk'       => self::DISK,
                'size'       => $file->getSize(),
                'mime_type'  => $file->getMimeType(),
                'sort_order' => $order++,
            ]);
        }

        return $created;
    }

    /**
     * Delete all photos for a shop from disk and database.
     */
    public function deleteAll(Shop $shop): void
    {
        foreach ($shop->photos as $photo) {
            Storage::disk($photo->disk)->delete($photo->path);
            $photo->delete();
        }
    }

    /**
     * Delete a single photo.
     */
    public function delete(ShopPhoto $photo): void
    {
        Storage::disk($photo->disk)->delete($photo->path);
        $photo->delete();
    }
}
