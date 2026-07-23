@extends('layouts.app')

@section('title', 'Payment History - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Payment History</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Complete payment records with advanced filtering</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Advanced Filters</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Invoice, customer name, phone..." class="input">
                </div>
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
                    <label class="label">Payment Method</label>
                    <select name="payment_method_id" class="input">
                        <option value="">All Methods</option>
                        @foreach($paymentMethods ?? [] as $method)
                            <option value="{{ $method->id }}" {{ request('payment_method_id') == $method->id ? 'selected' : '' }}>{{ $method->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input">
                        <option value="">All Status</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
                <div>
                    <label class="label">Type</label>
                    <select name="type" class="input">
                        <option value="">All Types</option>
                        <option value="bill" {{ request('type') === 'bill' ? 'selected' : '' }}>Bill Payment</option>
                        <option value="recharge" {{ request('type') === 'recharge' ? 'selected' : '' }}>Recharge</option>
                    </select>
                </div>
                <div class="flex items-end gap-2 lg:col-span-3">
                    <button type="submit" class="btn-primary btn-sm flex-1">Search</button>
                    <a href="{{ route('billing.history') }}" class="btn-secondary btn-sm flex-1">Reset</a>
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
                        <th>Discount</th>
                        <th>Method</th>
                        <th>POP</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Collected By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments ?? [] as $payment)
                    <tr>
                        <td class="text-xs font-mono">{{ $payment->invoice_no }}</td>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $payment->customer->fullname ?? 'N/A' }}</td>
                        <td>{{ $payment->customer->phone ?? 'N/A' }}</td>
                        <td class="font-semibold text-success-600">{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ number_format($payment->discount, 2) }}</td>
                        <td><span class="badge-slate">{{ $payment->paymentMethod->name ?? 'N/A' }}</span></td>
                        <td>{{ $payment->pop->name ?? 'N/A' }}</td>
                        <td><span class="badge-primary">{{ ucfirst($payment->type ?? 'bill') }}</span></td>
                        <td>{{ $payment->collection_date->format('M d, Y') }}</td>
                        <td>{{ $payment->collectedBy->name ?? 'N/A' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-12 text-slate-500">No payment history found.</td>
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
