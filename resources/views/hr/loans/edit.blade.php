@extends('layouts.app')

@section('title', 'Edit Loan - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="loanForm">
    <div class="flex items-center gap-4">
        <a href="{{ route('hr.loans.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Loan</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update loan record</p>
        </div>
    </div>

    <form action="{{ route('hr.loans.update', $loan) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Loan Details</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Employee <span class="text-danger-500">*</span></label>
                    <select name="employee_id" class="input @error('employee_id') input-error @enderror" required>
                        <option value="">Select Employee</option>
                        @foreach($employees ?? [] as $employee)
                            <option value="{{ $employee->id }}" {{ old('employee_id', $loan->employee_id) == $employee->id ? 'selected' : '' }}>{{ $employee->full_name }} ({{ $employee->employee_id }})</option>
                        @endforeach
                    </select>
                    @error('employee_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Amount <span class="text-danger-500">*</span></label>
                    <input type="number" name="amount" x-model.number="loanAmount" value="{{ old('amount', $loan->amount) }}" step="0.01" min="0.01" class="input @error('amount') input-error @enderror" required>
                    @error('amount')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Interest Rate (%)</label>
                    <input type="number" name="interest_rate" x-model.number="interestRate" value="{{ old('interest_rate', $loan->interest_rate) }}" step="0.01" min="0" class="input @error('interest_rate') input-error @enderror">
                    @error('interest_rate')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Total Installments <span class="text-danger-500">*</span></label>
                    <input type="number" name="total_installments" x-model.number="totalInstallments" value="{{ old('total_installments', $loan->total_installments) }}" min="1" class="input @error('total_installments') input-error @enderror" required>
                    @error('total_installments')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Monthly Installment</label>
                    <p class="text-lg font-bold font-mono text-primary-600" x-text="(totalInstallments > 0 ? ((loanAmount + (loanAmount * interestRate / 100)) / totalInstallments).toFixed(2) : '0.00')">0.00</p>
                </div>
                <div>
                    <label class="label">Total Payable</label>
                    <p class="text-lg font-bold font-mono text-amber-600" x-text="(loanAmount + (loanAmount * interestRate / 100)).toFixed(2)">0.00</p>
                </div>
                <div>
                    <label class="label">Start Date <span class="text-danger-500">*</span></label>
                    <input type="date" name="start_date" value="{{ old('start_date', $loan->start_date?->format('Y-m-d')) }}" class="input @error('start_date') input-error @enderror" required>
                    @error('start_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', $loan->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $loan->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="completed" {{ old('status', $loan->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Description</label>
                    <textarea name="description" rows="3" class="input @error('description') input-error @enderror">{{ old('description', $loan->description) }}</textarea>
                    @error('description')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Loan</button>
            <a href="{{ route('hr.loans.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
