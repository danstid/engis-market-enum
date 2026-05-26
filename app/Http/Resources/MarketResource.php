<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

class MarketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $geometry = null;
        $row = DB::selectOne(
            'SELECT ST_X(geometry) as lng, ST_Y(geometry) as lat FROM markets WHERE id = ?',
            [$this->id]
        );
        if ($row && $row->lat) {
            $geometry = ['lat' => (float) $row->lat, 'lng' => (float) $row->lng];
        }

        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'code'       => $this->code,
            'lga'        => $this->lga,
            'address'    => $this->address,
            'status'     => $this->status,
            'geometry'   => $geometry,
            'lines_count'=> $this->whenCounted('lines'),
            'shops_count'=> $this->whenCounted('shops'),
            'lines'      => MarketLineResource::collection($this->whenLoaded('lines')),
        ];
    }
}
