<?php

namespace App\Http\Controllers;

use App\Models\BandwidthItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BandwidthItemController extends Controller
{
    public function index(Request $request): View
    {
        $items = BandwidthItem::with('category:id,name')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->category_id, fn ($q, $id) => $q->where('bandwidth_category_id', $id))
            ->latest()
            ->paginate(15);

        $categories = \App\Models\BandwidthCategory::orderBy('name')->get();

        return view('bandwidth.items.index', compact('items', 'categories'));
    }

    public function create(): View
    {
        $categories = \App\Models\BandwidthCategory::orderBy('name')->get();
        return view('bandwidth.items.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bandwidth_category_id' => ['required', 'exists:bandwidth_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'speed' => ['required', 'string', 'max:50'],
            'rate' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        BandwidthItem::create($validated);

        return redirect()->route('bandwidth.items.index')->with('success', 'Bandwidth item created successfully.');
    }

    public function show(BandwidthItem $bandwidthItem): View
    {
        $bandwidthItem->load('category:id,name');
        return view('bandwidth.items.show', compact('bandwidthItem'));
    }

    public function edit(BandwidthItem $bandwidthItem): View
    {
        $categories = \App\Models\BandwidthCategory::orderBy('name')->get();
        return view('bandwidth.items.edit', compact('bandwidthItem', 'categories'));
    }

    public function update(Request $request, BandwidthItem $bandwidthItem): RedirectResponse
    {
        $validated = $request->validate([
            'bandwidth_category_id' => ['required', 'exists:bandwidth_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'speed' => ['required', 'string', 'max:50'],
            'rate' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $bandwidthItem->update($validated);

        return redirect()->route('bandwidth.items.index')->with('success', 'Bandwidth item updated successfully.');
    }

    public function destroy(BandwidthItem $bandwidthItem): RedirectResponse
    {
        $bandwidthItem->delete();

        return redirect()->route('bandwidth.items.index')->with('success', 'Bandwidth item deleted successfully.');
    }
}
