@extends('layouts.app')

@section('title', 'Supplier Details - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('inventory.suppliers.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div class="flex-1">
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $supplier->name }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Supplier Details</p>
        </div>
        <a href="{{ route('inventory.suppliers.edit', $supplier) }}" class="btn-primary btn-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
            Edit
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-1 space-y-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Supplier Info</h3>
                </div>
                <div class="card-body space-y-3">
                    <div>
                        <p class="text-xs text-slate-500">Name</p>
                        <p class="font-medium text-slate-800 dark:text-slate-200">{{ $supplier->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Company</p>
                        <p class="font-medium text-slate-800 dark:text-slate-200">{{ $supplier->company ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Phone</p>
                        <p class="font-medium text-slate-800 dark:text-slate-200">{{ $supplier->phone }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Email</p>
                        <p class="font-medium text-slate-800 dark:text-slate-200">{{ $supplier->email ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Status</p>
                        @if($supplier->status === 'active')
                            <span class="badge-success">Active</span>
                        @else
                            <span class="badge-slate">Inactive</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Address</p>
                        <p class="font-medium text-slate-800 dark:text-slate-200">{{ $supplier->address ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Summary</h3>
                </div>
                <div class="card-body space-y-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-gradient-to-br from-blue-500 to-blue-600 shadow-lg shadow-blue-500/25">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="stat-value">{{ number_format($supplier->total_amount ?? 0, 2) }}</p>
                            <p class="stat-label">Total Purchases</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon bg-gradient-to-br from-red-500 to-rose-600 shadow-lg shadow-red-500/25">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="stat-value">{{ number_format($supplier->total_due ?? 0, 2) }}</p>
                            <p class="stat-label">Total Due</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Purchase History</h3>
                </div>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Invoice No</th>
                                <th>Amount</th>
                                <th>Paid</th>
                                <th>Due</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($supplier->invoices ?? [] as $invoice)
                            <tr>
                                <td class="font-medium text-slate-800 dark:text-slate-200">{{ $invoice->invoice_no }}</td>
                                <td>{{ number_format($invoice->total_amount, 2) }}</td>
                                <td>{{ number_format($invoice->paid_amount, 2) }}</td>
                                <td>
                                    <span class="{{ $invoice->due_amount > 0 ? 'text-danger-600 font-semibold' : 'text-success-600' }}">
                                        {{ number_format($invoice->due_amount, 2) }}
                                    </span>
                                </td>
                                <td class="text-sm text-slate-500">{{ $invoice->created_at->format('M d, Y') }}</td>
                                <td>
                                    @if($invoice->status === 'paid')
                                        <span class="badge-success">Paid</span>
                                    @elseif($invoice->status === 'partial')
                                        <span class="badge-warning">Partial</span>
                                    @else
                                        <span class="badge-danger">Unpaid</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('inventory.supplier-invoices.show', $invoice) }}" class="btn-icon btn-sm bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400 dark:hover:bg-emerald-900/40" title="View">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-8 text-slate-500">No purchase invoices found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Notes</h3>
                </div>
                <div class="card-body">
                    <p class="text-sm text-slate-600 dark:text-slate-400">{{ $supplier->notes ?? 'No notes available.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
