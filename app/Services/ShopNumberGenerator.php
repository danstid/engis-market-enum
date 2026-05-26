<?php

namespace App\Services;

use App\Models\Market;
use App\Models\MarketLine;
use App\Models\Shop;
use Illuminate\Support\Facades\DB;

class ShopNumberGenerator
{
    /**
     * Generate shop number: OGB-L05-00234
     *
     * Format: {MARKET_CODE}-L{LINE_NUMBER_PADDED}-{SEQUENCE_PADDED}
     */
    public function generate(Market $market, MarketLine $line): string
    {
        $marketCode = strtoupper($market->code);
        $lineNumber = str_pad($line->line_number, 2, '0', STR_PAD_LEFT);

        // Get next sequence for this market+line combination (with lock to prevent race conditions)
        $sequence = DB::transaction(function () use ($market, $line) {
            $count = Shop::withTrashed()
                ->where('market_id', $market->id)
                ->where('market_line_id', $line->id)
                ->lockForUpdate()
                ->count();

            return $count + 1;
        });

        $sequencePadded = str_pad($sequence, 5, '0', STR_PAD_LEFT);

        return "{$marketCode}-L{$lineNumber}-{$sequencePadded}";
    }

    /**
     * Generate QR code string: ENGIS-{shop_number}-{uuid_segment}
     */
    public function generateQrString(string $shopNumber): string
    {
        $uuid = strtoupper(substr(str_replace('-', '', \Illuminate\Support\Str::uuid()->toString()), 0, 12));

        return "ENGIS-{$shopNumber}-{$uuid}";
    }
}
