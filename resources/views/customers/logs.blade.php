@extends('layouts.app')

@section('title', 'Customer Logs - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="customerLogs">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Customer Logs</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Activity and audit trail for customer operations</p>
        </div>
    </div>

    <form method="GET" action="{{ route('customers.logs') }}" class="card">
        <div class="card-body">
            <div class="flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[200px]">
                    <label class="label">Customer</label>
                    <select name="customer_id" class="input">
                        <option value="">All Customers</option>
                        @foreach($customers ?? [] as $customer)
                            <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->fullname }} ({{ $customer->username }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Action Type</label>
                    <select name="action" class="input">
                        <option value="">All Actions</option>
                        <option value="created" {{ request('action') === 'created' ? 'selected' : '' }}>Created</option>
                        <option value="updated" {{ request('action') === 'updated' ? 'selected' : '' }}>Updated</option>
                        <option value="deleted" {{ request('action') === 'deleted' ? 'selected' : '' }}>Deleted</option>
                        <option value="status_changed" {{ request('action') === 'status_changed' ? 'selected' : '' }}>Status Changed</option>
                        <option value="package_changed" {{ request('action') === 'package_changed' ? 'selected' : '' }}>Package Changed</option>
                        <option value="login" {{ request('action') === 'login' ? 'selected' : '' }}>Login</option>
                        <option value="payment" {{ request('action') === 'payment' ? 'selected' : '' }}>Payment</option>
                    </select>
                </div>
                <div>
                    <label class="label">User</label>
                    <select name="user_id" class="input">
                        <option value="">All Users</option>
                        @foreach($users ?? [] as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="input text-sm">
                </div>
                <div>
                    <label class="label">To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="input text-sm">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn-primary btn-sm">Filter</button>
                    <a href="{{ route('customers.logs') }}" class="btn-outline btn-sm">Reset</a>
                </div>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>Customer</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs ?? [] as $log)
                    <tr>
                        <td class="text-xs whitespace-nowrap text-slate-500">
                            {{ $log->created_at?->format('M d, Y h:i:s A') }}
                        </td>
                        <td class="font-medium text-slate-800 dark:text-slate-200">
                            {{ $log->customer?->fullname ?? 'N/A' }}
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-gradient-to-br from-slate-400 to-slate-500 flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr($log->user?->name ?? 'S', 0, 1)) }}
                                </div>
                                <span class="text-sm">{{ $log->user?->name ?? 'System' }}</span>
                            </div>
                        </td>
                        <td>
                            @if($log->action === 'created')
                                <span class="badge-success">Created</span>
                            @elseif($log->action === 'updated')
                                <span class="badge-primary">Updated</span>
                            @elseif($log->action === 'deleted')
                                <span class="badge-danger">Deleted</span>
                            @elseif($log->action === 'status_changed')
                                <span class="badge-warning">Status Changed</span>
                            @elseif($log->action === 'package_changed')
                                <span class="badge-warning">Package Changed</span>
                            @elseif($log->action === 'login')
                                <span class="badge-slate">Login</span>
                            @elseif($log->action === 'payment')
                                <span class="badge-primary">Payment</span>
                            @else
                                <span class="badge-slate">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span>
                            @endif
                        </td>
                        <td class="max-w-md">
                            <p class="text-sm text-slate-600 dark:text-slate-400 truncate" title="{{ $log->description }}">
                                {{ $log->description ?? 'N/A' }}
                            </p>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-slate-500">No logs found for the selected filters.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($logs) && $logs->hasPages())
        <div class="card-footer">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
