@extends('layouts.app')

@section('title', 'Branch Transactions - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('network.pop-branches.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Branch Transactions</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $pop->name }} - Balance: <span class="font-semibold {{ ($pop->balance ?? 0) >= 0 ? 'text-emerald-600' : 'text-red-600' }}">{{ number_format($pop->balance ?? 0, 2) }}</span></p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Add Transaction</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('network.pop-branches.transactions.store', $pop) }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="label">Amount <span class="text-danger-500">*</span></label>
                        <input type="number" name="amount" value="{{ old('amount') }}" step="0.01" class="input @error('amount') input-error @enderror" placeholder="0.00" required>
                        @error('amount')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label">Type <span class="text-danger-500">*</span></label>
                        <select name="type" class="input @error('type') input-error @enderror" required>
                            <option value="">Select Type</option>
                            <option value="credit" {{ old('type') === 'credit' ? 'selected' : '' }}>Credit (Deposit)</option>
                            <option value="debit" {{ old('type') === 'debit' ? 'selected' : '' }}>Debit (Withdrawal)</option>
                        </select>
                        @error('type')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label">Description</label>
                        <input type="text" name="description" value="{{ old('description') }}" class="input @error('description') input-error @enderror" placeholder="Transaction details...">
                        @error('description')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label">Date</label>
                        <input type="date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" class="input @error('transaction_date') input-error @enderror">
                        @error('transaction_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn-primary">Add Transaction</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Transaction History</h3>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions ?? [] as $transaction)
                    <tr>
                        <td class="text-xs text-slate-500">{{ $transaction->created_at->format('d M Y, h:i A') }}</td>
                        <td>
                            @if($transaction->type === 'credit')
                                <span class="badge-success">Credit</span>
                            @else
                                <span class="badge-danger">Debit</span>
                            @endif
                        </td>
                        <td class="font-medium {{ $transaction->type === 'credit' ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $transaction->type === 'credit' ? '+' : '-' }}{{ number_format($transaction->amount, 2) }}
                        </td>
                        <td>{{ $transaction->description }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-12 text-slate-500">No transactions found.</td>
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
