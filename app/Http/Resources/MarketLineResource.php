<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MarketLineResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'code'        => $this->code,
            'line_number' => $this->line_number,
            'description' => $this->description,
            'status'      => $this->status,
            'shops_count' => $this->whenCounted('shops'),
        ];
    }
}
