@extends('layouts.app')

@section('title', 'Supplier Invoice Details - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('inventory.supplier-invoices.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div class="flex-1">
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Invoice: {{ $invoice->invoice_no }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Supplier Invoice Details</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="btn-outline btn-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
                Print
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-1">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Invoice Info</h3>
                </div>
                <div class="card-body space-y-3">
                    <div>
                        <p class="text-xs text-slate-500">Invoice No</p>
                        <p class="font-medium text-slate-800 dark:text-slate-200">{{ $invoice->invoice_no }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Supplier</p>
                        <p class="font-medium text-slate-800 dark:text-slate-200">{{ $invoice->supplier->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Invoice Date</p>
                        <p class="font-medium text-slate-800 dark:text-slate-200">{{ $invoice->invoice_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Due Date</p>
                        <p class="font-medium text-slate-800 dark:text-slate-200">{{ $invoice->due_date ? $invoice->due_date->format('M d, Y') : 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Status</p>
                        @if($invoice->status === 'paid')
                            <span class="badge-success">Paid</span>
                        @elseif($invoice->status === 'partial')
                            <span class="badge-warning">Partial</span>
                        @else
                            <span class="badge-danger">Unpaid</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Payment Summary</h3>
                </div>
                <div class="card-body space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-slate-500">Subtotal</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">{{ number_format($invoice->subtotal ?? $invoice->total_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-slate-500">Tax</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">{{ number_format($invoice->tax_amount ?? 0, 2) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-slate-200 dark:border-slate-700 pt-2">
                        <span class="font-semibold">Total Amount</span>
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ number_format($invoice->total_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-slate-500">Paid Amount</span>
                        <span class="font-medium text-emerald-600">{{ number_format($invoice->paid_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-slate-200 dark:border-slate-700 pt-2">
                        <span class="font-semibold text-danger-600">Due Amount</span>
                        <span class="font-bold text-danger-600">{{ number_format($invoice->due_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Line Items</h3>
                </div>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Description</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($invoice->items ?? [] as $item)
                            <tr>
                                <td class="font-medium text-slate-800 dark:text-slate-200">{{ $item->product->name ?? $item->product_name }}</td>
                                <td class="text-sm text-slate-500">{{ $item->description }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->unit_price, 2) }}</td>
                                <td class="font-medium text-slate-800 dark:text-slate-200">{{ number_format($item->total, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-slate-500">No items found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($invoice->notes)
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Notes</h3>
                </div>
                <div class="card-body">
                    <p class="text-sm text-slate-600 dark:text-slate-400">{{ $invoice->notes }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
