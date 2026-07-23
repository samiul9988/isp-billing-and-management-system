@extends('layouts.app')

@section('title', 'Employee Detail - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('hr.employees.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $employee->full_name }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Employee ID: {{ $employee->employee_id }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="card lg:col-span-1">
            <div class="card-body text-center">
                @if($employee->photo)
                    <img src="{{ asset('storage/' . $employee->photo) }}" alt="{{ $employee->full_name }}" class="w-24 h-24 rounded-2xl object-cover mx-auto mb-3">
                @else
                    <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white text-2xl font-bold mx-auto mb-3">
                        {{ strtoupper(substr($employee->full_name, 0, 2)) }}
                    </div>
                @endif
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">{{ $employee->full_name }}</h2>
                <p class="text-sm text-slate-500">{{ $employee->designation->name ?? 'N/A' }}</p>
                <p class="text-sm text-slate-500">{{ $employee->department->name ?? 'N/A' }}</p>
                <div class="mt-3">
                    @if(($employee->status ?? 'active') === 'active')
                        <span class="badge-success">Active</span>
                    @else
                        <span class="badge-slate">Inactive</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="card lg:col-span-2">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Personal Information</h3>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-slate-500">Email</p>
                        <p class="text-sm font-medium">{{ $employee->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Phone</p>
                        <p class="text-sm font-medium">{{ $employee->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">NID</p>
                        <p class="text-sm font-medium">{{ $employee->nid ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Address</p>
                        <p class="text-sm font-medium">{{ $employee->address ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Hire Date</p>
                        <p class="text-sm font-medium">{{ $employee->hire_date ? $employee->hire_date->format('F d, Y') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Salary</p>
                        <p class="text-sm font-medium font-mono">{{ number_format($employee->salary ?? 0, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Shift</p>
                        <p class="text-sm font-medium">{{ $employee->shift->name ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Attendance Summary</h3>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-4 gap-3 text-center">
                    <div class="p-3 bg-slate-50 dark:bg-slate-800 rounded-xl">
                        <p class="text-lg font-bold text-slate-800 dark:text-white">{{ $attendanceSummary->total_days ?? 0 }}</p>
                        <p class="text-xs text-slate-500">Total Days</p>
                    </div>
                    <div class="p-3 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl">
                        <p class="text-lg font-bold text-emerald-600">{{ $attendanceSummary->present ?? 0 }}</p>
                        <p class="text-xs text-emerald-500">Present</p>
                    </div>
                    <div class="p-3 bg-red-50 dark:bg-red-900/20 rounded-xl">
                        <p class="text-lg font-bold text-red-600">{{ $attendanceSummary->absent ?? 0 }}</p>
                        <p class="text-xs text-red-500">Absent</p>
                    </div>
                    <div class="p-3 bg-amber-50 dark:bg-amber-900/20 rounded-xl">
                        <p class="text-lg font-bold text-amber-600">{{ ($attendanceSummary->late ?? 0) + ($attendanceSummary->half_day ?? 0) }}</p>
                        <p class="text-xs text-amber-500">Late/HD</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Leave Balance</h3>
            </div>
            <div class="card-body">
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-sm">Sick Leave</span>
                        <span class="text-sm font-medium">{{ $leaveBalance->sick ?? 0 }} / 12</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm">Casual Leave</span>
                        <span class="text-sm font-medium">{{ $leaveBalance->casual ?? 0 }} / 10</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm">Annual Leave</span>
                        <span class="text-sm font-medium">{{ $leaveBalance->annual ?? 0 }} / 20</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Salary History</h3>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr><th>Month</th><th>Net Salary</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($salaryHistory ?? [] as $salary)
                        <tr>
                            <td class="text-sm">{{ $salary->month ?? '-' }}</td>
                            <td class="font-mono text-sm">{{ number_format($salary->net_salary ?? 0, 2) }}</td>
                            <td><span class="badge-success">Paid</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-6 text-slate-500">No salary records.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
