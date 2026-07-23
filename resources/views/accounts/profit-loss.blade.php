@extends('layouts.app')

@section('title', 'Profit & Loss - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Profit & Loss Statement</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Income statement for the selected period</p>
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
                    <label class="label">From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date', now()->startOfYear()->format('Y-m-d')) }}" class="input">
                </div>
                <div>
                    <label class="label">To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date', now()->format('Y-m-d')) }}" class="input">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="btn-primary btn-sm flex-1">Generate</button>
                    <a href="{{ route('accounts.profit-loss') }}" class="btn-secondary btn-sm flex-1">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="space-y-4">
        <div class="card">
            <div class="card-header bg-emerald-50 dark:bg-emerald-900/20">
                <h3 class="text-sm font-semibold text-emerald-700 dark:text-emerald-400">Income</h3>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Account</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalIncome = 0; @endphp
                        @forelse($incomeAccounts ?? [] as $item)
                            @php $totalIncome += ($item->balance ?? 0); @endphp
                            <tr>
                                <td class="font-medium text-slate-800 dark:text-slate-200">{{ $item->name }}</td>
                                <td class="text-right font-mono text-sm text-success-600 dark:text-success-400">{{ number_format($item->balance ?? 0, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center py-6 text-slate-500">No income recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-emerald-50 dark:bg-emerald-900/20 font-bold">
                            <td class="text-right">Total Income</td>
                            <td class="text-right font-mono text-success-700 dark:text-success-400">{{ number_format($totalIncome, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-red-50 dark:bg-red-900/20">
                <h3 class="text-sm font-semibold text-red-700 dark:text-red-400">Expenses</h3>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Account</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalExpense = 0; @endphp
                        @forelse($expenseAccounts ?? [] as $item)
                            @php $totalExpense += ($item->balance ?? 0); @endphp
                            <tr>
                                <td class="font-medium text-slate-800 dark:text-slate-200">{{ $item->name }}</td>
                                <td class="text-right font-mono text-sm text-danger-600 dark:text-danger-400">{{ number_format($item->balance ?? 0, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center py-6 text-slate-500">No expenses recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="bg-red-50 dark:bg-red-900/20 font-bold">
                            <td class="text-right">Total Expenses</td>
                            <td class="text-right font-mono text-danger-700 dark:text-danger-400">{{ number_format($totalExpense, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card">
            @php $netProfit = $totalIncome - $totalExpense; @endphp
            <div class="card-body">
                <div class="flex items-center justify-between p-4 rounded-xl {{ $netProfit >= 0 ? 'bg-emerald-50 dark:bg-emerald-900/20' : 'bg-red-50 dark:bg-red-900/20' }}">
                    <span class="text-lg font-bold {{ $netProfit >= 0 ? 'text-emerald-700 dark:text-emerald-400' : 'text-red-700 dark:text-red-400' }}">
                        {{ $netProfit >= 0 ? 'Net Profit' : 'Net Loss' }}
                    </span>
                    <span class="text-2xl font-bold font-mono {{ $netProfit >= 0 ? 'text-emerald-700 dark:text-emerald-400' : 'text-red-700 dark:text-red-400' }}">
                        {{ number_format(abs($netProfit), 2) }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
