@extends('layouts.app')

@section('title', 'Add Account - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('accounts.chart.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Add New Account</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Create a new chart of account</p>
        </div>
    </div>

    <form action="{{ route('accounts.chart.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Account Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Parent Account</label>
                    <select name="parent_id" class="input @error('parent_id') input-error @enderror">
                        <option value="">None (Top Level)</option>
                        @foreach($accounts ?? [] as $parent)
                            <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>{{ $parent->code }} - {{ $parent->name }}</option>
                        @endforeach
                    </select>
                    @error('parent_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Code <span class="text-danger-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code') }}" placeholder="e.g. 1001" class="input @error('code') input-error @enderror" required>
                    @error('code')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Type <span class="text-danger-500">*</span></label>
                    <select name="type" class="input @error('type') input-error @enderror" required>
                        <option value="">Select Type</option>
                        <option value="asset" {{ old('type') === 'asset' ? 'selected' : '' }}>Asset</option>
                        <option value="liability" {{ old('type') === 'liability' ? 'selected' : '' }}>Liability</option>
                        <option value="equity" {{ old('type') === 'equity' ? 'selected' : '' }}>Equity</option>
                        <option value="income" {{ old('type') === 'income' ? 'selected' : '' }}>Income</option>
                        <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>Expense</option>
                    </select>
                    @error('type')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Opening Balance</label>
                    <input type="number" name="opening_balance" value="{{ old('opening_balance', 0) }}" step="0.01" class="input @error('opening_balance') input-error @enderror">
                    @error('opening_balance')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Description</label>
                    <textarea name="description" rows="3" class="input @error('description') input-error @enderror" placeholder="Optional description...">{{ old('description') }}</textarea>
                    @error('description')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Save Account</button>
            <a href="{{ route('accounts.chart.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
