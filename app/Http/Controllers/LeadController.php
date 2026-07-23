<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        $leads = Lead::with('assignedTo:id,name')
            ->when($request->search, fn ($q, $s) => $q->where(function ($q2) use ($s) {
                $q2->where('full_name', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%");
            }))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15);

        return view('leads.index', compact('leads'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();
        return view('leads.create', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'service_interest' => ['nullable', 'string', 'max:100'],
            'source' => ['nullable', 'string', 'max:100'],
            'campaign_source' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'string', 'in:new,contacted,qualified,proposal_sent,negotiation,won,lost'],
            'priority' => ['required', 'string', 'in:low,medium,high,urgent'],
            'interest_level' => ['nullable', 'string', 'in:hot,warm,cold'],
            'lead_score' => ['nullable', 'integer', 'min:0'],
            'estimated_close_date' => ['nullable', 'date'],
            'feedback' => ['nullable', 'string', 'max:2000'],
            'internal_notes' => ['nullable', 'string', 'max:2000'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        Lead::create($validated);

        return redirect()->route('crm.leads.index')->with('success', 'Lead created successfully.');
    }

    public function show(Lead $lead): View
    {
        $lead->load('assignedTo:id,name', 'deals');
        return view('leads.show', compact('lead'));
    }

    public function edit(Lead $lead): View
    {
        $users = User::orderBy('name')->get();
        return view('leads.edit', compact('lead', 'users'));
    }

    public function update(Request $request, Lead $lead): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'service_interest' => ['nullable', 'string', 'max:100'],
            'source' => ['nullable', 'string', 'max:100'],
            'campaign_source' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'string', 'in:new,contacted,qualified,proposal_sent,negotiation,won,lost'],
            'priority' => ['required', 'string', 'in:low,medium,high,urgent'],
            'interest_level' => ['nullable', 'string', 'in:hot,warm,cold'],
            'lead_score' => ['nullable', 'integer', 'min:0'],
            'estimated_close_date' => ['nullable', 'date'],
            'feedback' => ['nullable', 'string', 'max:2000'],
            'internal_notes' => ['nullable', 'string', 'max:2000'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        $lead->update($validated);

        return redirect()->route('crm.leads.index')->with('success', 'Lead updated successfully.');
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $lead->delete();

        return redirect()->route('crm.leads.index')->with('success', 'Lead deleted successfully.');
    }

    public function convert(Lead $lead): View
    {
        $packages = \App\Models\Package::where('status', 'active')->orderBy('name')->get();
        $pops = \App\Models\PopBranch::orderBy('name')->get();

        return view('crm.leads.convert', compact('lead', 'packages', 'pops'));
    }

    public function processConvert(Request $request, Lead $lead): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:customers,username'],
            'fullname' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'package_id' => ['required', 'exists:packages,id'],
            'pop_id' => ['nullable', 'exists:pop_branches,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'con_charge' => ['nullable', 'numeric', 'min:0'],
            'connection_type' => ['nullable', 'string', 'max:50'],
            'billing_type' => ['nullable', 'string', 'max:50'],
            'billing_cycle' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'string', 'in:active,inactive'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $customer = Customer::create([
            'user_id' => auth()->id(),
            'username' => $request->username,
            'fullname' => $request->fullname,
            'phone' => $request->phone,
            'email' => $lead->email,
            'address' => $lead->address,
            'package_id' => $request->package_id,
            'pop_id' => $request->pop_id,
            'amount' => $request->amount,
            'con_charge' => $request->con_charge ?? 0,
            'connection_type' => $request->connection_type,
            'billing_type' => $request->billing_type,
            'billing_cycle' => $request->billing_cycle,
            'status' => $request->status,
            'connected_at' => now(),
            'remarks' => $request->remarks,
        ]);

        $lead->update([
            'status' => 'won',
        ]);

        return redirect()->route('customers.show', $customer)->with('success', 'Lead converted to customer successfully.');
    }
}
