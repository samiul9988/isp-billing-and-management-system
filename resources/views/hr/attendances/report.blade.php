@extends('layouts.app')

@section('title', 'Attendance Report - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Attendance Report</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Monthly attendance summary</p>
        </div>
        <button onclick="window.print()" class="btn-outline btn-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
            Print
        </button>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Filter</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="label">Month</label>
                    <input type="month" name="month" value="{{ request('month', now()->format('Y-m')) }}" class="input">
                </div>
                <div>
                    <label class="label">Department</label>
                    <select name="department_id" class="input">
                        <option value="">All Departments</option>
                        @foreach($departments ?? [] as $department)
                            <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary btn-sm flex-1">Generate</button>
                    <a href="{{ route('hr.attendance-report') }}" class="btn-secondary btn-sm flex-1">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        @php
            $summary = $reportSummary ?? [];
            $stats = [
                ['Total Days', $summary['total_days'] ?? 0, 'from-slate-500 to-slate-600'],
                ['Present', $summary['present'] ?? 0, 'from-emerald-500 to-emerald-600'],
                ['Absent', $summary['absent'] ?? 0, 'from-red-500 to-rose-600'],
                ['Late', $summary['late'] ?? 0, 'from-amber-500 to-amber-600'],
                ['Half Day', $summary['half_day'] ?? 0, 'from-orange-500 to-orange-600'],
                ['Leave', $summary['leave'] ?? 0, 'from-blue-500 to-blue-600'],
            ];
        @endphp
        @foreach($stats as $stat)
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br {{ $stat[2] }}">
                <span class="text-white font-bold text-xs">{{ substr($stat[0], 0, 1) }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $stat[1] }}</p>
                <p class="stat-label">{{ $stat[0] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Employee ID</th>
                        <th>Department</th>
                        <th class="text-center">Total Days</th>
                        <th class="text-center">Present</th>
                        <th class="text-center">Absent</th>
                        <th class="text-center">Late</th>
                        <th class="text-center">Half Day</th>
                        <th class="text-center">Leave</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendanceReport ?? [] as $record)
                    <tr>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $record->employee->full_name ?? $record->employee_name ?? 'N/A' }}</td>
                        <td class="font-mono text-xs">{{ $record->employee->employee_id ?? $record->employee_id ?? '-' }}</td>
                        <td>{{ $record->employee->department->name ?? '-' }}</td>
                        <td class="text-center">{{ $record->total_days ?? 0 }}</td>
                        <td class="text-center text-success-600 font-medium">{{ $record->present ?? 0 }}</td>
                        <td class="text-center text-danger-600 font-medium">{{ $record->absent ?? 0 }}</td>
                        <td class="text-center text-amber-600 font-medium">{{ $record->late ?? 0 }}</td>
                        <td class="text-center text-orange-600 font-medium">{{ $record->half_day ?? 0 }}</td>
                        <td class="text-center text-blue-600 font-medium">{{ $record->leave ?? 0 }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center py-12 text-slate-500">No attendance data found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
