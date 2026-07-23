<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $accounts = Account::when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
            ->orWhere('code', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('accounts.chart.index', compact('accounts'));
    }

    public function create(): View
    {
        return view('accounts.chart.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:accounts,code'],
            'type' => ['required', 'string'],
            'opening_balance' => ['nullable', 'numeric'],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        Account::create($validated);

        return redirect()->route('accounts.chart.index')->with('success', 'Account created successfully.');
    }

    public function show(Account $account): View
    {
        $account->load('transactions');
        return view('accounts.chart.show', compact('account'));
    }

    public function edit(Account $account): View
    {
        return view('accounts.chart.edit', compact('account'));
    }

    public function update(Request $request, Account $account): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:accounts,code,'.$account->id],
            'type' => ['required', 'string'],
            'opening_balance' => ['nullable', 'numeric'],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $account->update($validated);

        return redirect()->route('accounts.chart.index')->with('success', 'Account updated successfully.');
    }

    public function destroy(Account $account): RedirectResponse
    {
        $account->delete();

        return redirect()->route('accounts.chart.index')->with('success', 'Account deleted successfully.');
    }
}
