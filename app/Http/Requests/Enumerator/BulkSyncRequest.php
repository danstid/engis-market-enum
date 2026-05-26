<?php

namespace App\Http\Requests\Enumerator;

use Illuminate\Foundation\Http\FormRequest;

class BulkSyncRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'shops'                        => ['required', 'array', 'min:1', 'max:100'],
            'shops.*.owner_name'           => ['required', 'string', 'max:255'],
            'shops.*.owner_phone'          => ['required', 'string', 'regex:/^\+234[0-9]{10}$/'],
            'shops.*.owner_email'          => ['nullable', 'email'],
            'shops.*.owner_nin'            => ['nullable', 'string', 'size:11'],
            'shops.*.business_name'        => ['nullable', 'string', 'max:255'],
            'shops.*.market_id'            => ['required', 'integer', 'exists:markets,id'],
            'shops.*.market_line_id'       => ['required', 'integer', 'exists:market_lines,id'],
            'shops.*.category_id'          => ['required', 'integer', 'exists:shop_categories,id'],
            'shops.*.dimensions_length'    => ['required', 'numeric', 'min:1', 'max:50'],
            'shops.*.dimensions_width'     => ['required', 'numeric', 'min:1', 'max:50'],
            'shops.*.geometry'             => ['required', 'array'],
            'shops.*.geometry.lat'         => ['required', 'numeric', 'between:-90,90'],
            'shops.*.geometry.lng'         => ['required', 'numeric', 'between:-180,180'],
            'shops.*.offline_id'           => ['nullable', 'string', 'max:100'], // client-side UUID for dedup
        ];
    }

    public function messages(): array
    {
        return [
            'shops.*.owner_phone.regex' => 'Each phone must be in format: +234XXXXXXXXXX',
            'shops.max'                 => 'Maximum 100 shops per bulk sync request.',
        ];
    }
}
