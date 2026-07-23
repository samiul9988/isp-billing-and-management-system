@extends('layouts.app')

@section('title', 'Mark Attendance - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="attendanceForm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Mark Attendance</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Record daily employee attendance</p>
        </div>
    </div>

    <form action="{{ route('hr.attendances.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Attendance Date</h3>
            </div>
            <div class="card-body">
                <div class="max-w-xs">
                    <label class="label">Date</label>
                    <input type="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" class="input @error('date') input-error @enderror">
                    @error('date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Employees</h3>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Employee ID</th>
                            <th>Status</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees ?? [] as $key => $employee)
                        <tr>
                            <td class="font-medium text-slate-800 dark:text-slate-200">{{ $employee->full_name }}</td>
                            <td class="font-mono text-xs">{{ $employee->employee_id }}</td>
                            <td>
                                <select name="attendances[{{ $key }}][status]" class="input input-sm">
                                    <option value="present" {{ old("attendances.$key.status") === 'present' ? 'selected' : '' }}>Present</option>
                                    <option value="absent" {{ old("attendances.$key.status") === 'absent' ? 'selected' : '' }}>Absent</option>
                                    <option value="late" {{ old("attendances.$key.status") === 'late' ? 'selected' : '' }}>Late</option>
                                    <option value="half_day" {{ old("attendances.$key.status") === 'half_day' ? 'selected' : '' }}>Half Day</option>
                                    <option value="leave" {{ old("attendances.$key.status") === 'leave' ? 'selected' : '' }}>Leave</option>
                                </select>
                                <input type="hidden" name="attendances[{{ $key }}][employee_id]" value="{{ $employee->id }}">
                            </td>
                            <td>
                                <input type="time" name="attendances[{{ $key }}][check_in]" value="{{ old("attendances.$key.check_in") }}" class="input">
                            </td>
                            <td>
                                <input type="time" name="attendances[{{ $key }}][check_out]" value="{{ old("attendances.$key.check_out") }}" class="input">
                            </td>
                            <td>
                                <input type="text" name="attendances[{{ $key }}][remarks]" value="{{ old("attendances.$key.remarks") }}" class="input" placeholder="Optional">
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-12 text-slate-500">No employees found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(count($employees ?? []) > 0)
        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Save Attendance</button>
            <a href="{{ route('hr.attendances.index') }}" class="btn-secondary">Cancel</a>
        </div>
        @endif
    </form>
</div>
@endsection
