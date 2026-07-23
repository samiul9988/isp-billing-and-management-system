@extends('layouts.app')

@section('title', 'SMS Reports - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">SMS Reports</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">View SMS sending history and statistics</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-blue-500 to-blue-600 shadow-lg shadow-blue-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $totalSent ?? 0 }}</p>
                <p class="stat-label">Total Sent</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-lg shadow-emerald-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $successful ?? 0 }}</p>
                <p class="stat-label">Successful</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-red-500 to-rose-600 shadow-lg shadow-red-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $failed ?? 0 }}</p>
                <p class="stat-label">Failed</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-violet-500 to-purple-600 shadow-lg shadow-violet-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ number_format($totalCost ?? 0, 2) }}</p>
                <p class="stat-label">Total Cost</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Filter Reports</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="label">Start Date</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="input">
                </div>
                <div>
                    <label class="label">End Date</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="input">
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input">
                        <option value="">All Status</option>
                        <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Success</option>
                        <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary btn-sm flex-1">Filter</button>
                    <a href="{{ route('sms.reports') }}" class="btn-secondary btn-sm flex-1">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Recipient</th>
                        <th>Message</th>
                        <th>Gateway</th>
                        <th>Status</th>
                        <th>Cost</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports ?? [] as $report)
                    <tr>
                        <td class="text-sm text-slate-600 dark:text-slate-400 whitespace-nowrap">{{ $report->created_at->format('M d, Y h:i A') }}</td>
                        <td>
                            <div>
                                <p class="font-medium text-slate-800 dark:text-slate-200">{{ $report->recipient_name ?? $report->recipient }}</p>
                                <p class="text-xs text-slate-500">{{ $report->recipient_phone ?? $report->phone }}</p>
                            </div>
                        </td>
                        <td class="text-sm text-slate-600 dark:text-slate-400 max-w-xs truncate">{{ $report->message }}</td>
                        <td><span class="badge-slate">{{ $report->gateway ?? 'Default' }}</span></td>
                        <td>
                            @if($report->status === 'success' || $report->status === 'delivered')
                                <span class="badge-success">Success</span>
                            @elseif($report->status === 'failed')
                                <span class="badge-danger">Failed</span>
                            @elseif($report->status === 'pending')
                                <span class="badge-warning">Pending</span>
                            @else
                                <span class="badge-slate">{{ ucfirst($report->status) }}</span>
                            @endif
                        </td>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ number_format($report->cost ?? 0, 4) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-12 text-slate-500">No SMS reports found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($reports) && $reports->hasPages())
        <div class="card-footer">
            {{ $reports->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
