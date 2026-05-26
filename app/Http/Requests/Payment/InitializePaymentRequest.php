<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InitializePaymentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'bill_id'         => ['required', 'integer', 'exists:bills,id'],
            'channel'         => ['required', Rule::in(['paystack', 'flutterwave'])],
            'callback_url'    => ['nullable', 'url'],
            'idempotency_key' => ['required', 'string', 'max:100'],
        ];
    }
}
