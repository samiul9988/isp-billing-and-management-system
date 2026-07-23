@extends('layouts.app')

@section('title', 'ONUs - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="onusIndex">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">ONU List</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage Optical Network Units</p>
        </div>
        <a href="{{ route('onus.create') }}" class="btn-primary">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Add ONU
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Filter ONUs</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, serial number..." class="input">
                </div>
                <div>
                    <label class="label">OLT</label>
                    <select name="olt_id" class="input">
                        <option value="">All OLTs</option>
                        @foreach($olts ?? [] as $olt)
                            <option value="{{ $olt->id }}" {{ request('olt_id') == $olt->id ? 'selected' : '' }}>{{ $olt->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="faulty" {{ request('status') === 'faulty' ? 'selected' : '' }}>Faulty</option>
                        <option value="unassigned" {{ request('status') === 'unassigned' ? 'selected' : '' }}>Unassigned</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary btn-sm flex-1">Filter</button>
                    <a href="{{ route('onus.index') }}" class="btn-secondary btn-sm flex-1">Reset</a>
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
                        <th>Name</th>
                        <th>Serial Number</th>
                        <th>OLT</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($onus ?? [] as $onu)
                    <tr>
                        <td class="text-xs text-slate-500">#{{ $onu->id }}</td>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $onu->name }}</td>
                        <td>{{ $onu->serial_number }}</td>
                        <td>{{ $onu->olt->name ?? 'N/A' }}</td>
                        <td>{{ $onu->customer->fullname ?? 'Unassigned' }}</td>
                        <td>
                            @if($onu->status === 'active')
                                <span class="badge-success">Active</span>
                            @elseif($onu->status === 'faulty')
                                <span class="badge-danger">Faulty</span>
                            @elseif($onu->status === 'inactive')
                                <span class="badge-warning">Inactive</span>
                            @else
                                <span class="badge-slate">{{ ucfirst($onu->status ?? 'Unknown') }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('onus.show', $onu) }}" class="btn-icon btn-sm bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400 dark:hover:bg-emerald-900/40" title="View">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </a>
                                <a href="{{ route('onus.edit', $onu) }}" class="btn-icon btn-sm bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/40" title="Edit">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                </a>
                                @if(empty($onu->customer_id))
                                <button @click="assignOnu('{{ $onu->id }}', '{{ addslashes($onu->serial_number) }}')" class="btn-icon btn-sm bg-amber-50 text-amber-600 hover:bg-amber-100 dark:bg-amber-900/20 dark:text-amber-400 dark:hover:bg-amber-900/40" title="Assign">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                </button>
                                @else
                                <button @click="unassignOnu('{{ $onu->id }}', '{{ addslashes($onu->serial_number) }}')" class="btn-icon btn-sm bg-orange-50 text-orange-600 hover:bg-orange-100 dark:bg-orange-900/20 dark:text-orange-400 dark:hover:bg-orange-900/40" title="Unassign">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                                @endif
                                <button @click="confirmDelete('{{ $onu->id }}', '{{ addslashes($onu->name) }}')" class="btn-icon btn-sm bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40" title="Delete">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                                <form id="delete-form-{{ $onu->id }}" action="{{ route('onus.destroy', $onu) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-slate-500">No ONUs found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($onus) && $onus->hasPages())
        <div class="card-footer">
            {{ $onus->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('onusIndex', () => ({
            confirmDelete(id, name) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: `You are about to delete ONU "${name}". This action cannot be undone.`,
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
            },
            assignOnu(id, serial) {
                Swal.fire({
                    title: 'Assign ONU',
                    text: `Assign ONU "${serial}" to a customer?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#f59e0b',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Assign',
                    input: 'select',
                    inputOptions: {}, // Will be populated dynamically
                    inputPlaceholder: 'Select customer',
                    didOpen: async () => {
                        const select = Swal.getInput();
                        select.innerHTML = '<option value="">Loading customers...</option>';
                        try {
                            const res = await fetch('/api/customers/list');
                            const customers = await res.json();
                            select.innerHTML = '<option value="">Select customer</option>';
                            customers.forEach(c => {
                                select.innerHTML += `<option value="${c.id}">${c.fullname} (${c.username})</option>`;
                            });
                        } catch (e) {
                            select.innerHTML = '<option value="">Failed to load customers</option>';
                        }
                    }
                }).then((result) => {
                    if (result.isConfirmed && result.value) {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/onus/${id}/assign`;
                        form.innerHTML = `<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="customer_id" value="${result.value}">`;
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            },
            unassignOnu(id, serial) {
                Swal.fire({
                    title: 'Unassign ONU?',
                    text: `Remove customer from ONU "${serial}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#f97316',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, unassign it!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/onus/${id}/unassign`;
                        form.innerHTML = `<input type="hidden" name="_token" value="{{ csrf_token() }}"><input type="hidden" name="_method" value="POST">`;
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }
        }));
    });
</script>
@endpush
