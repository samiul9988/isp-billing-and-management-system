@extends('layouts.app')

@section('title', 'OLT Details - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('olts.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">OLT Details: {{ $olt->name }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $olt->ip_address }} - {{ $olt->vendor }} {{ $olt->model }}</p>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="card stat-card">
            <div class="stat-icon bg-gradient-to-br from-blue-500 to-blue-600 shadow-lg shadow-blue-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 14.25h13.5m-13.5 0a3 3 0 01-3-3m3 3a3 3 0 100 6h13.5a3 3 0 100-6m-16.5-3a3 3 0 013-3h13.5a3 3 0 013 3m-19.5 0a4.5 4.5 0 01.9-2.7L5.737 5.1a3.375 3.375 0 012.7-1.35h7.126c1.062 0 2.062.5 2.7 1.35l2.587 3.45a4.5 4.5 0 01.9 2.7m0 0a3 3 0 01-3 3m0 3h.008v.008h-.008v-.008zm0-6h.008v.008h-.008v-.008zm-3 6h.008v.008h-.008v-.008zm0-6h.008v.008h-.008v-.008z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $olt->onus_count ?? 0 }}</p>
                <p class="stat-label">Total ONUs</p>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-lg shadow-emerald-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $olt->active_onus_count ?? 0 }}</p>
                <p class="stat-label">Active ONUs</p>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon bg-gradient-to-br from-amber-500 to-amber-600 shadow-lg shadow-amber-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $olt->inactive_onus_count ?? 0 }}</p>
                <p class="stat-label">Inactive ONUs</p>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon bg-gradient-to-br from-slate-500 to-slate-600 shadow-lg shadow-slate-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $olt->total_ports ?? 0 }}</p>
                <p class="stat-label">Total Ports</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">ONU List</h3>
                    <a href="{{ route('onus.create') }}" class="btn-primary btn-sm">Add ONU</a>
                </div>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Serial Number</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($olt->onus ?? [] as $onu)
                            <tr>
                                <td class="text-xs text-slate-500">#{{ $onu->id }}</td>
                                <td class="font-medium">{{ $onu->name }}</td>
                                <td>{{ $onu->serial_number }}</td>
                                <td>{{ $onu->customer->fullname ?? 'Unassigned' }}</td>
                                <td>
                                    @if($onu->status === 'active')
                                        <span class="badge-success">Active</span>
                                    @elseif($onu->status === 'faulty')
                                        <span class="badge-danger">Faulty</span>
                                    @elseif($onu->status === 'inactive')
                                        <span class="badge-warning">Inactive</span>
                                    @else
                                        <span class="badge-slate">{{ ucfirst($onu->status ?? 'Unknown') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center gap-1">
                                        <a href="{{ route('onus.show', $onu) }}" class="btn-icon btn-sm bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400 dark:hover:bg-emerald-900/40" title="View">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        </a>
                                        <a href="{{ route('onus.edit', $onu) }}" class="btn-icon btn-sm bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/40" title="Edit">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-slate-500">No ONUs connected to this OLT.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(isset($olt->onus) && method_exists($olt->onus, 'hasPages') && $olt->onus->hasPages())
                <div class="card-footer">
                    {{ $olt->onus->links() }}
                </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-1 space-y-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Device Info</h3>
                </div>
                <div class="card-body space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Name</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">{{ $olt->name }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">IP Address</span>
                        <span class="font-medium">{{ $olt->ip_address }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Port</span>
                        <span class="font-medium">{{ $olt->port ?? 23 }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Protocol</span>
                        <span class="badge-primary">{{ strtoupper($olt->protocol ?? 'N/A') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Vendor</span>
                        <span class="font-medium">{{ $olt->vendor ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Model</span>
                        <span class="font-medium">{{ $olt->model ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Brand</span>
                        <span class="font-medium">{{ $olt->brand ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Serial Number</span>
                        <span class="font-medium">{{ $olt->serial_number ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Firmware Version</span>
                        <span class="font-medium">{{ $olt->firmware_version ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">SNMP Version</span>
                        <span class="font-medium">{{ $olt->snmp_version ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">SNMP Community</span>
                        <span class="font-medium">{{ $olt->snmp_community ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Location</span>
                        <span class="font-medium">{{ $olt->location ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Status</span>
                        <span>
                            @if($olt->status === 'active')
                                <span class="badge-success">Active</span>
                            @elseif($olt->status === 'faulty')
                                <span class="badge-danger">Faulty</span>
                            @else
                                <span class="badge-slate">{{ ucfirst($olt->status ?? 'Unknown') }}</span>
                            @endif
                        </span>
                    </div>
                    @if($olt->description)
                    <div class="pt-2 border-t border-slate-200 dark:border-slate-700">
                        <p class="text-sm text-slate-500 mb-1">Description</p>
                        <p class="text-sm text-slate-700 dark:text-slate-300">{{ $olt->description }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('olts.edit', $olt) }}" class="btn-primary flex-1">Edit OLT</a>
            </div>
        </div>
    </div>
</div>
@endsection
