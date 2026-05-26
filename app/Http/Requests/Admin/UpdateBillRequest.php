<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBillRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'amount'         => ['sometimes', 'numeric', 'min:1'],
            'penalty_amount' => ['sometimes', 'numeric', 'min:0'],
            'due_date'       => ['sometimes', 'date'],
            'status'         => ['sometimes', Rule::in(['unpaid', 'partial', 'paid', 'overdue', 'waived', 'cancelled'])],
            'reason'         => ['required_with:amount,status', 'string', 'max:500'],
        ];
    }
}
