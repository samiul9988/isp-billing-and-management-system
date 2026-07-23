<?php

namespace App\Http\Controllers;

use App\Models\PopArea;
use App\Models\PopBranch;
use Illuminate\Http\Request;

class PopAreaController extends Controller
{
    public function index(Request $request)
    {
        $query = PopArea::with('pop')->withCount(['customers', 'subAreas']);

        if ($request->filled('pop_id')) {
            $query->where('pop_id', $request->pop_id);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $areas = $query->latest()->paginate(15)->appends($request->query());
        $pops = PopBranch::where('status', 'active')->get();

        return view('network.areas.index', compact('areas', 'pops'));
    }

    public function create()
    {
        $pops = PopBranch::where('status', 'active')->get();

        return view('network.areas.create', compact('pops'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pop_id' => 'required|exists:pop_branches,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:pop_areas,code',
            'status' => 'required|string|in:active,inactive',
        ]);

        try {
            PopArea::create($validated);
            session()->flash('success', 'Area created successfully.');
            return redirect()->route('pop-areas.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to create area: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function show(PopArea $popArea)
    {
        $popArea->load(['pop', 'subAreas', 'customers' => function ($q) {
            $q->latest()->limit(10);
        }]);
        $totalCustomers = $popArea->customers()->count();

        return view('network.areas.show', compact('popArea', 'totalCustomers'));
    }

    public function edit(PopArea $popArea)
    {
        $pops = PopBranch::where('status', 'active')->get();

        return view('network.areas.edit', compact('popArea', 'pops'));
    }

    public function update(Request $request, PopArea $popArea)
    {
        $validated = $request->validate([
            'pop_id' => 'required|exists:pop_branches,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:pop_areas,code,' . $popArea->id,
            'status' => 'required|string|in:active,inactive',
        ]);

        try {
            $popArea->update($validated);
            session()->flash('success', 'Area updated successfully.');
            return redirect()->route('pop-areas.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update area: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy(PopArea $popArea)
    {
        try {
            if ($popArea->customers()->count() > 0) {
                session()->flash('error', 'Cannot delete area with active customers.');
                return redirect()->route('pop-areas.index');
            }
            if ($popArea->subAreas()->count() > 0) {
                session()->flash('error', 'Cannot delete area with associated sub-areas.');
                return redirect()->route('pop-areas.index');
            }
            $popArea->delete();
            session()->flash('success', 'Area deleted successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete area: ' . $e->getMessage());
        }
        return redirect()->route('pop-areas.index');
    }
}
