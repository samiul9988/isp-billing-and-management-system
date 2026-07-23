<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'service_interest' => ['nullable', 'string'],
            'source' => ['nullable', 'string'],
            'campaign_source' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
            'priority' => ['nullable', 'string'],
            'interest_level' => ['nullable', 'string'],
            'lead_score' => ['nullable', 'integer', 'min:0'],
            'follow_up_required' => ['nullable', 'boolean'],
            'estimated_close_date' => ['nullable', 'date'],
            'feedback' => ['nullable', 'string'],
            'internal_notes' => ['nullable', 'string'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ];
    }
}
