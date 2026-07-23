@extends('layouts.app')

@section('title', 'Edit Payroll - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('hr.payrolls.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Payroll</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update payroll record</p>
        </div>
    </div>

    <form action="{{ route('hr.payrolls.update', $payroll) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Payroll Details</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Employee <span class="text-danger-500">*</span></label>
                    <select name="employee_id" class="input @error('employee_id') input-error @enderror" required>
                        <option value="">Select Employee</option>
                        @foreach($employees ?? [] as $employee)
                            <option value="{{ $employee->id }}" {{ old('employee_id', $payroll->employee_id) == $employee->id ? 'selected' : '' }}>{{ $employee->full_name }} ({{ $employee->employee_id }})</option>
                        @endforeach
                    </select>
                    @error('employee_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Period / Month <span class="text-danger-500">*</span></label>
                    <input type="month" name="period" value="{{ old('period', $payroll->period) }}" class="input @error('period') input-error @enderror" required>
                    @error('period')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Gross Amount <span class="text-danger-500">*</span></label>
                    <input type="number" name="gross_amount" value="{{ old('gross_amount', $payroll->gross_amount) }}" step="0.01" min="0" class="input @error('gross_amount') input-error @enderror" required>
                    @error('gross_amount')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Deductions</label>
                    <input type="number" name="deductions" value="{{ old('deductions', $payroll->deductions) }}" step="0.01" min="0" class="input @error('deductions') input-error @enderror">
                    @error('deductions')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Net Pay</label>
                    <input type="number" name="net_pay" value="{{ old('net_pay', $payroll->net_pay) }}" step="0.01" min="0" class="input @error('net_pay') input-error @enderror">
                    @error('net_pay')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Payment Date</label>
                    <input type="date" name="payment_date" value="{{ old('payment_date', $payroll->payment_date?->format('Y-m-d')) }}" class="input @error('payment_date') input-error @enderror">
                    @error('payment_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Payment Method</label>
                    <select name="payment_method" class="input @error('payment_method') input-error @enderror">
                        <option value="bank" {{ old('payment_method', $payroll->payment_method) === 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                        <option value="cash" {{ old('payment_method', $payroll->payment_method) === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="check" {{ old('payment_method', $payroll->payment_method) === 'check' ? 'selected' : '' }}>Check</option>
                    </select>
                    @error('payment_method')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="pending" {{ old('status', $payroll->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ old('status', $payroll->status) === 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Remarks</label>
                    <textarea name="remarks" rows="3" class="input @error('remarks') input-error @enderror">{{ old('remarks', $payroll->remarks) }}</textarea>
                    @error('remarks')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Payroll</button>
            <a href="{{ route('hr.payrolls.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
