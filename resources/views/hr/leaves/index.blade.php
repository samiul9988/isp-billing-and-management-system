@extends('layouts.app')

@section('title', 'Leaves - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="leavesIndex">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Leave Management</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage employee leave applications</p>
        </div>
        <a href="{{ route('hr.leaves.create') }}" class="btn-primary">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Apply Leave
        </a>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Days</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves ?? [] as $leave)
                    <tr>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $leave->employee->full_name ?? 'N/A' }}</td>
                        <td>
                            @php
                                $typeColors = ['sick' => 'badge-danger', 'casual' => 'badge-warning', 'annual' => 'badge-success', 'unpaid' => 'badge-slate'];
                            @endphp
                            <span class="{{ $typeColors[$leave->leave_type] ?? 'badge-slate' }}">{{ ucfirst($leave->leave_type) }}</span>
                        </td>
                        <td class="text-xs">{{ $leave->start_date ? $leave->start_date->format('M d, Y') : '-' }}</td>
                        <td class="text-xs">{{ $leave->end_date ? $leave->end_date->format('M d, Y') : '-' }}</td>
                        <td class="text-center">{{ $leave->days ?? 0 }}</td>
                        <td>
                            @if(($leave->status ?? '') === 'approved')
                                <span class="badge-success">Approved</span>
                            @elseif(($leave->status ?? '') === 'rejected')
                                <span class="badge-danger">Rejected</span>
                            @else
                                <span class="badge-warning">Pending</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('hr.leaves.edit', $leave) }}" class="btn-icon btn-sm bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/40">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                </a>
                                @if(($leave->status ?? '') === 'pending')
                                <form action="{{ route('hr.leaves.approve', $leave) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="btn-icon btn-sm bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    </button>
                                </form>
                                <form action="{{ route('hr.leaves.reject', $leave) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="btn-icon btn-sm bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-slate-500">No leave applications found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($leaves) && $leaves->hasPages())
        <div class="card-footer">
            {{ $leaves->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
