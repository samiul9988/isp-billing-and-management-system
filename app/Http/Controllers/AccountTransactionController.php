<?php

namespace App\Http\Controllers;

use App\Models\AccountTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $transactions = AccountTransaction::with('account:id,name')
            ->when($request->search, fn ($q, $s) => $q->where('description', 'like', "%{$s}%")
                ->orWhere('reference', 'like', "%{$s}%"))
            ->when($request->account_id, fn ($q, $id) => $q->where('account_id', $id))
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->latest()
            ->paginate(15);

        $accounts = \App\Models\Account::orderBy('name')->get();

        return view('accounts.transactions.index', compact('transactions', 'accounts'));
    }

    public function create(): View
    {
        $accounts = \App\Models\Account::where('status', 'active')->orderBy('name')->get();
        return view('accounts.transactions.create', compact('accounts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'account_id' => ['required', 'exists:accounts,id'],
            'type' => ['required', 'string', 'in:debit,credit'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'transaction_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:500'],
            'reference' => ['nullable', 'string', 'max:100'],
        ]);

        AccountTransaction::create($validated);

        return redirect()->route('accounts.transactions.index')->with('success', 'Transaction recorded successfully.');
    }

    public function show(AccountTransaction $accountTransaction): View
    {
        $accountTransaction->load('account:id,name');
        return view('accounts.transactions.show', compact('accountTransaction'));
    }

    public function edit(AccountTransaction $accountTransaction): View
    {
        $accounts = \App\Models\Account::where('status', 'active')->orderBy('name')->get();
        return view('accounts.transactions.edit', compact('accountTransaction', 'accounts'));
    }

    public function update(Request $request, AccountTransaction $accountTransaction): RedirectResponse
    {
        $validated = $request->validate([
            'account_id' => ['required', 'exists:accounts,id'],
            'type' => ['required', 'string', 'in:debit,credit'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'transaction_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:500'],
            'reference' => ['nullable', 'string', 'max:100'],
        ]);

        $accountTransaction->update($validated);

        return redirect()->route('accounts.transactions.index')->with('success', 'Transaction updated successfully.');
    }

    public function destroy(AccountTransaction $accountTransaction): RedirectResponse
    {
        $accountTransaction->delete();

        return redirect()->route('accounts.transactions.index')->with('success', 'Transaction deleted successfully.');
    }
}
