@extends('layouts.app')

@section('title', 'Chart of Accounts - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="chartOfAccounts">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Chart of Accounts</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage general ledger accounts</p>
        </div>
        <a href="{{ route('accounts.chart.create') }}" class="btn-primary">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Add Account
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        @php
            $types = ['asset' => 'Asset', 'liability' => 'Liability', 'equity' => 'Equity', 'income' => 'Income', 'expense' => 'Expense'];
            $icons = ['asset' => 'bg-gradient-to-br from-blue-500 to-blue-600', 'liability' => 'bg-gradient-to-br from-red-500 to-rose-600', 'equity' => 'bg-gradient-to-br from-violet-500 to-purple-600', 'income' => 'bg-gradient-to-br from-emerald-500 to-emerald-600', 'expense' => 'bg-gradient-to-br from-amber-500 to-amber-600'];
        @endphp
        @foreach($types as $key => $label)
        <div class="stat-card cursor-pointer" @click="filterType = '{{ $key }}'">
            <div class="stat-icon {{ $icons[$key] }} shadow-lg">
                <span class="text-white font-bold text-xs">{{ substr($label, 0, 1) }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $typeCounts[$key] ?? 0 }}</p>
                <p class="stat-label">{{ $label }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Filter Accounts</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Code or name..." class="input">
                </div>
                <div>
                    <label class="label">Type</label>
                    <select name="type" class="input" x-model="filterType">
                        <option value="">All Types</option>
                        <option value="asset">Asset</option>
                        <option value="liability">Liability</option>
                        <option value="equity">Equity</option>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary btn-sm flex-1">Filter</button>
                    <a href="{{ route('accounts.chart.index') }}" class="btn-secondary btn-sm flex-1">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Opening Balance</th>
                        <th>Current Balance</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts ?? [] as $account)
                    <tr>
                        <td class="font-mono text-xs text-slate-500">{{ $account->code }}</td>
                        <td class="font-medium text-slate-800 dark:text-slate-200">
                            <span style="padding-left: {{ ($account->level ?? 0) * 20 }}px">
                                {{ $account->name }}
                            </span>
                        </td>
                        <td>
                            @if($account->type === 'asset')
                                <span class="badge-primary">Asset</span>
                            @elseif($account->type === 'liability')
                                <span class="badge-danger">Liability</span>
                            @elseif($account->type === 'equity')
                                <span class="badge-warning">Equity</span>
                            @elseif($account->type === 'income')
                                <span class="badge-success">Income</span>
                            @elseif($account->type === 'expense')
                                <span class="badge-slate">Expense</span>
                            @endif
                        </td>
                        <td class="text-right font-mono text-sm">{{ number_format($account->opening_balance ?? 0, 2) }}</td>
                        <td class="text-right font-mono text-sm font-semibold {{ ($account->current_balance ?? 0) >= 0 ? 'text-success-600' : 'text-danger-600' }}">{{ number_format($account->current_balance ?? 0, 2) }}</td>
                        <td>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('accounts.chart.edit', $account) }}" class="btn-icon btn-sm bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/40" title="Edit">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                </a>
                                <button @click="confirmDelete('{{ $account->id }}', '{{ addslashes($account->name) }}')" class="btn-icon btn-sm bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40" title="Delete">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                                <form id="delete-form-{{ $account->id }}" action="{{ route('accounts.chart.destroy', $account) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-12 text-slate-500">No accounts found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($accounts) && $accounts->hasPages())
        <div class="card-footer">
            {{ $accounts->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('chartOfAccounts', () => ({
            filterType: '{{ request('type') }}',
            confirmDelete(id, name) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: `You are about to delete account "${name}". This action cannot be undone.`,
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
