@extends('layouts.app')

@section('title', 'Edit Bandwidth Sale Invoice - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('bandwidth.sales.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Bandwidth Sale Invoice</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update sale invoice: {{ $sale->invoice_no }}</p>
        </div>
    </div>

    <form action="{{ route('bandwidth.sales.update', $sale) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Sale Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Customer <span class="text-danger-500">*</span></label>
                    <select name="customer_id" class="input @error('customer_id') input-error @enderror" required>
                        <option value="">Select Customer</option>
                        @foreach($customers ?? [] as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', $sale->customer_id) == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                        @endforeach
                    </select>
                    @error('customer_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Bandwidth Item <span class="text-danger-500">*</span></label>
                    <select name="item_id" class="input @error('item_id') input-error @enderror" required>
                        <option value="">Select Item</option>
                        @foreach($items ?? [] as $item)
                            <option value="{{ $item->id }}" {{ old('item_id', $sale->item_id) == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                        @endforeach
                    </select>
                    @error('item_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Category</label>
                    <select name="category_id" class="input @error('category_id') input-error @enderror">
                        <option value="">Select Category</option>
                        @foreach($categories ?? [] as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $sale->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Amount <span class="text-danger-500">*</span></label>
                    <input type="number" name="amount" value="{{ old('amount', $sale->amount) }}" step="0.01" class="input @error('amount') input-error @enderror" required>
                    @error('amount')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Bandwidth Amount</label>
                    <input type="number" name="bandwidth_amount" value="{{ old('bandwidth_amount', $sale->bandwidth_amount) }}" step="0.01" class="input @error('bandwidth_amount') input-error @enderror">
                    @error('bandwidth_amount')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="unpaid" {{ old('status', $sale->status) === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="partial" {{ old('status', $sale->status) === 'partial' ? 'selected' : '' }}>Partial</option>
                        <option value="paid" {{ old('status', $sale->status) === 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">From Date <span class="text-danger-500">*</span></label>
                    <input type="date" name="from_date" value="{{ old('from_date', $sale->from_date?->format('Y-m-d')) }}" class="input @error('from_date') input-error @enderror" required>
                    @error('from_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">To Date</label>
                    <input type="date" name="to_date" value="{{ old('to_date', $sale->to_date?->format('Y-m-d')) }}" class="input @error('to_date') input-error @enderror">
                    @error('to_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-3">
                    <label class="label">Notes</label>
                    <textarea name="notes" rows="2" class="input @error('notes') input-error @enderror" placeholder="Invoice notes...">{{ old('notes', $sale->notes) }}</textarea>
                    @error('notes')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Invoice</button>
            <a href="{{ route('bandwidth.sales.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
