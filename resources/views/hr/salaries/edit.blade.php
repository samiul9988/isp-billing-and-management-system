@extends('layouts.app')

@section('title', 'Edit Salary - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="salaryForm">
    <div class="flex items-center gap-4">
        <a href="{{ route('hr.salaries.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Salary</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update salary record</p>
        </div>
    </div>

    <form action="{{ route('hr.salaries.update', $salary) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Salary Details</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Employee <span class="text-danger-500">*</span></label>
                    <select name="employee_id" class="input @error('employee_id') input-error @enderror" required>
                        <option value="">Select Employee</option>
                        @foreach($employees ?? [] as $employee)
                            <option value="{{ $employee->id }}" {{ old('employee_id', $salary->employee_id) == $employee->id ? 'selected' : '' }}>{{ $employee->full_name }} ({{ $employee->employee_id }})</option>
                        @endforeach
                    </select>
                    @error('employee_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Month / Year <span class="text-danger-500">*</span></label>
                    <input type="month" name="month" value="{{ old('month', $salary->month) }}" class="input @error('month') input-error @enderror" required>
                    @error('month')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Basic Salary <span class="text-danger-500">*</span></label>
                    <input type="number" name="basic_salary" x-model.number="basicSalary" value="{{ old('basic_salary', $salary->basic_salary) }}" step="0.01" min="0" class="input @error('basic_salary') input-error @enderror" required>
                    @error('basic_salary')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Allowances</label>
                    <input type="number" name="allowances" x-model.number="allowances" value="{{ old('allowances', $salary->allowances) }}" step="0.01" min="0" class="input @error('allowances') input-error @enderror">
                    @error('allowances')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Deductions</label>
                    <input type="number" name="deductions" x-model.number="deductions" value="{{ old('deductions', $salary->deductions) }}" step="0.01" min="0" class="input @error('deductions') input-error @enderror">
                    @error('deductions')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Advance Deduction</label>
                    <input type="number" name="advance_deduction" x-model.number="advanceDeduction" value="{{ old('advance_deduction', $salary->advance_deduction) }}" step="0.01" min="0" class="input @error('advance_deduction') input-error @enderror">
                    @error('advance_deduction')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Loan Deduction</label>
                    <input type="number" name="loan_deduction" x-model.number="loanDeduction" value="{{ old('loan_deduction', $salary->loan_deduction) }}" step="0.01" min="0" class="input @error('loan_deduction') input-error @enderror">
                    @error('loan_deduction')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Net Salary (Auto-calculated)</label>
                    <p class="text-lg font-bold font-mono text-success-600" x-text="(basicSalary + allowances - deductions - advanceDeduction - loanDeduction).toFixed(2)">0.00</p>
                </div>
                <div>
                    <label class="label">Payment Date</label>
                    <input type="date" name="payment_date" value="{{ old('payment_date', $salary->payment_date?->format('Y-m-d')) }}" class="input @error('payment_date') input-error @enderror">
                    @error('payment_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="pending" {{ old('status', $salary->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ old('status', $salary->status) === 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Remarks</label>
                    <textarea name="remarks" rows="3" class="input @error('remarks') input-error @enderror">{{ old('remarks', $salary->remarks) }}</textarea>
                    @error('remarks')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Salary</button>
            <a href="{{ route('hr.salaries.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
