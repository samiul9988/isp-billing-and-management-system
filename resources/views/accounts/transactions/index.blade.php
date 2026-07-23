@extends('layouts.app')

@section('title', 'Account Transactions - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="transactionsIndex">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Account Transactions</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">View and manage journal entries</p>
        </div>
        <a href="{{ route('accounts.transactions.create') }}" class="btn-primary">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New Transaction
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-lg shadow-emerald-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $totalTransactions ?? 0 }}</p>
                <p class="stat-label">Total</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-blue-500 to-blue-600 shadow-lg shadow-blue-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h14.25M3 9h9.75M3 13.5h5.25m5.25-.75L17.25 9m0 0L21 12.75M17.25 9v12"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ number_format($totalDebit ?? 0, 0) }}</p>
                <p class="stat-label">Total Debit</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-violet-500 to-purple-600 shadow-lg shadow-violet-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9.75h4.875a2.625 2.625 0 010 5.25H12M8.25 9.75L10.5 7.5M8.25 9.75L10.5 12m9-7.243V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ number_format($totalCredit ?? 0, 0) }}</p>
                <p class="stat-label">Total Credit</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-amber-500 to-amber-600 shadow-lg shadow-amber-500/25">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ number_format(($totalDebit ?? 0) - ($totalCredit ?? 0), 0) }}</p>
                <p class="stat-label">Difference</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Filter Transactions</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label class="label">Account</label>
                    <select name="account_id" class="input">
                        <option value="">All Accounts</option>
                        @foreach($accounts ?? [] as $acc)
                            <option value="{{ $acc->id }}" {{ request('account_id') == $acc->id ? 'selected' : '' }}>{{ $acc->code }} - {{ $acc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Type</label>
                    <select name="type" class="input">
                        <option value="">All Types</option>
                        <option value="debit" {{ request('type') === 'debit' ? 'selected' : '' }}>Debit</option>
                        <option value="credit" {{ request('type') === 'credit' ? 'selected' : '' }}>Credit</option>
                    </select>
                </div>
                <div>
                    <label class="label">From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="input">
                </div>
                <div>
                    <label class="label">To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="input">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary btn-sm flex-1">Filter</button>
                    <a href="{{ route('accounts.transactions.index') }}" class="btn-secondary btn-sm flex-1">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Account</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Description</th>
                        <th>Reference</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions ?? [] as $transaction)
                    <tr>
                        <td class="text-xs">{{ ($transaction->transaction_date ?? $transaction->created_at)?->format('M d, Y') }}</td>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $transaction->account->name ?? 'N/A' }}</td>
                        <td>
                            @if(($transaction->type) === 'debit')
                                <span class="badge-primary">Debit</span>
                            @else
                                <span class="badge-danger">Credit</span>
                            @endif
                        </td>
                        <td class="font-mono text-sm font-semibold {{ ($transaction->type) === 'debit' ? 'text-primary-600' : 'text-danger-600' }}">{{ number_format($transaction->amount ?? 0, 2) }}</td>
                        <td class="text-sm">{{ Str::limit($transaction->description ?? '', 40) }}</td>
                        <td class="text-xs text-slate-500">{{ $transaction->reference_no ?? '-' }}</td>
                        <td>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('accounts.transactions.edit', $transaction) }}" class="btn-icon btn-sm bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/40" title="Edit">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                </a>
                                <button @click="confirmDelete('{{ $transaction->id }}', '#{{ $transaction->id }}')" class="btn-icon btn-sm bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40" title="Delete">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                                <form id="delete-form-{{ $transaction->id }}" action="{{ route('accounts.transactions.destroy', $transaction) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-slate-500">No transactions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($transactions) && $transactions->hasPages())
        <div class="card-footer">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('transactionsIndex', () => ({
            confirmDelete(id, label) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: `You are about to delete transaction ${label}. This action cannot be undone.`,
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
