@extends('layouts.app')

@section('title', 'Router Logs - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('mikrotik.routers.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Router Sync Logs</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Sync history for: {{ $router->name }} ({{ $router->ip_address }})</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Sync Logs</h3>
            <form action="{{ route('mikrotik.routers.sync', $router) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn-primary btn-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                    Sync Now
                </button>
            </form>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Action</th>
                        <th>Status</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs ?? [] as $log)
                    <tr>
                        <td class="text-xs text-slate-500">{{ $log->created_at->format('d M Y, h:i A') }}</td>
                        <td>
                            @if($log->action === 'sync')
                                <span class="badge-primary">Sync</span>
                            @elseif($log->action === 'import')
                                <span class="badge-success">Import</span>
                            @elseif($log->action === 'export')
                                <span class="badge-warning">Export</span>
                            @else
                                <span class="badge-slate">{{ ucfirst($log->action) }}</span>
                            @endif
                        </td>
                        <td>
                            @if($log->status === 'success')
                                <span class="badge-success">Success</span>
                            @elseif($log->status === 'failed')
                                <span class="badge-danger">Failed</span>
                            @elseif($log->status === 'pending')
                                <span class="badge-warning">Pending</span>
                            @else
                                <span class="badge-slate">{{ ucfirst($log->status) }}</span>
                            @endif
                        </td>
                        <td>{{ $log->message }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-12 text-slate-500">No sync logs found.</td>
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
