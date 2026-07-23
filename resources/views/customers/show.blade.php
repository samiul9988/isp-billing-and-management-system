@extends('layouts.app')

@section('title', 'Customer Detail - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('customers.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $customer->fullname }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Customer #{{ $customer->id }} &mdash; {{ $customer->username }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('customers.edit', $customer) }}" class="btn-primary btn-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                Edit
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Personal Information</h3>
                </div>
                <div class="card-body grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Username</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $customer->username }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Full Name</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $customer->fullname }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Phone</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $customer->phone }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Email</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $customer->email ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">NID</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $customer->nid ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Address</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $customer->address ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Status</p>
                        @if($customer->status === 'active' || $customer->status === 'online')
                            <span class="badge-success">Active</span>
                        @elseif($customer->status === 'offline')
                            <span class="badge-warning">Offline</span>
                        @elseif($customer->status === 'expired')
                            <span class="badge-danger">Expired</span>
                        @elseif($customer->status === 'disabled')
                            <span class="badge-slate">Disabled</span>
                        @else
                            <span class="badge-slate">{{ ucfirst($customer->status) }}</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Connected Date</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $customer->connected_at?->format('M d, Y') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Expiry Date</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $customer->expires_at?->format('M d, Y') ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Package Information</h3>
                </div>
                <div class="card-body grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Package</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $customer->package->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Connection Type</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $customer->connection_type ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Billing Type</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $customer->billing_type ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Billing Cycle</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $customer->billing_cycle ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Monthly Amount</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ number_format($customer->amount, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Connection Charge</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ number_format($customer->con_charge, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Liabilities/Balance</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ number_format($customer->liabilities, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">POP / Area</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $customer->pop->name ?? 'N/A' }} / {{ $customer->area->name ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Assigned Devices</h3>
                </div>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Device Type</th>
                                <th>Device Name</th>
                                <th>Serial No</th>
                                <th>Assign Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customer->devices ?? [] as $device)
                            <tr>
                                <td class="font-medium">{{ $device->device_type }}</td>
                                <td>{{ $device->device_name ?? 'N/A' }}</td>
                                <td>{{ $device->serial_no ?? 'N/A' }}</td>
                                <td>{{ $device->assign_date?->format('M d, Y') ?? 'N/A' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-6 text-slate-500">No devices assigned.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Uploaded Documents</h3>
                </div>
                <div class="card-body">
                    @forelse($customer->documents ?? [] as $doc)
                    <div class="flex items-center justify-between py-2 border-b border-slate-100 dark:border-slate-700 last:border-0">
                        <div>
                            <p class="text-sm font-medium">{{ $doc->name }}</p>
                            <p class="text-xs text-slate-500">{{ $doc->file_type }} &mdash; {{ number_format($doc->file_size / 1024, 1) }} KB</p>
                        </div>
                        <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="btn-outline btn-sm">Download</a>
                    </div>
                    @empty
                    <p class="text-sm text-slate-500 text-center py-4">No documents uploaded.</p>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Recent Bills</h3>
                </div>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Month</th>
                                <th>Amount</th>
                                <th>Paid</th>
                                <th>Due</th>
                                <th>Status</th>
                                <th>Due Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customer->bills()->latest()->take(10)->get() ?? [] as $bill)
                            <tr>
                                <td class="text-xs font-mono">{{ $bill->invoice_no }}</td>
                                <td>{{ $bill->month }}</td>
                                <td>{{ number_format($bill->total_amount, 2) }}</td>
                                <td>{{ number_format($bill->paid_amount, 2) }}</td>
                                <td>{{ number_format($bill->due_amount, 2) }}</td>
                                <td>
                                    @if($bill->payment_status === 'paid')
                                        <span class="badge-success">Paid</span>
                                    @elseif($bill->payment_status === 'partial')
                                        <span class="badge-warning">Partial</span>
                                    @else
                                        <span class="badge-danger">Unpaid</span>
                                    @endif
                                </td>
                                <td>{{ $bill->due_date->format('M d, Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-6 text-slate-500">No bills found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Recent Payments</h3>
                </div>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customer->payments()->latest()->take(10)->get() ?? [] as $payment)
                            <tr>
                                <td class="text-xs font-mono">{{ $payment->invoice_no }}</td>
                                <td class="font-semibold text-success-600">{{ number_format($payment->amount, 2) }}</td>
                                <td><span class="badge-slate">{{ $payment->paymentMethod->name ?? 'N/A' }}</span></td>
                                <td>{{ $payment->collection_date->format('M d, Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-6 text-slate-500">No payments found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Recent Tickets</h3>
                </div>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Ticket No</th>
                                <th>Issue</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customer->tickets()->latest()->take(10)->get() ?? [] as $ticket)
                            <tr>
                                <td class="text-xs font-mono">{{ $ticket->ticket_no }}</td>
                                <td>{{ Str::limit($ticket->issues, 40) }}</td>
                                <td>
                                    @if($ticket->priority === 'high')
                                        <span class="badge-danger">High</span>
                                    @elseif($ticket->priority === 'medium')
                                        <span class="badge-warning">Medium</span>
                                    @else
                                        <span class="badge-slate">Low</span>
                                    @endif
                                </td>
                                <td>
                                    @if($ticket->status === 'pending')
                                        <span class="badge-warning">Pending</span>
                                    @elseif($ticket->status === 'in_progress')
                                        <span class="badge-primary">In Progress</span>
                                    @elseif($ticket->status === 'completed')
                                        <span class="badge-success">Completed</span>
                                    @else
                                        <span class="badge-slate">{{ ucfirst($ticket->status) }}</span>
                                    @endif
                                </td>
                                <td>{{ $ticket->created_at->format('M d, Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-6 text-slate-500">No tickets found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Quick Summary</h3>
                </div>
                <div class="card-body space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Total Bills</span>
                        <span class="text-lg font-bold text-slate-800 dark:text-slate-200">{{ $customer->bills()->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Total Paid</span>
                        <span class="text-lg font-bold text-success-600">{{ number_format($customer->payments()->sum('amount'), 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Due Amount</span>
                        <span class="text-lg font-bold text-danger-600">{{ number_format($customer->bills()->where('payment_status', '!=', 'paid')->sum('due_amount'), 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Tickets</span>
                        <span class="text-lg font-bold text-slate-800 dark:text-slate-200">{{ $customer->tickets()->count() }}</span>
                    </div>
                </div>
            </div>

            @if($customer->remarks)
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Remarks</h3>
                </div>
                <div class="card-body">
                    <p class="text-sm text-slate-600 dark:text-slate-400">{{ $customer->remarks }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
