<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BillResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'bill_number'    => $this->bill_number,
            'year'           => $this->year,
            'quarter'        => $this->quarter,
            'month'          => $this->month,
            'amount'         => (float) $this->amount,
            'penalty_amount' => (float) $this->penalty_amount,
            'total_amount'   => (float) $this->total_amount,
            'amount_paid'    => (float) $this->amount_paid,
            'balance'        => $this->balance,
            'status'         => $this->status,
            'due_date'       => $this->due_date?->toDateString(),
            'paid_at'        => $this->paid_at?->toIso8601String(),
            'is_overdue'     => $this->is_overdue,

            'bill_type'      => $this->whenLoaded('billType', fn () => [
                'id'        => $this->billType->id,
                'name'      => $this->billType->name,
                'code'      => $this->billType->code,
                'frequency' => $this->billType->frequency,
            ]),
            'shop'           => $this->whenLoaded('shop', fn () => [
                'id'          => $this->shop->id,
                'shop_number' => $this->shop->shop_number,
                'owner_name'  => $this->shop->owner_name,
                'owner_phone' => $this->shop->owner_phone,
                'market'      => $this->shop->market?->name,
                'line'        => $this->shop->line?->name,
            ]),
            'generated_by'   => $this->whenLoaded('generatedBy', fn () => $this->generatedBy?->name),
            'payments_count' => $this->whenCounted('payments'),

            'created_at'     => $this->created_at?->toIso8601String(),
            'updated_at'     => $this->updated_at?->toIso8601String(),
        ];
    }
}
