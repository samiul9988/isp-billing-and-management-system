<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DealController extends Controller
{
    public function index(Request $request): View
    {
        $deals = Deal::with(['lead:id,title', 'stage:id,name', 'assignedTo:id,name'])
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->stage_id, fn ($q, $id) => $q->where('deal_stage_id', $id))
            ->latest()
            ->paginate(15);

        return view('deals.index', compact('deals'));
    }

    public function create(): View
    {
        $leads = \App\Models\Lead::where('status', '!=', 'lost')->orderBy('title')->get();
        $stages = \App\Models\DealStage::orderBy('position')->get();
        $users = \App\Models\User::orderBy('name')->get();

        return view('deals.create', compact('leads', 'stages', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'lead_id' => ['nullable', 'exists:leads,id'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'deal_stage_id' => ['required', 'exists:deal_stages,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'expected_close_date' => ['nullable', 'date'],
            'status' => ['required', 'string', 'in:open,won,lost'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        Deal::create($validated);

        return redirect()->route('crm.deals.index')->with('success', 'Deal created successfully.');
    }

    public function show(Deal $deal): View
    {
        $deal->load(['lead:id,title', 'stage:id,name', 'assignedTo:id,name', 'client:id,name']);
        return view('deals.show', compact('deal'));
    }

    public function edit(Deal $deal): View
    {
        $leads = \App\Models\Lead::where('status', '!=', 'lost')->orderBy('title')->get();
        $stages = \App\Models\DealStage::orderBy('position')->get();
        $users = \App\Models\User::orderBy('name')->get();

        return view('deals.edit', compact('deal', 'leads', 'stages', 'users'));
    }

    public function update(Request $request, Deal $deal): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'lead_id' => ['nullable', 'exists:leads,id'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'deal_stage_id' => ['required', 'exists:deal_stages,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'expected_close_date' => ['nullable', 'date'],
            'status' => ['required', 'string', 'in:open,won,lost'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $deal->update($validated);

        return redirect()->route('crm.deals.index')->with('success', 'Deal updated successfully.');
    }

    public function destroy(Deal $deal): RedirectResponse
    {
        $deal->delete();

        return redirect()->route('crm.deals.index')->with('success', 'Deal deleted successfully.');
    }
}
