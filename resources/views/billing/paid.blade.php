@extends('layouts.app')

@section('title', 'Paid Bills - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Paid Bills</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Payment history - successfully collected payments</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Filter</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label class="label">From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="input">
                </div>
                <div>
                    <label class="label">To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="input">
                </div>
                <div>
                    <label class="label">POP</label>
                    <select name="pop_id" class="input">
                        <option value="">All POPs</option>
                        @foreach($pops ?? [] as $pop)
                            <option value="{{ $pop->id }}" {{ request('pop_id') == $pop->id ? 'selected' : '' }}>{{ $pop->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Area</label>
                    <select name="area_id" class="input">
                        <option value="">All Areas</option>
                        @foreach($areas ?? [] as $area)
                            <option value="{{ $area->id }}" {{ request('area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn-primary btn-sm w-full">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>POP</th>
                        <th>Payment Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments ?? [] as $payment)
                    <tr>
                        <td class="text-xs font-mono">{{ $payment->invoice_no }}</td>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $payment->customer->fullname ?? 'N/A' }}</td>
                        <td>{{ $payment->customer->phone ?? 'N/A' }}</td>
                        <td class="font-semibold text-success-600">{{ number_format($payment->amount, 2) }}</td>
                        <td><span class="badge-slate">{{ $payment->paymentMethod->name ?? 'N/A' }}</span></td>
                        <td>{{ $payment->pop->name ?? 'N/A' }}</td>
                        <td>{{ $payment->collection_date->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-slate-500">No paid bills found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($payments) && $payments->hasPages())
        <div class="card-footer">
            {{ $payments->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
