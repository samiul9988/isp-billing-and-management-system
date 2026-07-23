@extends('layouts.app')

@section('title', 'Edit OLT - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('olts.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit OLT</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update OLT: {{ $olt->name }}</p>
        </div>
    </div>

    <form action="{{ route('olts.update', $olt) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Basic Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $olt->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">IP Address <span class="text-danger-500">*</span></label>
                    <input type="text" name="ip_address" value="{{ old('ip_address', $olt->ip_address) }}" class="input @error('ip_address') input-error @enderror" required>
                    @error('ip_address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Port</label>
                    <input type="number" name="port" value="{{ old('port', $olt->port) }}" class="input @error('port') input-error @enderror">
                    @error('port')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Username</label>
                    <input type="text" name="username" value="{{ old('username', $olt->username) }}" class="input @error('username') input-error @enderror">
                    @error('username')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Password</label>
                    <input type="password" name="password" class="input @error('password') input-error @enderror" placeholder="Leave blank to keep current">
                    @error('password')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Protocol</label>
                    <select name="protocol" class="input @error('protocol') input-error @enderror">
                        <option value="">Select Protocol</option>
                        <option value="telnet" {{ old('protocol', $olt->protocol) === 'telnet' ? 'selected' : '' }}>Telnet</option>
                        <option value="ssh" {{ old('protocol', $olt->protocol) === 'ssh' ? 'selected' : '' }}>SSH</option>
                        <option value="snmp" {{ old('protocol', $olt->protocol) === 'snmp' ? 'selected' : '' }}>SNMP</option>
                    </select>
                    @error('protocol')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Device Details</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Vendor</label>
                    <input type="text" name="vendor" value="{{ old('vendor', $olt->vendor) }}" class="input @error('vendor') input-error @enderror">
                    @error('vendor')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Model</label>
                    <input type="text" name="model" value="{{ old('model', $olt->model) }}" class="input @error('model') input-error @enderror">
                    @error('model')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Brand</label>
                    <input type="text" name="brand" value="{{ old('brand', $olt->brand) }}" class="input @error('brand') input-error @enderror">
                    @error('brand')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Serial Number</label>
                    <input type="text" name="serial_number" value="{{ old('serial_number', $olt->serial_number) }}" class="input @error('serial_number') input-error @enderror">
                    @error('serial_number')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Firmware Version</label>
                    <input type="text" name="firmware_version" value="{{ old('firmware_version', $olt->firmware_version) }}" class="input @error('firmware_version') input-error @enderror">
                    @error('firmware_version')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Location</label>
                    <input type="text" name="location" value="{{ old('location', $olt->location) }}" class="input @error('location') input-error @enderror">
                    @error('location')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">SNMP Configuration</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">SNMP Version</label>
                    <select name="snmp_version" class="input @error('snmp_version') input-error @enderror">
                        <option value="">Select Version</option>
                        <option value="v1" {{ old('snmp_version', $olt->snmp_version) === 'v1' ? 'selected' : '' }}>v1</option>
                        <option value="v2c" {{ old('snmp_version', $olt->snmp_version) === 'v2c' ? 'selected' : '' }}>v2c</option>
                        <option value="v3" {{ old('snmp_version', $olt->snmp_version) === 'v3' ? 'selected' : '' }}>v3</option>
                    </select>
                    @error('snmp_version')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">SNMP Community</label>
                    <input type="text" name="snmp_community" value="{{ old('snmp_community', $olt->snmp_community) }}" class="input @error('snmp_community') input-error @enderror">
                    @error('snmp_community')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Additional</h3>
            </div>
            <div class="card-body grid grid-cols-1 gap-4">
                <div class="md:col-span-2">
                    <label class="label">Description</label>
                    <textarea name="description" rows="3" class="input @error('description') input-error @enderror">{{ old('description', $olt->description) }}</textarea>
                    @error('description')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', $olt->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $olt->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="faulty" {{ old('status', $olt->status) === 'faulty' ? 'selected' : '' }}>Faulty</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update OLT</button>
            <a href="{{ route('olts.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
