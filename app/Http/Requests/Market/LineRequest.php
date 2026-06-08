<?php

namespace App\Http\Requests\Market;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LineRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $marketId = $this->route('market')?->id ?? $this->route('market');
        $lineId   = $this->route('line')?->id ?? $this->route('line');
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $req      = $isUpdate ? 'sometimes' : 'required';

        return [
            'name' => [
                $req, 'string', 'max:100',
                Rule::unique('market_lines', 'name')
                    ->where('market_id', $marketId)
                    ->ignore($lineId)
                    ->withoutTrashed(),
            ],
            'code'                  => [$req, 'string', 'max:20'],
            'stall_count_capacity'  => ['nullable', 'integer', 'min:1', 'max:500'],
            'category_tags'         => ['nullable', 'array'],
            'category_tags.*'       => ['string', 'max:50'],
            'description'           => ['nullable', 'string', 'max:500'],
            'status'                => ['nullable', Rule::in(['active', 'inactive'])],
        ];
    }
}
