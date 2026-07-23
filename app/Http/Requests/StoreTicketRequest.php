<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'complain_type_id' => ['nullable', 'exists:ticket_complain_types,id'],
            'priority' => ['nullable', 'string'],
            'issues' => ['required', 'string'],
            'pop_id' => ['nullable', 'exists:pop_branches,id'],
            'area_id' => ['nullable', 'exists:pop_areas,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'note' => ['nullable', 'string'],
            'ticket_for' => ['nullable', 'string'],
        ];
    }
}
