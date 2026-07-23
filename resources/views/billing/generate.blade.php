@extends('layouts.app')

@section('title', 'Generate Bills - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="billingGenerate">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Generate Bills</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Generate monthly bills for customers</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Filter Customers</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="label">Month</label>
                    <input type="month" name="month" value="{{ request('month', now()->format('Y-m')) }}" class="input">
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
                    <label class="label">Status</label>
                    <select name="status" class="input">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="online" {{ request('status') === 'online' ? 'selected' : '' }}>Online</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary btn-sm flex-1">Load Customers</button>
                </div>
            </form>
        </div>
    </div>

    @if(isset($customers) && $customers->count() > 0)
    <form action="{{ route('billing.generate') }}" method="POST" x-data="{ selectAll: false, toggleAll() { this.selectAll = !this.selectAll; document.querySelectorAll('.customer-checkbox').forEach(cb => cb.checked = this.selectAll) } }">
        @csrf
        <input type="hidden" name="month" value="{{ request('month', now()->format('Y-m')) }}">

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Select Customers</h3>
                <label class="flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" @change="toggleAll()" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                    <span class="text-slate-600 dark:text-slate-300">Select All</span>
                </label>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-10"></th>
                            <th>Customer</th>
                            <th>Username</th>
                            <th>Package</th>
                            <th>Amount</th>
                            <th>POP</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                        <tr>
                            <td>
                                <input type="checkbox" name="customer_ids[]" value="{{ $customer->id }}" class="customer-checkbox rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                            </td>
                            <td class="font-medium text-slate-800 dark:text-slate-200">{{ $customer->fullname }}</td>
                            <td>{{ $customer->username }}</td>
                            <td>{{ $customer->package->name ?? 'N/A' }}</td>
                            <td class="font-semibold">{{ number_format($customer->amount, 2) }}</td>
                            <td>{{ $customer->pop->name ?? 'N/A' }}</td>
                            <td>
                                @if($customer->status === 'active' || $customer->status === 'online')
                                    <span class="badge-success">Active</span>
                                @else
                                    <span class="badge-slate">{{ ucfirst($customer->status) }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn-primary">Generate Bills</button>
            </div>
        </div>
    </form>
    @elseif(request()->has('month'))
    <div class="card">
        <div class="card-body text-center py-12 text-slate-500">
            <p>No customers found matching the criteria.</p>
        </div>
    </div>
    @endif

    @if(isset($existingBills) && $existingBills->count() > 0)
    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Existing Bills for {{ \Carbon\Carbon::createFromFormat('Y-m', request('month', now()->format('Y-m')))->format('F Y') }}</h3>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($existingBills as $bill)
                    <tr>
                        <td class="text-xs font-mono">{{ $bill->invoice_no }}</td>
                        <td>{{ $bill->customer->fullname ?? 'N/A' }}</td>
                        <td class="font-semibold">{{ number_format($bill->total_amount, 2) }}</td>
                        <td>
                            @if($bill->payment_status === 'paid')
                                <span class="badge-success">Paid</span>
                            @else
                                <span class="badge-danger">Unpaid</span>
                            @endif
                        </td>
                        <td>{{ $bill->billing_date->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
