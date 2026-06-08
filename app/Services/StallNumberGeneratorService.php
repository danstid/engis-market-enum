<?php

namespace App\Services;

use App\Models\MarketLine;
use App\Models\Stall;
use Illuminate\Support\Facades\DB;

class StallNumberGeneratorService
{
    /**
     * Generate next stall number for a line.
     * Format: {LINE_CODE}-{SEQUENCE} e.g. A-001
     * Sequence never reuses deleted numbers (uses withTrashed count).
     */
    public function generate(MarketLine $line): string
    {
        $sequence = DB::transaction(function () use ($line) {
            $count = Stall::withTrashed()
                ->where('market_line_id', $line->id)
                ->lockForUpdate()
                ->count();

            return $count + 1;
        });

        return strtoupper($line->code) . '-' . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }
}
