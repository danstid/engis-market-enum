<?php

namespace App\Http\Requests\Stall;

use App\Models\Market;
use App\Services\GeofencingService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StallRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $req      = $isUpdate ? 'sometimes' : 'required';

        return [
            'market_id'          => [$req, 'integer', 'exists:markets,id'],
            'market_line_id'     => [$req, 'integer', 'exists:market_lines,id'],
            'gps_lat'            => [$req, 'numeric', 'between:-90,90'],
            'gps_lng'            => [$req, 'numeric', 'between:-180,180'],
            'dimensions_length'  => [$req, 'numeric', 'min:0.1'],
            'dimensions_width'   => [$req, 'numeric', 'min:0.1'],
            'dimensions_unit'    => ['nullable', Rule::in(['metres', 'feet'])],
            'business_category'  => ['nullable', 'string', 'max:100'],
            'rent_tier'          => ['nullable', Rule::in(['standard', 'premium', 'corner'])],
            'annual_rent_amount' => ['nullable', 'numeric', 'min:0'],
            'lessee_name'        => [
                Rule::requiredIf(fn () => $this->input('operational_status') === 'active'),
                'nullable', 'string', 'max:255',
            ],
            'lessee_phone'       => ['nullable', 'string', 'regex:/^\+234[0-9]{10}$/'],
            'lessee_email'       => ['nullable', 'email'],
            'operational_status' => ['nullable', Rule::in(['active', 'vacant', 'under_renovation', 'closed'])],
            'media_photos'       => ['nullable', 'array', 'max:5'],
            'media_photos.*'     => ['image', 'mimes:jpg,jpeg,png', 'max:2048'],

            // Offline sync
            'client_uuid'        => ['nullable', 'string', 'max:100'],
            'sync_batch_id'      => ['nullable', 'string', 'max:100'],
            'client_timestamp'   => ['nullable', 'date'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $marketId = $this->input('market_id');
            $lat      = $this->input('gps_lat');
            $lng      = $this->input('gps_lng');

            if (! $marketId || ! $lat || ! $lng) return;

            $market = Market::find($marketId);
            if (! $market || ! $market->boundary_geojson) return;

            if (! app(GeofencingService::class)->isPointInMarket((float) $lat, (float) $lng, $market)) {
                $v->errors()->add('gps_lat', 'GPS coordinates are outside the market boundary.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'lessee_phone.regex' => 'Phone must be in format: +234XXXXXXXXXX',
            'lessee_name.required_if' => 'Lessee name is required for active stalls.',
        ];
    }
}
