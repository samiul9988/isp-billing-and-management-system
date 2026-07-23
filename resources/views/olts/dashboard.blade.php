@extends('layouts.app')

@section('title', 'OLT Dashboard - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">OLT Dashboard</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Optical Line Terminal overview and statistics</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="card stat-card">
            <div class="stat-icon bg-gradient-to-br from-blue-500 to-blue-600 shadow-lg shadow-blue-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $totalOlts ?? 0 }}</p>
                <p class="stat-label">Total OLTs</p>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-lg shadow-emerald-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $activeOlts ?? 0 }}</p>
                <p class="stat-label">Active OLTs</p>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon bg-gradient-to-br from-red-500 to-rose-600 shadow-lg shadow-red-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $faultyOlts ?? 0 }}</p>
                <p class="stat-label">Faulty OLTs</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">ONU Distribution</h3>
        </div>
        <div class="card-body">
            <div class="space-y-4">
                @forelse($olts ?? [] as $olt)
                @php
                    $total = $olt->total_ports ?? 16;
                    $used = $olt->onus_count ?? 0;
                    $pct = $total > 0 ? ($used / $total) * 100 : 0;
                @endphp
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $olt->name }}</span>
                        <span class="text-xs text-slate-500">{{ $used }}/{{ $total }}</span>
                    </div>
                    <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-2.5 overflow-hidden">
                        <div class="h-2.5 rounded-full bg-gradient-to-r from-primary-500 to-primary-700 transition-all duration-500" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
                @empty
                <p class="text-center text-slate-500 py-8">No OLT data available.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">OLT Status Summary</h3>
            </div>
            <div class="card-body">
                <div class="flex items-center justify-center h-48">
                    <div class="text-center space-y-3">
                        <div class="relative w-32 h-32 mx-auto">
                            <svg class="w-32 h-32 -rotate-90" viewBox="0 0 36 36">
                                <circle cx="18" cy="18" r="15.9" fill="none" stroke="currentColor" stroke-width="2" class="text-slate-200 dark:text-slate-700"/>
                                @php $activePct = ($totalOlts ?? 0) > 0 ? (($activeOlts ?? 0) / ($totalOlts ?? 1)) * 100 : 0; @endphp
                                <circle cx="18" cy="18" r="15.9" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    class="text-emerald-500" stroke-dasharray="{{ $activePct }}, 100"/>
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span class="text-xl font-bold text-slate-800 dark:text-white">{{ round($activePct) }}%</span>
                            </div>
                        </div>
                        <p class="text-sm text-slate-500">Uptime Rate</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Top ONU-Allocated OLTs</h3>
            </div>
            <div class="card-body">
                <div class="space-y-3">
                    @forelse(($oltsSorted ?? $olts ?? [])->take(5) as $olt)
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center text-primary-600 dark:text-primary-400 text-xs font-bold">
                            {{ Str::limit($olt->name, 2, '') }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-800 dark:text-slate-200 truncate">{{ $olt->name }}</p>
                            <p class="text-xs text-slate-500">{{ $olt->onus_count ?? 0 }} ONUs</p>
                        </div>
                        <span class="badge-primary">{{ $olt->vendor ?? 'N/A' }}</span>
                    </div>
                    @empty
                    <p class="text-center text-slate-500 py-4">No OLTs available.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
