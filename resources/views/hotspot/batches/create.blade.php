@extends('layouts.app')

@section('title', 'Generate Batch - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="batchCreate">
    <div class="flex items-center gap-4">
        <a href="{{ route('hotspot.batches.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Generate Voucher Batch</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Create a new batch of hotspot vouchers</p>
        </div>
    </div>

    <form action="{{ route('hotspot.batches.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Batch Details</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" x-model="batchName" value="{{ old('name') }}" placeholder="e.g. 1 Day Package" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Profile <span class="text-danger-500">*</span></label>
                    <select name="profile_id" class="input @error('profile_id') input-error @enderror" required>
                        <option value="">Select Profile</option>
                        @foreach($profiles ?? [] as $profile)
                            <option value="{{ $profile->id }}" {{ old('profile_id') == $profile->id ? 'selected' : '' }}>{{ $profile->name }}</option>
                        @endforeach
                    </select>
                    @error('profile_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Total Vouchers <span class="text-danger-500">*</span></label>
                    <input type="number" name="total_vouchers" x-model="totalVouchers" value="{{ old('total_vouchers', 10) }}" min="1" max="5000" class="input @error('total_vouchers') input-error @enderror" required>
                    @error('total_vouchers')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Voucher Length (characters)</label>
                    <input type="number" name="voucher_length" value="{{ old('voucher_length', 10) }}" min="4" max="20" class="input @error('voucher_length') input-error @enderror">
                    @error('voucher_length')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Code Prefix</label>
                    <input type="text" name="prefix" x-model="codePrefix" value="{{ old('prefix') }}" placeholder="e.g. HS-" class="input @error('prefix') input-error @enderror">
                    @error('prefix')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Duration Value</label>
                    <input type="number" name="duration_value" value="{{ old('duration_value', 1) }}" min="1" class="input @error('duration_value') input-error @enderror">
                    @error('duration_value')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Duration Unit</label>
                    <select name="duration_unit" class="input @error('duration_unit') input-error @enderror">
                        <option value="hours" {{ old('duration_unit') === 'hours' ? 'selected' : '' }}>Hours</option>
                        <option value="days" {{ old('duration_unit', 'days') === 'days' ? 'selected' : '' }}>Days</option>
                        <option value="weeks" {{ old('duration_unit') === 'weeks' ? 'selected' : '' }}>Weeks</option>
                        <option value="months" {{ old('duration_unit') === 'months' ? 'selected' : '' }}>Months</option>
                    </select>
                    @error('duration_unit')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Price</label>
                    <input type="number" name="price" value="{{ old('price', 0) }}" step="0.01" min="0" class="input @error('price') input-error @enderror">
                    @error('price')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Voucher Preview</h3>
            </div>
            <div class="card-body">
                <p class="text-sm text-slate-500 mb-3">Example voucher codes that will be generated:</p>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-8 gap-2 max-h-48 overflow-y-auto">
                    <template x-for="i in Math.min(totalVouchers || 0, 20)" :key="i">
                        <span class="px-3 py-1.5 text-xs font-mono bg-slate-100 dark:bg-slate-700 rounded-lg text-slate-700 dark:text-slate-300" x-text="(codePrefix || '') + 'XXXX' + String(i).padStart(3, '0')"></span>
                    </template>
                    <p x-show="totalVouchers > 20" class="col-span-full text-xs text-slate-400">...and <span x-text="totalVouchers - 20"></span> more</p>
                    <p x-show="!totalVouchers" class="col-span-full text-center py-4 text-slate-500">Fill in the total vouchers to preview.</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Generate Batch</button>
            <a href="{{ route('hotspot.batches.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
