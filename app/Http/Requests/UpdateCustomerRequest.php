<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $customerId = $this->route('customer')->id ?? $this->route('customer');

        return [
            'username' => ['required', 'string', 'max:100', 'unique:customers,username,' . $customerId],
            'fullname' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string'],
            'email' => ['nullable', 'email', 'max:255'],
            'nid' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:6'],
            'address' => ['nullable', 'string'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'pop_id' => ['nullable', 'exists:pop_branches,id'],
            'area_id' => ['nullable', 'exists:pop_areas,id'],
            'sub_area_id' => ['nullable', 'exists:pop_sub_areas,id'],
            'package_id' => ['nullable', 'exists:packages,id'],
            'connection_type' => ['nullable', 'string'],
            'billing_type' => ['nullable', 'string'],
            'billing_cycle' => ['nullable', 'string'],
            'amount' => ['nullable', 'numeric'],
            'con_charge' => ['nullable', 'numeric'],
            'liabilities' => ['nullable', 'numeric'],
            'status' => ['nullable', 'string'],
            'auto_recharge' => ['nullable', 'boolean'],
            'connected_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'remarks' => ['nullable', 'string'],
            'devices' => ['nullable', 'array'],
            'devices.*.device_type' => ['required', 'string'],
            'devices.*.device_name' => ['nullable', 'string'],
            'devices.*.serial_no' => ['nullable', 'string'],
            'devices.*.assign_date' => ['nullable', 'date'],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['nullable', 'file', 'max:10240'],
            'remove_devices' => ['nullable', 'array'],
            'remove_devices.*' => ['exists:customer_devices,id'],
            'remove_documents' => ['nullable', 'array'],
            'remove_documents.*' => ['exists:customer_documents,id'],
        ];
    }
}
