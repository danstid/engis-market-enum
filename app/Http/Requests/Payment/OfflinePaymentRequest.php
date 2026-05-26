<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OfflinePaymentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'bill_id'         => ['required', 'integer', 'exists:bills,id'],
            'amount'          => ['required', 'numeric', 'min:1'],
            'payment_method'  => ['required', Rule::in(['cash', 'bank_transfer', 'pos'])],
            'paid_at'         => ['nullable', 'date', 'before_or_equal:now'],
            'bank_ref'        => ['nullable', 'string', 'max:100'],
            'notes'           => ['nullable', 'string', 'max:500'],
            'idempotency_key' => ['required', 'string', 'max:100'],
        ];
    }
}
