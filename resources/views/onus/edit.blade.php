@extends('layouts.app')

@section('title', 'Edit ONU - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('onus.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit ONU</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update ONU: {{ $onu->name }}</p>
        </div>
    </div>

    <form action="{{ route('onus.update', $onu) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">ONU Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $onu->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Serial Number <span class="text-danger-500">*</span></label>
                    <input type="text" name="serial_number" value="{{ old('serial_number', $onu->serial_number) }}" class="input @error('serial_number') input-error @enderror" required>
                    @error('serial_number')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">MAC Address</label>
                    <input type="text" name="mac_address" value="{{ old('mac_address', $onu->mac_address) }}" class="input @error('mac_address') input-error @enderror">
                    @error('mac_address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Model</label>
                    <input type="text" name="model" value="{{ old('model', $onu->model) }}" class="input @error('model') input-error @enderror">
                    @error('model')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Port</label>
                    <input type="number" name="port" value="{{ old('port', $onu->port) }}" class="input @error('port') input-error @enderror">
                    @error('port')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">OLT <span class="text-danger-500">*</span></label>
                    <select name="olt_id" class="input @error('olt_id') input-error @enderror" required>
                        <option value="">Select OLT</option>
                        @foreach($olts ?? [] as $oltItem)
                            <option value="{{ $oltItem->id }}" {{ old('olt_id', $onu->olt_id) == $oltItem->id ? 'selected' : '' }}>{{ $oltItem->name }} ({{ $oltItem->ip_address }})</option>
                        @endforeach
                    </select>
                    @error('olt_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', $onu->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $onu->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="faulty" {{ old('status', $onu->status) === 'faulty' ? 'selected' : '' }}>Faulty</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update ONU</button>
            <a href="{{ route('onus.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
