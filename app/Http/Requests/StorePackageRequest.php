<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'bandwidth_speed' => ['nullable', 'string', 'max:100'],
            'upload_speed' => ['nullable', 'string', 'max:100'],
            'download_speed' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'vat' => ['nullable', 'numeric', 'min:0'],
            'validity_days' => ['required', 'integer', 'min:1'],
            'router_id' => ['nullable', 'exists:mikrotik_routers,id'],
            'status' => ['nullable', 'string'],
        ];
    }
}
