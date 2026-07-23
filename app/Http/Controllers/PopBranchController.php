<?php

namespace App\Http\Controllers;

use App\Models\PopBranch;
use App\Models\PopTransaction;
use Illuminate\Http\Request;

class PopBranchController extends Controller
{
    public function index(Request $request)
    {
        $query = PopBranch::withCount(['customers', 'areas', 'transactions']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $branches = $query->latest()->paginate(15)->appends($request->query());

        return view('network.pop-branches.index', compact('branches'));
    }

    public function create()
    {
        return view('network.pop-branches.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:pop_branches,code',
            'address' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|string|in:active,inactive',
        ]);

        try {
            PopBranch::create($validated);
            session()->flash('success', 'POP Branch created successfully.');
            return redirect()->route('pop-branches.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to create POP branch: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function show(PopBranch $popBranch)
    {
        $popBranch->load([
            'areas' => function ($q) { $q->withCount('customers'); },
            'customers' => function ($q) { $q->latest()->limit(10); },
            'transactions' => function ($q) { $q->latest()->limit(10); },
        ]);

        $totalCustomers = $popBranch->customers()->count();
        $totalRevenue = $popBranch->payments()->sum('amount');
        $totalAreas = $popBranch->areas()->count();

        return view('network.pop-branches.show', compact('popBranch', 'totalCustomers', 'totalRevenue', 'totalAreas'));
    }

    public function edit(PopBranch $popBranch)
    {
        return view('network.pop-branches.edit', compact('popBranch'));
    }

    public function update(Request $request, PopBranch $popBranch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:pop_branches,code,' . $popBranch->id,
            'address' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|string|in:active,inactive',
        ]);

        try {
            $popBranch->update($validated);
            session()->flash('success', 'POP Branch updated successfully.');
            return redirect()->route('pop-branches.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update POP branch: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy(PopBranch $popBranch)
    {
        try {
            if ($popBranch->customers()->count() > 0) {
                session()->flash('error', 'Cannot delete branch with active customers.');
                return redirect()->route('pop-branches.index');
            }
            if ($popBranch->areas()->count() > 0) {
                session()->flash('error', 'Cannot delete branch with associated areas.');
                return redirect()->route('pop-branches.index');
            }
            $popBranch->delete();
            session()->flash('success', 'POP Branch deleted successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete POP branch: ' . $e->getMessage());
        }
        return redirect()->route('pop-branches.index');
    }

    public function transactions(PopBranch $popBranch, Request $request)
    {
        $query = $popBranch->transactions()->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }

        $transactions = $query->paginate(15)->appends($request->query());

        $totalCredit = $popBranch->transactions()->where('type', 'credit')->sum('amount');
        $totalDebit = $popBranch->transactions()->where('type', 'debit')->sum('amount');
        $balance = $totalCredit - $totalDebit;

        return view('network.pop-branches.transactions', compact(
            'popBranch', 'transactions', 'totalCredit', 'totalDebit', 'balance'
        ));
    }

    public function storeTransaction(Request $request, PopBranch $popBranch)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'type' => 'required|string|in:credit,debit',
            'description' => 'nullable|string|max:1000',
            'transaction_date' => 'required|date',
        ]);

        try {
            $popBranch->transactions()->create($validated);
            session()->flash('success', 'Transaction added successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to add transaction: ' . $e->getMessage());
        }

        return redirect()->route('pop-branches.transactions', $popBranch->id);
    }
}
