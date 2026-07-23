@extends('layouts.app')

@section('title', 'Login Activity - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Login Activity</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Track user login history</p>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>IP Address</th>
                        <th>Action</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities ?? [] as $activity)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr($activity->causer->name ?? 'S', 0, 2)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-slate-800 dark:text-slate-200">{{ $activity->causer->name ?? 'System' }}</p>
                                    <p class="text-xs text-slate-500">{{ $activity->causer->email ?? '' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-xs font-mono">{{ $activity->properties['ip'] ?? 'N/A' }}</td>
                        <td>
                            @if(str_contains($activity->description, 'login'))
                                <span class="badge-success">Login</span>
                            @elseif(str_contains($activity->description, 'logout'))
                                <span class="badge-slate">Logout</span>
                            @elseif(str_contains($activity->description, 'failed'))
                                <span class="badge-danger">Failed</span>
                            @else
                                <span class="badge-primary">{{ $activity->description }}</span>
                            @endif
                        </td>
                        <td class="text-xs text-slate-500">{{ $activity->created_at->diffForHumans() }}<br>{{ $activity->created_at->format('M d, Y h:i A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-12 text-slate-500">No login activity recorded.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($activities) && $activities->hasPages())
        <div class="card-footer">
            {{ $activities->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
