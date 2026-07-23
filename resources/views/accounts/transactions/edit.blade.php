@extends('layouts.app')

@section('title', 'Edit Transaction - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('accounts.transactions.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Transaction</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update transaction #{{ $transaction->id }}</p>
        </div>
    </div>

    <form action="{{ route('accounts.transactions.update', $transaction) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Transaction Details</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Account <span class="text-danger-500">*</span></label>
                    <select name="account_id" class="input @error('account_id') input-error @enderror" required>
                        <option value="">Select Account</option>
                        @foreach($accounts ?? [] as $account)
                            <option value="{{ $account->id }}" {{ old('account_id', $transaction->account_id) == $account->id ? 'selected' : '' }}>{{ $account->code }} - {{ $account->name }}</option>
                        @endforeach
                    </select>
                    @error('account_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Type <span class="text-danger-500">*</span></label>
                    <div class="flex gap-4 mt-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="type" value="debit" {{ old('type', $transaction->type) === 'debit' ? 'checked' : '' }} class="rounded-full border-slate-300 text-primary-600 focus:ring-primary-500">
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Debit</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="type" value="credit" {{ old('type', $transaction->type) === 'credit' ? 'checked' : '' }} class="rounded-full border-slate-300 text-danger-500 focus:ring-danger-500">
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Credit</span>
                        </label>
                    </div>
                    @error('type')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Amount <span class="text-danger-500">*</span></label>
                    <input type="number" name="amount" value="{{ old('amount', $transaction->amount) }}" step="0.01" min="0.01" class="input @error('amount') input-error @enderror" required>
                    @error('amount')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Transaction Date <span class="text-danger-500">*</span></label>
                    <input type="date" name="transaction_date" value="{{ old('transaction_date', ($transaction->transaction_date ?? $transaction->created_at)?->format('Y-m-d')) }}" class="input @error('transaction_date') input-error @enderror" required>
                    @error('transaction_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Reference No</label>
                    <input type="text" name="reference_no" value="{{ old('reference_no', $transaction->reference_no) }}" class="input @error('reference_no') input-error @enderror">
                    @error('reference_no')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Link to Customer</label>
                    <select name="customer_id" class="input @error('customer_id') input-error @enderror">
                        <option value="">None</option>
                        @foreach($customers ?? [] as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', $transaction->customer_id) == $customer->id ? 'selected' : '' }}>{{ $customer->fullname }} ({{ $customer->username }})</option>
                        @endforeach
                    </select>
                    @error('customer_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Link to Supplier</label>
                    <select name="supplier_id" class="input @error('supplier_id') input-error @enderror">
                        <option value="">None</option>
                        @foreach($suppliers ?? [] as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id', $transaction->supplier_id) == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                    @error('supplier_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Description</label>
                    <textarea name="description" rows="3" class="input @error('description') input-error @enderror" placeholder="Transaction description...">{{ old('description', $transaction->description) }}</textarea>
                    @error('description')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Transaction</button>
            <a href="{{ route('accounts.transactions.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
