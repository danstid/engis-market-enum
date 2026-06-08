<?php

namespace App\Http\Requests\Market;

use App\Services\GeofencingService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MarketRequest extends FormRequest
{
    // Enugu State approximate bounding box
    private const LAT_MIN = 5.8;
    private const LAT_MAX = 7.2;
    private const LNG_MIN = 6.8;
    private const LNG_MAX = 8.0;

    private const ENUGU_LGAS = [
        'Enugu North', 'Enugu South', 'Enugu East',
        'Nsukka', 'Igbo-Eze North', 'Igbo-Eze South',
        'Udenu', 'Udi', 'Ezeagu', 'Awgu',
        'Aninri', 'Oji River', 'Nkanu East', 'Nkanu West',
        'Igbo-Ekiti', 'Uzo-Uwani', 'Igbo-Eze',
    ];

    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $req      = $isUpdate ? 'sometimes' : 'required';

        return [
            'name'                  => [$req, 'string', 'max:100'],
            'code'                  => [$req, 'string', 'max:20',
                Rule::unique('markets', 'code')->ignore($this->route('market'))],
            'lga'                   => [$req, 'string', Rule::in(self::ENUGU_LGAS)],
            'zone'                  => ['nullable', 'string', 'max:60'],
            'address'               => [$req, 'string', 'max:255'],
            'gps_lat'               => [$req, 'numeric',
                'between:' . self::LAT_MIN . ',' . self::LAT_MAX],
            'gps_lng'               => [$req, 'numeric',
                'between:' . self::LNG_MIN . ',' . self::LNG_MAX],
            'boundary_geojson'      => ['nullable', 'string', 'json',
                function ($attr, $val, $fail) {
                    if ($val && ! app(GeofencingService::class)->validateBoundary($val)) {
                        $fail('Boundary must be a valid GeoJSON polygon with at least 4 points.');
                    }
                }],
            'estimated_stall_count' => ['nullable', 'integer', 'min:0'],
            'status'                => ['nullable', Rule::in(['pending_enumeration', 'active', 'inactive'])],
        ];
    }

    public function messages(): array
    {
        return [
            'lga.in'         => 'LGA must be a valid Enugu State LGA.',
            'gps_lat.between'=> 'Latitude must be within Enugu State bounds.',
            'gps_lng.between'=> 'Longitude must be within Enugu State bounds.',
        ];
    }
}
