<?php

namespace App\Http\Controllers;

use App\Models\TicketComplainType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketComplainTypeController extends Controller
{
    public function index(Request $request): View
    {
        $types = TicketComplainType::withCount('tickets')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('complaint-types.index', compact('types'));
    }

    public function create(): View
    {
        return view('complaint-types.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:ticket_complain_types,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        TicketComplainType::create($validated);

        return redirect()->route('complaint-types.index')->with('success', 'Complaint type created successfully.');
    }

    public function edit(TicketComplainType $complaintType): View
    {
        return view('complaint-types.edit', compact('complaintType'));
    }

    public function update(Request $request, TicketComplainType $complaintType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:ticket_complain_types,name,'.$complaintType->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $complaintType->update($validated);

        return redirect()->route('complaint-types.index')->with('success', 'Complaint type updated successfully.');
    }

    public function destroy(TicketComplainType $complaintType): RedirectResponse
    {
        $complaintType->delete();

        return redirect()->route('complaint-types.index')->with('success', 'Complaint type deleted successfully.');
    }
}
