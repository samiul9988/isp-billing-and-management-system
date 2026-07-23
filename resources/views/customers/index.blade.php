@extends('layouts.app')

@section('title', 'Customers - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="customersIndex">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Customers</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage all internet customers</p>
        </div>
        <a href="{{ route('customers.create') }}" class="btn-primary">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Add Customer
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-blue-500 to-blue-600 shadow-lg shadow-blue-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $totalCustomers ?? 0 }}</p>
                <p class="stat-label">Total</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-lg shadow-emerald-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $onlineCustomers ?? 0 }}</p>
                <p class="stat-label">Online</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-amber-500 to-amber-600 shadow-lg shadow-amber-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $offlineCustomers ?? 0 }}</p>
                <p class="stat-label">Offline</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-red-500 to-rose-600 shadow-lg shadow-red-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $expiredCustomers ?? 0 }}</p>
                <p class="stat-label">Expired</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-slate-500 to-slate-600 shadow-lg shadow-slate-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $disabledCustomers ?? 0 }}</p>
                <p class="stat-label">Disabled</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-orange-500 to-orange-600 shadow-lg shadow-orange-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $discontinueCustomers ?? 0 }}</p>
                <p class="stat-label">Discontinue</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Filter Customers</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label class="label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, username, phone..." class="input">
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="online" {{ request('status') === 'online' ? 'selected' : '' }}>Online</option>
                        <option value="offline" {{ request('status') === 'offline' ? 'selected' : '' }}>Offline</option>
                        <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                        <option value="disabled" {{ request('status') === 'disabled' ? 'selected' : '' }}>Disabled</option>
                        <option value="discontinue" {{ request('status') === 'discontinue' ? 'selected' : '' }}>Discontinue</option>
                    </select>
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
                    <label class="label">Package</label>
                    <select name="package_id" class="input">
                        <option value="">All Packages</option>
                        @foreach($packages ?? [] as $package)
                            <option value="{{ $package->id }}" {{ request('package_id') == $package->id ? 'selected' : '' }}>{{ $package->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary btn-sm flex-1">Filter</button>
                    <a href="{{ route('customers.index') }}" class="btn-secondary btn-sm flex-1">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Package</th>
                        <th>POP</th>
                        <th>Area</th>
                        <th>Status</th>
                        <th>Balance</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers ?? [] as $customer)
                    <tr>
                        <td class="text-xs text-slate-500">#{{ $customer->id }}</td>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $customer->username }}</td>
                        <td>{{ $customer->fullname }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>
                            @if($customer->package)
                                <span class="badge-primary">{{ $customer->package->name }}</span>
                            @else
                                <span class="badge-slate">N/A</span>
                            @endif
                        </td>
                        <td>{{ $customer->pop->name ?? 'N/A' }}</td>
                        <td>{{ $customer->area->name ?? 'N/A' }}</td>
                        <td>
                            @if($customer->status === 'active' || $customer->status === 'online')
                                <span class="badge-success">Active</span>
                            @elseif($customer->status === 'offline')
                                <span class="badge-warning">Offline</span>
                            @elseif($customer->status === 'expired')
                                <span class="badge-danger">Expired</span>
                            @elseif($customer->status === 'disabled')
                                <span class="badge-slate">Disabled</span>
                            @elseif($customer->status === 'discontinue')
                                <span class="badge-slate">Discontinue</span>
                            @else
                                <span class="badge-slate">{{ ucfirst($customer->status) }}</span>
                            @endif
                        </td>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ number_format($customer->liabilities ?? 0, 2) }}</td>
                        <td>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('customers.show', $customer) }}" class="btn-icon btn-sm bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400 dark:hover:bg-emerald-900/40" title="View">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </a>
                                <a href="{{ route('customers.edit', $customer) }}" class="btn-icon btn-sm bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/40" title="Edit">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                </a>
                                <button @click="confirmDelete('{{ $customer->id }}', '{{ addslashes($customer->fullname) }}')" class="btn-icon btn-sm bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40" title="Delete">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                                <form id="delete-form-{{ $customer->id }}" action="{{ route('customers.destroy', $customer) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-12 text-slate-500">No customers found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($customers) && $customers->hasPages())
        <div class="card-footer">
            {{ $customers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('customersIndex', () => ({
            confirmDelete(id, name) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: `You are about to delete customer "${name}". This action cannot be undone.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, delete it!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(`delete-form-${id}`).submit();
                    }
                });
            }
        }));
    });
</script>
@endpush
