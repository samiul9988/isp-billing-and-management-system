@extends('layouts.app')

@section('title', 'Edit IP Pool - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('ip-pools.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit IP Pool</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update IP pool: {{ $ipPool->name }}</p>
        </div>
    </div>

    <form action="{{ route('ip-pools.update', $ipPool) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Pool Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">Pool Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $ipPool->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Start IP <span class="text-danger-500">*</span></label>
                    <input type="text" name="start_ip" value="{{ old('start_ip', $ipPool->start_ip) }}" class="input @error('start_ip') input-error @enderror" required>
                    @error('start_ip')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">End IP <span class="text-danger-500">*</span></label>
                    <input type="text" name="end_ip" value="{{ old('end_ip', $ipPool->end_ip) }}" class="input @error('end_ip') input-error @enderror" required>
                    @error('end_ip')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Subnet Mask</label>
                    <input type="text" name="subnet_mask" value="{{ old('subnet_mask', $ipPool->subnet_mask) }}" class="input @error('subnet_mask') input-error @enderror">
                    @error('subnet_mask')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Gateway</label>
                    <input type="text" name="gateway" value="{{ old('gateway', $ipPool->gateway) }}" class="input @error('gateway') input-error @enderror">
                    @error('gateway')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Primary DNS</label>
                    <input type="text" name="dns_primary" value="{{ old('dns_primary', $ipPool->dns_primary) }}" class="input @error('dns_primary') input-error @enderror">
                    @error('dns_primary')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Secondary DNS</label>
                    <input type="text" name="dns_secondary" value="{{ old('dns_secondary', $ipPool->dns_secondary) }}" class="input @error('dns_secondary') input-error @enderror">
                    @error('dns_secondary')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', $ipPool->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $ipPool->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update IP Pool</button>
            <a href="{{ route('ip-pools.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
