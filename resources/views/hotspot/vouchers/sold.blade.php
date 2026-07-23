@extends('layouts.app')

@section('title', 'Sold Vouchers - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Sold / Activated Vouchers</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">View sold and activated voucher records</p>
        </div>
        <a href="{{ route('hotspot.vouchers') }}" class="btn-outline btn-sm">All Vouchers</a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-blue-500 to-blue-600 shadow-lg shadow-blue-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $totalSold ?? 0 }}</p>
                <p class="stat-label">Total Sold</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-lg shadow-emerald-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $totalUsed ?? 0 }}</p>
                <p class="stat-label">Total Used</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-violet-500 to-purple-600 shadow-lg shadow-violet-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ number_format($totalRevenue ?? 0, 2) }}</p>
                <p class="stat-label">Revenue</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Batch</th>
                        <th>Sold At</th>
                        <th>Used At</th>
                        <th>Used By</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vouchers ?? [] as $voucher)
                    <tr>
                        <td class="font-mono font-medium text-slate-800 dark:text-slate-200">{{ $voucher->code }}</td>
                        <td><span class="badge-primary">{{ $voucher->batch->name ?? 'N/A' }}</span></td>
                        <td class="text-xs">{{ $voucher->sold_at ? $voucher->sold_at->format('M d, Y H:i') : '-' }}</td>
                        <td class="text-xs">{{ $voucher->used_at ? $voucher->used_at->format('M d, Y H:i') : '-' }}</td>
                        <td class="text-sm">{{ $voucher->used_by ?? '-' }}</td>
                        <td>
                            @if(($voucher->status ?? '') === 'used')
                                <span class="badge-primary">Used</span>
                            @elseif(($voucher->status ?? '') === 'sold')
                                <span class="badge-warning">Sold</span>
                            @else
                                <span class="badge-slate">{{ ucfirst($voucher->status ?? 'N/A') }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-12 text-slate-500">No sold vouchers found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($vouchers) && $vouchers->hasPages())
        <div class="card-footer">
            {{ $vouchers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
