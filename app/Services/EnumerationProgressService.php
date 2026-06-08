<?php

namespace App\Services;

use App\Models\Market;
use App\Models\Stall;

class EnumerationProgressService
{
    public function getMarketProgress(Market $market): array
    {
        $lines = $market->lines()->withCount([
            'stalls',
            'stalls as stalls_pending_count'  => fn ($q) => $q->where('verification_status', 'pending'),
            'stalls as stalls_approved_count' => fn ($q) => $q->where('verification_status', 'approved'),
            'stalls as stalls_rejected_count' => fn ($q) => $q->where('verification_status', 'rejected'),
        ])->get();

        $totalEstimated  = $market->estimated_stall_count;
        $totalEnumerated = Stall::where('market_id', $market->id)->count();
        $totalApproved   = Stall::where('market_id', $market->id)->where('verification_status', 'approved')->count();
        $totalPending    = Stall::where('market_id', $market->id)->where('verification_status', 'pending')->count();

        return [
            'total_lines'              => $lines->count(),
            'total_stalls_estimated'   => $totalEstimated,
            'stalls_enumerated'        => $totalEnumerated,
            'stalls_pending'           => $totalPending,
            'stalls_approved'          => $totalApproved,
            'completion_percentage'    => $totalEstimated > 0
                ? round(($totalEnumerated / $totalEstimated) * 100, 1)
                : 0.0,
            'lines'                    => $lines->map(fn ($l) => [
                'id'               => $l->id,
                'name'             => $l->name,
                'code'             => $l->code,
                'capacity'         => $l->stall_count_capacity,
                'enumerated'       => $l->stalls_count,
                'pending'          => $l->stalls_pending_count,
                'approved'         => $l->stalls_approved_count,
                'rejected'         => $l->stalls_rejected_count,
                'occupancy_rate'   => $l->occupancy_rate,
            ])->toArray(),
        ];
    }
}
