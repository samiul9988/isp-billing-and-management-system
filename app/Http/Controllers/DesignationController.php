<?php

namespace App\Http\Controllers;

use App\Models\Designation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DesignationController extends Controller
{
    public function index(Request $request): View
    {
        $designations = Designation::withCount('employees')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('hr.designations.index', compact('designations'));
    }

    public function create(): View
    {
        return view('hr.designations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:designations,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Designation::create($validated);

        return redirect()->route('hr.designations.index')->with('success', 'Designation created successfully.');
    }

    public function edit(Designation $designation): View
    {
        return view('hr.designations.edit', compact('designation'));
    }

    public function update(Request $request, Designation $designation): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:designations,name,'.$designation->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $designation->update($validated);

        return redirect()->route('hr.designations.index')->with('success', 'Designation updated successfully.');
    }

    public function destroy(Designation $designation): RedirectResponse
    {
        $designation->delete();

        return redirect()->route('hr.designations.index')->with('success', 'Designation deleted successfully.');
    }
}
