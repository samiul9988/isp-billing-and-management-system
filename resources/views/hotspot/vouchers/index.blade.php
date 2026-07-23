@extends('layouts.app')

@section('title', 'All Vouchers - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">All Vouchers</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">View and manage all hotspot vouchers</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('hotspot.batches.create') }}" class="btn-primary btn-sm">Generate Batch</a>
            <a href="{{ route('hotspot.vouchers.sold') }}" class="btn-outline btn-sm">Sold Vouchers</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Filter Vouchers</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="label">Batch</label>
                    <select name="batch_id" class="input">
                        <option value="">All Batches</option>
                        @foreach($batches ?? [] as $batch)
                            <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>{{ $batch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input">
                        <option value="">All Status</option>
                        <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                        <option value="sold" {{ request('status') === 'sold' ? 'selected' : '' }}>Sold</option>
                        <option value="used" {{ request('status') === 'used' ? 'selected' : '' }}>Used</option>
                        <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <div>
                    <label class="label">Search Code</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Voucher code..." class="input">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary btn-sm flex-1">Filter</button>
                    <a href="{{ route('hotspot.vouchers') }}" class="btn-secondary btn-sm flex-1">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Batch</th>
                        <th>Code</th>
                        <th>Status</th>
                        <th>Sold At</th>
                        <th>Used By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vouchers ?? [] as $voucher)
                    <tr>
                        <td><span class="badge-primary">{{ $voucher->batch->name ?? 'N/A' }}</span></td>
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
                        <td class="text-sm">{{ $voucher->used_by ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-slate-500">No vouchers found.</td>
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
