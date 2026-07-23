@extends('layouts.app')

@section('title', 'Edit Package - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('packages.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Package</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update package: {{ $package->name }}</p>
        </div>
    </div>

    <form action="{{ route('packages.update', $package) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Package Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $package->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Bandwidth Speed</label>
                    <input type="text" name="bandwidth_speed" value="{{ old('bandwidth_speed', $package->bandwidth_speed) }}" placeholder="e.g. 50Mbps" class="input @error('bandwidth_speed') input-error @enderror">
                    @error('bandwidth_speed')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Router</label>
                    <select name="router_id" class="input @error('router_id') input-error @enderror">
                        <option value="">Select Router</option>
                        @foreach($routers ?? [] as $router)
                            <option value="{{ $router->id }}" {{ old('router_id', $package->router_id) == $router->id ? 'selected' : '' }}>{{ $router->name }}</option>
                        @endforeach
                    </select>
                    @error('router_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Upload Speed</label>
                    <input type="text" name="upload_speed" value="{{ old('upload_speed', $package->upload_speed) }}" placeholder="e.g. 20Mbps" class="input @error('upload_speed') input-error @enderror">
                    @error('upload_speed')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Download Speed</label>
                    <input type="text" name="download_speed" value="{{ old('download_speed', $package->download_speed) }}" placeholder="e.g. 100Mbps" class="input @error('download_speed') input-error @enderror">
                    @error('download_speed')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Price <span class="text-danger-500">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $package->price) }}" step="0.01" class="input @error('price') input-error @enderror" required>
                    @error('price')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">VAT (%)</label>
                    <input type="number" name="vat" value="{{ old('vat', $package->vat) }}" step="0.01" class="input @error('vat') input-error @enderror">
                    @error('vat')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Validity Days <span class="text-danger-500">*</span></label>
                    <input type="number" name="validity_days" value="{{ old('validity_days', $package->validity_days) }}" class="input @error('validity_days') input-error @enderror" required>
                    @error('validity_days')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', $package->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $package->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2 lg:col-span-3">
                    <label class="label">Description</label>
                    <textarea name="description" rows="3" class="input" placeholder="Package description...">{{ old('description', $package->description) }}</textarea>
                    @error('description')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Package</button>
            <a href="{{ route('packages.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
