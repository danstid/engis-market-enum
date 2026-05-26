<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'phone'      => $this->phone,
            'is_active'  => $this->is_active,
            'roles'      => $this->getRoleNames(),
            'permissions'=> $this->getAllPermissions()->pluck('name'),
            'enumerator' => $this->when(
                $this->isEnumerator() && $this->enumerator,
                fn () => [
                    'id'               => $this->enumerator->id,
                    'staff_id'         => $this->enumerator->staff_id,
                    'assigned_markets' => $this->enumerator->assigned_markets ?? [],
                    'status'           => $this->enumerator->status,
                ]
            ),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
