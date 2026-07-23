@extends('layouts.app')

@section('title', 'Edit Leave - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('hr.leaves.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Leave</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update leave application</p>
        </div>
    </div>

    <form action="{{ route('hr.leaves.update', $leave) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Leave Details</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">Employee <span class="text-danger-500">*</span></label>
                    <select name="employee_id" class="input @error('employee_id') input-error @enderror" required>
                        <option value="">Select Employee</option>
                        @foreach($employees ?? [] as $employee)
                            <option value="{{ $employee->id }}" {{ old('employee_id', $leave->employee_id) == $employee->id ? 'selected' : '' }}>{{ $employee->full_name }} ({{ $employee->employee_id }})</option>
                        @endforeach
                    </select>
                    @error('employee_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Leave Type <span class="text-danger-500">*</span></label>
                    <select name="leave_type" class="input @error('leave_type') input-error @enderror" required>
                        <option value="">Select Type</option>
                        <option value="sick" {{ old('leave_type', $leave->leave_type) === 'sick' ? 'selected' : '' }}>Sick Leave</option>
                        <option value="casual" {{ old('leave_type', $leave->leave_type) === 'casual' ? 'selected' : '' }}>Casual Leave</option>
                        <option value="annual" {{ old('leave_type', $leave->leave_type) === 'annual' ? 'selected' : '' }}>Annual Leave</option>
                        <option value="unpaid" {{ old('leave_type', $leave->leave_type) === 'unpaid' ? 'selected' : '' }}>Unpaid Leave</option>
                    </select>
                    @error('leave_type')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Start Date <span class="text-danger-500">*</span></label>
                    <input type="date" name="start_date" value="{{ old('start_date', $leave->start_date?->format('Y-m-d')) }}" class="input @error('start_date') input-error @enderror" required>
                    @error('start_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">End Date <span class="text-danger-500">*</span></label>
                    <input type="date" name="end_date" value="{{ old('end_date', $leave->end_date?->format('Y-m-d')) }}" class="input @error('end_date') input-error @enderror" required>
                    @error('end_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Reason <span class="text-danger-500">*</span></label>
                    <textarea name="reason" rows="4" class="input @error('reason') input-error @enderror" required>{{ old('reason', $leave->reason) }}</textarea>
                    @error('reason')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Leave</button>
            <a href="{{ route('hr.leaves.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
