@extends('layouts.app')

@section('title', 'Network Diagram - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Network Diagram</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Visual overview of your network infrastructure</p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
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
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 14.25h13.5m-13.5 0a3 3 0 01-3-3m3 3a3 3 0 100 6h13.5a3 3 0 100-6m-16.5-3a3 3 0 013-3h13.5a3 3 0 013 3m-19.5 0a4.5 4.5 0 01.9-2.7L5.737 5.1a3.375 3.375 0 012.7-1.35h7.126c1.062 0 2.062.5 2.7 1.35l2.587 3.45a4.5 4.5 0 01.9 2.7m0 0a3 3 0 01-3 3m0 3h.008v.008h-.008v-.008zm0-6h.008v.008h-.008v-.008zm-3 6h.008v.008h-.008v-.008zm0-6h.008v.008h-.008v-.008z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $totalOnus ?? 0 }}</p>
                <p class="stat-label">Total ONUs</p>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon bg-gradient-to-br from-amber-500 to-amber-600 shadow-lg shadow-amber-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $assignedOnus ?? 0 }}</p>
                <p class="stat-label">Assigned ONUs</p>
            </div>
        </div>
        <div class="card stat-card">
            <div class="stat-icon bg-gradient-to-br from-slate-500 to-slate-600 shadow-lg shadow-slate-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M12 3v2.25m0 0V9m0-3.75A2.25 2.25 0 019.75 9H12m0 0a2.25 2.25 0 012.25 2.25H12m0 0v3.75"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $availableOnus ?? 0 }}</p>
                <p class="stat-label">Available ONUs</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">OLT Status Overview</h3>
        </div>
        <div class="card-body space-y-6">
            @forelse($olts ?? [] as $olt)
            <div>
                <div class="flex items-center justify-between mb-2">
                    <div>
                        <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $olt->name }}</h4>
                        <p class="text-xs text-slate-500">{{ $olt->ip_address }} - {{ $olt->vendor }} {{ $olt->model }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-500">{{ $olt->onus_count ?? 0 }} ONUs</span>
                        @if($olt->status === 'active')
                            <span class="badge-success">Active</span>
                        @elseif($olt->status === 'faulty')
                            <span class="badge-danger">Faulty</span>
                        @else
                            <span class="badge-slate">{{ ucfirst($olt->status) }}</span>
                        @endif
                    </div>
                </div>
                @php
                    $totalPorts = $olt->total_ports ?? 16;
                    $usedPorts = $olt->used_ports ?? 0;
                    $percentage = $totalPorts > 0 ? ($usedPorts / $totalPorts) * 100 : 0;
                    $barColor = $percentage > 80 ? 'bg-orange-500' : ($percentage > 50 ? 'bg-blue-500' : 'bg-emerald-500');
                @endphp
                <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-3 overflow-hidden">
                    <div class="h-3 rounded-full {{ $barColor }} transition-all duration-500" style="width: {{ $percentage }}%"></div>
                </div>
                <div class="flex justify-between mt-1">
                    <span class="text-xs text-slate-500">{{ $usedPorts }}/{{ $totalPorts }} ports used</span>
                    <span class="text-xs text-slate-500">{{ round($percentage) }}%</span>
                </div>
            </div>
            @empty
            <p class="text-center text-slate-500 py-8">No OLTs found in the network.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
