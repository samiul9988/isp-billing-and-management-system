@extends('layouts.app')

@section('title', 'Ledger Report - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Ledger Report</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">View account-wise transaction history</p>
        </div>
        <button onclick="window.print()" class="btn-outline btn-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
            Print
        </button>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Filter Report</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="label">Account</label>
                    <select name="account_id" class="input" required>
                        <option value="">Select Account</option>
                        @foreach($accounts ?? [] as $account)
                            <option value="{{ $account->id }}" {{ request('account_id') == $account->id ? 'selected' : '' }}>{{ $account->code }} - {{ $account->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date', now()->startOfMonth()->format('Y-m-d')) }}" class="input">
                </div>
                <div>
                    <label class="label">To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date', now()->format('Y-m-d')) }}" class="input">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary btn-sm flex-1">Generate</button>
                    <a href="{{ route('accounts.ledger') }}" class="btn-secondary btn-sm flex-1">Reset</a>
                </div>
            </form>
        </div>
    </div>

    @if(isset($selectedAccount))
    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">
                {{ $selectedAccount->name }} ({{ $selectedAccount->code }})
                <span class="text-xs font-normal text-slate-500 ml-2">
                    {{ request('from_date', now()->startOfMonth()->format('Y-m-d')) }} to {{ request('to_date', now()->format('Y-m-d')) }}
                </span>
            </h3>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th class="text-right">Debit</th>
                        <th class="text-right">Credit</th>
                        <th class="text-right">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @php $runningBalance = $selectedAccount->opening_balance ?? 0; @endphp
                    <tr class="bg-slate-50 dark:bg-slate-800">
                        <td class="text-xs text-slate-500">-</td>
                        <td class="font-medium text-slate-600 dark:text-slate-400">Opening Balance</td>
                        <td class="text-right font-mono text-sm"></td>
                        <td class="text-right font-mono text-sm"></td>
                        <td class="text-right font-mono text-sm font-semibold {{ $runningBalance >= 0 ? 'text-success-600' : 'text-danger-600' }}">{{ number_format($runningBalance, 2) }}</td>
                    </tr>
                    @forelse($entries ?? [] as $entry)
                        @php
                            $debit = ($entry->type === 'debit') ? $entry->amount : 0;
                            $credit = ($entry->type === 'credit') ? $entry->amount : 0;
                            $runningBalance += $debit - $credit;
                        @endphp
                        <tr>
                            <td class="text-xs">{{ ($entry->transaction_date ?? $entry->created_at)?->format('M d, Y') }}</td>
                            <td class="text-sm">{{ $entry->description }}</td>
                            <td class="text-right font-mono text-sm text-primary-600 dark:text-primary-400">{{ $debit > 0 ? number_format($debit, 2) : '-' }}</td>
                            <td class="text-right font-mono text-sm text-danger-600 dark:text-danger-400">{{ $credit > 0 ? number_format($credit, 2) : '-' }}</td>
                            <td class="text-right font-mono text-sm font-semibold {{ $runningBalance >= 0 ? 'text-success-600' : 'text-danger-600' }}">{{ number_format($runningBalance, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-slate-500">No entries found for this period.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 dark:bg-slate-800 font-semibold">
                        <td colspan="2" class="text-right">Totals</td>
                        <td class="text-right font-mono text-sm text-primary-600 dark:text-primary-400">{{ number_format(collect($entries ?? [])->where('type', 'debit')->sum('amount'), 2) }}</td>
                        <td class="text-right font-mono text-sm text-danger-600 dark:text-danger-400">{{ number_format(collect($entries ?? [])->where('type', 'credit')->sum('amount'), 2) }}</td>
                        <td class="text-right font-mono text-sm font-bold {{ $runningBalance >= 0 ? 'text-success-600' : 'text-danger-600' }}">{{ number_format($runningBalance, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    @else
    <div class="card">
        <div class="card-body">
            <p class="text-center py-12 text-slate-500">Select an account and date range to generate the ledger report.</p>
        </div>
    </div>
    @endif
</div>
@endsection
