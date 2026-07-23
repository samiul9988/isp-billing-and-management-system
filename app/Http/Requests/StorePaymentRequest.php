<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'bill_id' => ['nullable', 'exists:bills,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'payment_method_id' => ['nullable', 'exists:payment_methods,id'],
            'pop_id' => ['nullable', 'exists:pop_branches,id'],
            'collection_date' => ['required', 'date'],
            'month' => ['nullable', 'string'],
            'type' => ['nullable', 'string'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
