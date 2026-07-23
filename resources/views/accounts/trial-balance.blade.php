@extends('layouts.app')

@section('title', 'Trial Balance - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Trial Balance</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Verify that total debits equal total credits</p>
        </div>
        <button onclick="window.print()" class="btn-outline btn-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
            Print
        </button>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Select Period</h3>
        </div>
        <div class="card-body">
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="label">As of Date</label>
                    <input type="date" name="date" value="{{ request('date', now()->format('Y-m-d')) }}" class="input">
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
                    <button type="submit" class="btn-primary btn-sm flex-1">Generate</button>
                    <a href="{{ route('accounts.trial-balance') }}" class="btn-secondary btn-sm flex-1">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Trial Balance as of {{ request('date', now()->format('F j, Y')) }}</h3>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Account Name</th>
                        <th class="text-right">Debit Total</th>
                        <th class="text-right">Credit Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalDebit = 0; $totalCredit = 0; @endphp
                    @forelse($trialBalance ?? [] as $item)
                        @php
                            $debitAmount = $item->debit_total ?? 0;
                            $creditAmount = $item->credit_total ?? 0;
                            $totalDebit += $debitAmount;
                            $totalCredit += $creditAmount;
                        @endphp
                        <tr>
                            <td class="font-medium text-slate-800 dark:text-slate-200">{{ $item->account_name }}</td>
                            <td class="text-right font-mono text-sm text-primary-600 dark:text-primary-400">{{ $debitAmount > 0 ? number_format($debitAmount, 2) : '-' }}</td>
                            <td class="text-right font-mono text-sm text-danger-600 dark:text-danger-400">{{ $creditAmount > 0 ? number_format($creditAmount, 2) : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-12 text-slate-500">No data available for the selected period.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 dark:bg-slate-800 font-bold text-base">
                        <td class="text-right">Totals</td>
                        <td class="text-right font-mono text-primary-600 dark:text-primary-400">{{ number_format($totalDebit, 2) }}</td>
                        <td class="text-right font-mono text-danger-600 dark:text-danger-400">{{ number_format($totalCredit, 2) }}</td>
                    </tr>
                    <tr class="bg-slate-50 dark:bg-slate-800">
                        <td colspan="3" class="text-center text-sm font-semibold {{ abs($totalDebit - $totalCredit) < 0.01 ? 'text-success-600' : 'text-danger-600' }}">
                            @if(abs($totalDebit - $totalCredit) < 0.01)
                                Trial Balance Matched! Debit = Credit
                            @else
                                Trial Balance does NOT match! Difference: {{ number_format(abs($totalDebit - $totalCredit), 2) }}
                            @endif
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
