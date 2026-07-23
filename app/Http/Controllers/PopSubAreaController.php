<?php

namespace App\Http\Controllers;

use App\Models\PopArea;
use App\Models\PopSubArea;
use Illuminate\Http\Request;

class PopSubAreaController extends Controller
{
    public function index(Request $request)
    {
        $query = PopSubArea::with('area.pop')->withCount('customers');

        if ($request->filled('area_id')) {
            $query->where('area_id', $request->area_id);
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

        $subAreas = $query->latest()->paginate(15)->appends($request->query());
        $areas = PopArea::with('pop')->where('status', 'active')->get();

        return view('network.sub-areas.index', compact('subAreas', 'areas'));
    }

    public function create()
    {
        $areas = PopArea::with('pop')->where('status', 'active')->get();

        return view('network.sub-areas.create', compact('areas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'area_id' => 'required|exists:pop_areas,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:pop_sub_areas,code',
            'status' => 'required|string|in:active,inactive',
        ]);

        try {
            PopSubArea::create($validated);
            session()->flash('success', 'Sub-area created successfully.');
            return redirect()->route('pop-sub-areas.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to create sub-area: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function edit(PopSubArea $popSubArea)
    {
        $areas = PopArea::with('pop')->where('status', 'active')->get();

        return view('network.sub-areas.edit', compact('popSubArea', 'areas'));
    }

    public function update(Request $request, PopSubArea $popSubArea)
    {
        $validated = $request->validate([
            'area_id' => 'required|exists:pop_areas,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:pop_sub_areas,code,' . $popSubArea->id,
            'status' => 'required|string|in:active,inactive',
        ]);

        try {
            $popSubArea->update($validated);
            session()->flash('success', 'Sub-area updated successfully.');
            return redirect()->route('pop-sub-areas.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update sub-area: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy(PopSubArea $popSubArea)
    {
        try {
            if ($popSubArea->customers()->count() > 0) {
                session()->flash('error', 'Cannot delete sub-area with active customers.');
                return redirect()->route('pop-sub-areas.index');
            }
            $popSubArea->delete();
            session()->flash('success', 'Sub-area deleted successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete sub-area: ' . $e->getMessage());
        }
        return redirect()->route('pop-sub-areas.index');
    }
}
