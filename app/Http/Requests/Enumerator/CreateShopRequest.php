<?php

namespace App\Http\Requests\Enumerator;

use Illuminate\Foundation\Http\FormRequest;

class CreateShopRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Gate handled by route middleware
    }

    public function rules(): array
    {
        return [
            // Owner details
            'owner_name'         => ['required', 'string', 'max:255'],
            'owner_phone'        => ['required', 'string', 'regex:/^\+234[0-9]{10}$/', 'unique:shops,owner_phone'],
            'owner_email'        => ['nullable', 'email', 'max:255'],
            'owner_nin'          => ['nullable', 'string', 'size:11'],
            'business_name'      => ['nullable', 'string', 'max:255'],

            // Location
            'market_id'          => ['required', 'integer', 'exists:markets,id'],
            'market_line_id'     => ['required', 'integer', 'exists:market_lines,id'],
            'category_id'        => ['required', 'integer', 'exists:shop_categories,id'],

            // Dimensions
            'dimensions_length'  => ['required', 'numeric', 'min:1', 'max:50'],
            'dimensions_width'   => ['required', 'numeric', 'min:1', 'max:50'],

            // GPS geometry
            'geometry'           => ['required', 'array'],
            'geometry.lat'       => ['required', 'numeric', 'between:-90,90'],
            'geometry.lng'       => ['required', 'numeric', 'between:-180,180'],

            // Photos
            'photos'             => ['nullable', 'array', 'max:5'],
            'photos.*'           => ['image', 'mimes:jpg,jpeg,png', 'max:5120'], // 5MB each
        ];
    }

    public function messages(): array
    {
        return [
            'owner_phone.regex'  => 'Phone must be in international format: +234XXXXXXXXXX',
            'owner_phone.unique' => 'A shop with this phone number is already registered.',
            'geometry.required'  => 'GPS coordinates are required.',
            'geometry.lat.between' => 'Latitude must be between -90 and 90.',
            'geometry.lng.between' => 'Longitude must be between -180 and 180.',
            'photos.*.max'       => 'Each photo must not exceed 5MB.',
            'photos.*.mimes'     => 'Photos must be JPG or PNG files.',
        ];
    }

    /**
     * Ensure market_line_id belongs to the given market_id.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->market_id && $this->market_line_id) {
                $lineExists = \App\Models\MarketLine::where('id', $this->market_line_id)
                    ->where('market_id', $this->market_id)
                    ->exists();

                if (! $lineExists) {
                    $validator->errors()->add('market_line_id', 'This line does not belong to the selected market.');
                }
            }
        });
    }
}
