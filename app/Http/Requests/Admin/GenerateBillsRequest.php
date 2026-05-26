<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GenerateBillsRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'year'        => ['required', 'integer', 'min:2020', 'max:' . (now()->year + 1)],
            'bill_type_id'=> ['required', 'integer', 'exists:bill_types,id'],
            'market_id'   => ['nullable', 'integer', 'exists:markets,id'],
            'shop_ids'    => ['nullable', 'array'],
            'shop_ids.*'  => ['integer', 'exists:shops,id'],
            'due_date'    => ['required', 'date', 'after:today'],
        ];
    }
}
