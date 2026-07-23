<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AccountReportController extends Controller
{
    public function ledger(Request $request): View
    {
        $accountId = $request->get('account_id');
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $accounts = Account::orderBy('name')->get();

        $transactions = AccountTransaction::with('account:id,name')
            ->when($accountId, fn ($q, $id) => $q->where('account_id', $id))
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->latest()
            ->paginate(25);

        $summary = AccountTransaction::when($accountId, fn ($q, $id) => $q->where('account_id', $id))
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->selectRaw("SUM(CASE WHEN type = 'debit' THEN amount ELSE 0 END) as total_debit,
                         SUM(CASE WHEN type = 'credit' THEN amount ELSE 0 END) as total_credit")
            ->first();

        return view('accounts.ledger', compact('transactions', 'accounts', 'summary', 'accountId', 'startDate', 'endDate'));
    }

    public function trialBalance(Request $request): View
    {
        $date = $request->get('date', now()->format('Y-m-d'));

        $accounts = Account::withSum(['transactions as total_debit' => fn ($q) => $q->where('type', 'debit')
            ->whereDate('transaction_date', '<=', $date)], 'amount')
            ->withSum(['transactions as total_credit' => fn ($q) => $q->where('type', 'credit')
                ->whereDate('transaction_date', '<=', $date)])
            ->get();

        return view('accounts.trial-balance', compact('accounts', 'date'));
    }

    public function profitLoss(Request $request): View
    {
        $startDate = $request->get('start_date', now()->startOfYear()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $income = AccountTransaction::whereHas('account', fn ($q) => $q->where('type', 'income'))
            ->where('type', 'credit')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->sum('amount');

        $expenses = AccountTransaction::whereHas('account', fn ($q) => $q->where('type', 'expense'))
            ->where('type', 'debit')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->sum('amount');

        return view('accounts.profit-loss', compact('income', 'expenses', 'startDate', 'endDate'));
    }

    public function balanceSheet(Request $request): View
    {
        $date = $request->get('date', now()->format('Y-m-d'));

        $assets = Account::where('type', 'asset')
            ->withSum(['transactions as total' => fn ($q) => $q->whereDate('transaction_date', '<=', $date)], 'amount')
            ->get()
            ->sum('total');

        $liabilities = Account::where('type', 'liability')
            ->withSum(['transactions as total' => fn ($q) => $q->whereDate('transaction_date', '<=', $date)], 'amount')
            ->get()
            ->sum('total');

        return view('accounts.balance-sheet', compact('assets', 'liabilities', 'date'));
    }
}
