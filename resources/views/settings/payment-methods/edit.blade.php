@extends('layouts.app')

@section('title', 'Edit Payment Method - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="max-w-lg space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('settings.payment-methods.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Payment Method</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $paymentMethod->name }}</p>
        </div>
    </div>

    <form action="{{ route('settings.payment-methods.update', $paymentMethod) }}" method="POST">
        @csrf @method('PUT')
        <div class="card">
            <div class="card-body space-y-4">
                <div>
                    <label class="label">Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $paymentMethod->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Account Number</label>
                    <input type="text" name="account_number" value="{{ old('account_number', $paymentMethod->account_number) }}" class="input">
                    @error('account_number')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Description</label>
                    <textarea name="description" rows="2" class="input">{{ old('description', $paymentMethod->description) }}</textarea>
                    @error('description')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', $paymentMethod->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $paymentMethod->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="card-footer flex items-center gap-3">
                <button type="submit" class="btn-primary">Update Method</button>
                <a href="{{ route('settings.payment-methods.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
