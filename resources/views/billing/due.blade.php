@extends('layouts.app')

@section('title', 'Due Bills - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="billingDue">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Overdue / Unpaid Bills</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">View and collect overdue payments</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Filter</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="label">Month</label>
                    <input type="month" name="month" value="{{ request('month') }}" class="input">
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
                    <label class="label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Customer name, phone..." class="input">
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
                        <th>Package</th>
                        <th>Amount</th>
                        <th>Paid</th>
                        <th>Due</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bills ?? [] as $bill)
                    <tr>
                        <td class="text-xs font-mono">{{ $bill->invoice_no }}</td>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $bill->customer->fullname ?? 'N/A' }}</td>
                        <td>{{ $bill->customer->phone ?? 'N/A' }}</td>
                        <td><span class="badge-primary">{{ $bill->customer->package->name ?? 'N/A' }}</span></td>
                        <td class="font-semibold">{{ number_format($bill->total_amount, 2) }}</td>
                        <td class="text-success-600 font-semibold">{{ number_format($bill->paid_amount, 2) }}</td>
                        <td class="text-danger-600 font-semibold">{{ number_format($bill->due_amount, 2) }}</td>
                        <td>
                            <span class="{{ $bill->due_date->isPast() ? 'text-danger-500' : 'text-warning-500' }}">
                                {{ $bill->due_date->format('M d, Y') }}
                            </span>
                        </td>
                        <td>
                            @if($bill->payment_status === 'paid')
                                <span class="badge-success">Paid</span>
                            @elseif($bill->payment_status === 'partial')
                                <span class="badge-warning">Partial</span>
                            @else
                                <span class="badge-danger">Unpaid</span>
                            @endif
                        </td>
                        <td>
                            @if($bill->payment_status !== 'paid')
                            <a href="{{ route('billing.payment.store', $bill) }}" class="btn-success btn-sm">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Collect
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-12 text-slate-500">No due bills found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($bills) && $bills->hasPages())
        <div class="card-footer">
            {{ $bills->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
