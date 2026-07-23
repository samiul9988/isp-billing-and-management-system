@extends('layouts.app')

@section('title', 'Company Settings - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Company Settings</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update application information</p>
    </div>

    <form action="{{ route('settings.information.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Application Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">App Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $setting->name ?? config('app.name')) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $setting->email ?? '') }}" class="input @error('email') input-error @enderror">
                    @error('email')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Phone Number</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $setting->phone_number ?? '') }}" class="input @error('phone_number') input-error @enderror">
                    @error('phone_number')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Timezone</label>
                    <select name="timezone" class="input @error('timezone') input-error @enderror">
                        @foreach(timezone_identifiers_list() as $tz)
                            <option value="{{ $tz }}" {{ old('timezone', $setting->timezone ?? 'UTC') === $tz ? 'selected' : '' }}>{{ $tz }}</option>
                        @endforeach
                    </select>
                    @error('timezone')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Currency</label>
                    <select name="currency" class="input @error('currency') input-error @enderror">
                        <option value="BDT" {{ old('currency', $setting->currency ?? 'BDT') === 'BDT' ? 'selected' : '' }}>BDT (৳)</option>
                        <option value="USD" {{ old('currency', $setting->currency ?? 'BDT') === 'USD' ? 'selected' : '' }}>USD ($)</option>
                        <option value="EUR" {{ old('currency', $setting->currency ?? 'BDT') === 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                        <option value="GBP" {{ old('currency', $setting->currency ?? 'BDT') === 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                    </select>
                    @error('currency')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Date Format</label>
                    <select name="date_format" class="input @error('date_format') input-error @enderror">
                        <option value="Y-m-d" {{ old('date_format', $setting->date_format ?? 'Y-m-d') === 'Y-m-d' ? 'selected' : '' }}>Y-m-d (2026-07-24)</option>
                        <option value="d/m/Y" {{ old('date_format', $setting->date_format ?? 'Y-m-d') === 'd/m/Y' ? 'selected' : '' }}>d/m/Y (24/07/2026)</option>
                        <option value="m/d/Y" {{ old('date_format', $setting->date_format ?? 'Y-m-d') === 'm/d/Y' ? 'selected' : '' }}>m/d/Y (07/24/2026)</option>
                        <option value="F j, Y" {{ old('date_format', $setting->date_format ?? 'Y-m-d') === 'F j, Y' ? 'selected' : '' }}>F j, Y (July 24, 2026)</option>
                    </select>
                    @error('date_format')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Address</label>
                    <textarea name="address" rows="2" class="input">{{ old('address', $setting->address ?? '') }}</textarea>
                    @error('address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Company Logo</label>
                    <input type="file" name="logo" class="input @error('logo') input-error @enderror" accept="image/*">
                    @error('logo')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                    @if(!empty($setting->logo))
                    <div class="mt-3 p-3 bg-slate-50 dark:bg-slate-700/30 rounded-xl inline-block">
                        <img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="h-12 w-auto">
                    </div>
                    @endif
                </div>
                <div>
                    <label class="label">Favicon</label>
                    <input type="file" name="favicon" class="input @error('favicon') input-error @enderror" accept="image/*">
                    @error('favicon')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                    @if(!empty($setting->favicon))
                    <div class="mt-3 p-3 bg-slate-50 dark:bg-slate-700/30 rounded-xl inline-block">
                        <img src="{{ Storage::url($setting->favicon) }}" alt="Favicon" class="h-8 w-auto">
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Save Changes</button>
        </div>
    </form>
</div>
@endsection
