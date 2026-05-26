<?php

namespace App\Http\Requests\Enumerator;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShopRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $shopId = $this->route('shop') instanceof \App\Models\Shop
            ? $this->route('shop')->id
            : $this->route('shop');

        return [
            'owner_name'        => ['sometimes', 'string', 'max:255'],
            'owner_phone'       => [
                'sometimes', 'string', 'regex:/^\+234[0-9]{10}$/',
                Rule::unique('shops', 'owner_phone')->ignore($shopId),
            ],
            'owner_email'       => ['nullable', 'email', 'max:255'],
            'owner_nin'         => ['nullable', 'string', 'size:11'],
            'business_name'     => ['nullable', 'string', 'max:255'],
            'category_id'       => ['sometimes', 'integer', 'exists:shop_categories,id'],
            'dimensions_length' => ['sometimes', 'numeric', 'min:1', 'max:50'],
            'dimensions_width'  => ['sometimes', 'numeric', 'min:1', 'max:50'],
            'status'            => ['sometimes', Rule::in(['active', 'inactive', 'closed'])],

            'geometry'          => ['sometimes', 'array'],
            'geometry.lat'      => ['required_with:geometry', 'numeric', 'between:-90,90'],
            'geometry.lng'      => ['required_with:geometry', 'numeric', 'between:-180,180'],

            'photos'            => ['nullable', 'array', 'max:5'],
            'photos.*'          => ['image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'owner_phone.regex' => 'Phone must be in international format: +234XXXXXXXXXX',
            'photos.*.max'      => 'Each photo must not exceed 5MB.',
        ];
    }
}
