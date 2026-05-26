<?php

namespace App\Http\Resources;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

class ShopResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Fetch geometry coordinates via raw MySQL spatial query
        $geometry = null;
        if ($this->id) {
            $row = DB::selectOne(
                'SELECT ST_X(geometry) as lng, ST_Y(geometry) as lat FROM shops WHERE id = ?',
                [$this->id]
            );
            if ($row && $row->lat) {
                $geometry = ['lat' => (float) $row->lat, 'lng' => (float) $row->lng];
            }
        }

        return [
            'id'                 => $this->id,
            'shop_number'        => $this->shop_number,
            'qr_code_string'     => $this->qr_code_string,
            'qr_code_url'        => $this->qr_code_path
                ? asset('storage/' . $this->qr_code_path)
                : null,
            'status'             => $this->status,

            // Owner
            'owner_name'         => $this->owner_name,
            'owner_phone'        => $this->owner_phone,
            'owner_email'        => $this->owner_email,
            'owner_nin'          => $this->when(
                $request->user()?->hasPermissionTo('manage_markets'),
                $this->owner_nin
            ),
            'business_name'      => $this->business_name,

            // Dimensions
            'dimensions'         => [
                'length'     => (float) $this->dimensions_length,
                'width'      => (float) $this->dimensions_width,
                'floor_area' => $this->floor_area,
                'unit'       => 'metres',
            ],

            // GPS
            'geometry'           => $geometry,

            // Enumeration
            'enumeration_date'   => $this->enumeration_date?->toDateString(),
            'is_enumerated'      => $this->is_enumerated,

            // Relationships
            'market'             => $this->whenLoaded('market', fn () => [
                'id'   => $this->market->id,
                'name' => $this->market->name,
                'code' => $this->market->code,
                'lga'  => $this->market->lga,
            ]),
            'line'               => $this->whenLoaded('line', fn () => [
                'id'          => $this->line->id,
                'name'        => $this->line->name,
                'code'        => $this->line->code,
                'line_number' => $this->line->line_number,
            ]),
            'category'           => $this->whenLoaded('category', fn () => [
                'id'                    => $this->category->id,
                'name'                  => $this->category->name,
                'code'                  => $this->category->code,
                'base_rent_amount'      => (float) $this->category->base_rent_amount,
                'base_insurance_amount' => (float) $this->category->base_insurance_amount,
            ]),
            'enumerator'         => $this->whenLoaded('enumerator', fn () => $this->enumerator ? [
                'id'       => $this->enumerator->id,
                'staff_id' => $this->enumerator->staff_id,
                'name'     => $this->enumerator->user?->name,
            ] : null),
            'photos'             => $this->whenLoaded('photos', fn () =>
                $this->photos->map(fn ($p) => [
                    'id'         => $p->id,
                    'url'        => $p->url,
                    'sort_order' => $p->sort_order,
                ])
            ),

            // Billing summary (only when loaded)
            'current_bill'       => $this->whenLoaded('currentYearBill', fn () => $this->currentYearBill ? [
                'id'           => $this->currentYearBill->id,
                'bill_number'  => $this->currentYearBill->bill_number,
                'total_amount' => (float) $this->currentYearBill->total_amount,
                'amount_paid'  => (float) $this->currentYearBill->amount_paid,
                'balance'      => $this->currentYearBill->balance,
                'status'       => $this->currentYearBill->status,
                'due_date'     => $this->currentYearBill->due_date?->toDateString(),
            ] : null),

            'created_at'         => $this->created_at?->toIso8601String(),
            'updated_at'         => $this->updated_at?->toIso8601String(),
        ];
    }
}
