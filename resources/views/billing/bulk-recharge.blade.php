@extends('layouts.app')

@section('title', 'Bulk Recharge - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="bulkRecharge">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Bulk Recharge</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Recharge multiple customers at once</p>
    </div>

    <form action="{{ route('billing.bulk-recharge.process') }}" method="POST" x-data="{ selectAll: false, toggleAll() { this.selectAll = !this.selectAll; document.querySelectorAll('.recharge-checkbox').forEach(cb => cb.checked = this.selectAll) } }">
        @csrf

        <div class="card mb-6">
            <div class="card-body grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="label">POP</label>
                    <select name="pop_id" x-model="popFilter" class="input">
                        <option value="">All POPs</option>
                        @foreach($pops ?? [] as $pop)
                            <option value="{{ $pop->id }}">{{ $pop->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Recharge Amount <span class="text-danger-500">*</span></label>
                    <input type="number" name="amount" step="0.01" class="input" required>
                </div>
                <div>
                    <label class="label">Payment Method</label>
                    <select name="payment_method_id" class="input">
                        <option value="">Select Method</option>
                        @foreach($paymentMethods ?? [] as $method)
                            <option value="{{ $method->id }}">{{ $method->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Remarks</label>
                    <input type="text" name="remarks" class="input" placeholder="Optional remarks">
                </div>
            </div>
        </div>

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
                            <th>Phone</th>
                            <th>Package</th>
                            <th>Balance</th>
                            <th>POP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers ?? [] as $customer)
                        <tr>
                            <td>
                                <input type="checkbox" name="customer_ids[]" value="{{ $customer->id }}" class="recharge-checkbox rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                            </td>
                            <td class="font-medium text-slate-800 dark:text-slate-200">{{ $customer->fullname }}</td>
                            <td>{{ $customer->username }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td><span class="badge-primary">{{ $customer->package->name ?? 'N/A' }}</span></td>
                            <td class="font-semibold">{{ number_format($customer->liabilities ?? 0, 2) }}</td>
                            <td>{{ $customer->pop->name ?? 'N/A' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-500">No customers found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer flex items-center gap-3">
                <button type="submit" class="btn-primary">Process Bulk Recharge</button>
                <span class="text-sm text-slate-500" x-text="'Selected: ' + document.querySelectorAll('.recharge-checkbox:checked').length + ' customers'"></span>
            </div>
        </div>
    </form>
</div>
@endsection
