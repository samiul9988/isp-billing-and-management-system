@extends('layouts.app')

@section('title', 'Edit NAS Server - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('mikrotik.nas-servers.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit NAS Server</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update NAS server: {{ $nasServer->name }}</p>
        </div>
    </div>

    <form action="{{ route('mikrotik.nas-servers.update', $nasServer) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">NAS Server Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $nasServer->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">IP Address <span class="text-danger-500">*</span></label>
                    <input type="text" name="ip_address" value="{{ old('ip_address', $nasServer->ip_address) }}" class="input @error('ip_address') input-error @enderror" required>
                    @error('ip_address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Secret <span class="text-danger-500">*</span></label>
                    <input type="text" name="secret" value="{{ old('secret', $nasServer->secret) }}" class="input @error('secret') input-error @enderror" required>
                    @error('secret')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Ports</label>
                    <input type="text" name="ports" value="{{ old('ports', $nasServer->ports) }}" class="input @error('ports') input-error @enderror" placeholder="e.g. 1700, 3799">
                    @error('ports')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Type</label>
                    <select name="type" class="input @error('type') input-error @enderror">
                        <option value="pppoe" {{ old('type', $nasServer->type) === 'pppoe' ? 'selected' : '' }}>PPPoE</option>
                        <option value="hotspot" {{ old('type', $nasServer->type) === 'hotspot' ? 'selected' : '' }}>Hotspot</option>
                        <option value="both" {{ old('type', $nasServer->type) === 'both' ? 'selected' : '' }}>Both</option>
                    </select>
                    @error('type')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', $nasServer->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $nasServer->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update NAS Server</button>
            <a href="{{ route('mikrotik.nas-servers.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
