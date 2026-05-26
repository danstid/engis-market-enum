<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'transaction_ref' => $this->transaction_ref,
            'amount'          => (float) $this->amount,
            'payment_method'  => $this->payment_method,
            'payment_channel' => $this->payment_channel,
            'status'          => $this->status,
            'is_offline'      => $this->is_offline,
            'paid_at'         => $this->paid_at?->toIso8601String(),
            'gateway_ref'     => $this->gateway_ref,

            'bill'            => $this->whenLoaded('bill', fn () => [
                'id'          => $this->bill->id,
                'bill_number' => $this->bill->bill_number,
                'year'        => $this->bill->year,
                'total_amount'=> (float) $this->bill->total_amount,
            ]),
            'shop'            => $this->whenLoaded('shop', fn () => [
                'id'          => $this->shop->id,
                'shop_number' => $this->shop->shop_number,
                'owner_name'  => $this->shop->owner_name,
                'owner_phone' => $this->shop->owner_phone,
            ]),
            'collected_by'    => $this->whenLoaded('collectedBy', fn () => $this->collectedBy?->name),
            'receipt'         => $this->whenLoaded('receipt', fn () => $this->receipt ? [
                'id'             => $this->receipt->id,
                'receipt_number' => $this->receipt->receipt_number,
                'pdf_url'        => $this->receipt->pdf_url,
            ] : null),

            'created_at'      => $this->created_at?->toIso8601String(),
        ];
    }
}
