@extends('layouts.app')

@section('title', 'Add Advance Salary - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('hr.advance-salaries.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Add Advance Salary</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Record a new advance salary request</p>
        </div>
    </div>

    <form action="{{ route('hr.advance-salaries.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Advance Details</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">Employee <span class="text-danger-500">*</span></label>
                    <select name="employee_id" class="input @error('employee_id') input-error @enderror" required>
                        <option value="">Select Employee</option>
                        @foreach($employees ?? [] as $employee)
                            <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>{{ $employee->full_name }} ({{ $employee->employee_id }})</option>
                        @endforeach
                    </select>
                    @error('employee_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Amount <span class="text-danger-500">*</span></label>
                    <input type="number" name="amount" value="{{ old('amount') }}" step="0.01" min="0.01" class="input @error('amount') input-error @enderror" required>
                    @error('amount')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Date <span class="text-danger-500">*</span></label>
                    <input type="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" class="input @error('date') input-error @enderror" required>
                    @error('date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ old('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ old('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Reason <span class="text-danger-500">*</span></label>
                    <textarea name="reason" rows="3" class="input @error('reason') input-error @enderror" required>{{ old('reason') }}</textarea>
                    @error('reason')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Save Advance</button>
            <a href="{{ route('hr.advance-salaries.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
