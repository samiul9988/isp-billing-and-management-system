@extends('layouts.app')

@section('title', 'Batch Details - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('hotspot.batches.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Batch: {{ $batch->name }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">View voucher batch details and list</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card">
            <div class="card-body">
                <p class="stat-label">Total Vouchers</p>
                <p class="stat-value">{{ $batch->total_vouchers ?? 0 }}</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <p class="stat-label">Profile</p>
                <p class="text-lg font-semibold text-slate-800 dark:text-white">{{ $batch->profile->name ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <p class="stat-label">Duration</p>
                <p class="text-lg font-semibold text-slate-800 dark:text-white">{{ $batch->duration_value ?? '' }} {{ $batch->duration_unit ?? '' }}</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <p class="stat-label">Price</p>
                <p class="stat-value">{{ number_format($batch->price ?? 0, 2) }}</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Vouchers in this Batch</h3>
        </div>
        <div class="card-body">
            <div class="mb-4">
                <input type="text" placeholder="Search voucher code..." class="input max-w-xs" x-data x-on:input="searchVouchers($el.value)">
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Status</th>
                            <th>Sold At</th>
                            <th>Used At</th>
                            <th>Used By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vouchers ?? [] as $voucher)
                        <tr>
                            <td class="font-mono font-medium text-slate-800 dark:text-slate-200">{{ $voucher->code }}</td>
                            <td>
                                @if(($voucher->status ?? 'available') === 'available')
                                    <span class="badge-success">Available</span>
                                @elseif(($voucher->status ?? '') === 'sold')
                                    <span class="badge-warning">Sold</span>
                                @elseif(($voucher->status ?? '') === 'used')
                                    <span class="badge-primary">Used</span>
                                @elseif(($voucher->status ?? '') === 'expired')
                                    <span class="badge-danger">Expired</span>
                                @else
                                    <span class="badge-slate">{{ ucfirst($voucher->status ?? 'N/A') }}</span>
                                @endif
                            </td>
                            <td class="text-xs">{{ $voucher->sold_at ? $voucher->sold_at->format('M d, Y H:i') : '-' }}</td>
                            <td class="text-xs">{{ $voucher->used_at ? $voucher->used_at->format('M d, Y H:i') : '-' }}</td>
                            <td class="text-sm">{{ $voucher->used_by ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-slate-500">No vouchers found in this batch.</td>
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
</div>
@endsection
