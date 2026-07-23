@extends('layouts.app')

@section('title', 'Active Sessions - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="sessionsIndex">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Active Sessions</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Monitor currently connected hotspot users</p>
        </div>
        <button onclick="location.reload()" class="btn-outline btn-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182"/></svg>
            Refresh
        </button>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>IP Address</th>
                        <th>MAC Address</th>
                        <th>Started</th>
                        <th>Uptime</th>
                        <th>Data Used</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sessions ?? [] as $session)
                    <tr>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $session->username }}</td>
                        <td class="font-mono text-xs">{{ $session->ip_address ?? '-' }}</td>
                        <td class="font-mono text-xs">{{ $session->mac_address ?? '-' }}</td>
                        <td class="text-xs">{{ ($session->started_at ?? null)?->format('M d, Y H:i') }}</td>
                        <td class="text-sm">{{ $session->uptime ?? '-' }}</td>
                        <td class="text-sm">{{ $session->data_used ?? '-' }}</td>
                        <td>
                            <button @click="disconnect('{{ $session->id ?? '' }}', '{{ addslashes($session->username) }}')" class="btn-danger btn-sm">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5.636 5.636a9 9 0 1012.728 0M12 3v9"/></svg>
                                Disconnect
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-slate-500">No active sessions.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('sessionsIndex', () => ({
            disconnect(id, username) {
                Swal.fire({
                    title: 'Disconnect User?',
                    text: `Are you sure you want to disconnect "${username}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, disconnect!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `#`;
                        form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="DELETE">';
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }
        }));
    });
</script>
@endpush
