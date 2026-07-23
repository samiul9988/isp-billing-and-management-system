<?php

namespace App\Http\Controllers;

use App\Models\BandwidthPurchase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BandwidthPurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $purchases = BandwidthPurchase::with(['upstream:id,name', 'item:id,name'])
            ->when($request->search, fn ($q, $s) => $q->where('reference', 'like', "%{$s}%"))
            ->when($request->upstream_id, fn ($q, $id) => $q->where('bandwidth_upstream_id', $id))
            ->latest()
            ->paginate(15);

        $upstreams = \App\Models\BandwidthUpstream::orderBy('name')->get();

        return view('bandwidth.purchases.index', compact('purchases', 'upstreams'));
    }

    public function create(): View
    {
        $upstreams = \App\Models\BandwidthUpstream::orderBy('name')->get();
        $items = \App\Models\BandwidthItem::orderBy('name')->get();

        return view('bandwidth.purchases.create', compact('upstreams', 'items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bandwidth_upstream_id' => ['required', 'exists:bandwidth_upstreams,id'],
            'bandwidth_item_id' => ['required', 'exists:bandwidth_items,id'],
            'quantity' => ['required', 'numeric', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'total_price' => ['required', 'numeric', 'min:0'],
            'purchase_date' => ['required', 'date'],
            'reference' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        BandwidthPurchase::create($validated);

        return redirect()->route('bandwidth.purchases.index')->with('success', 'Purchase created successfully.');
    }

    public function show(BandwidthPurchase $bandwidthPurchase): View
    {
        $bandwidthPurchase->load(['upstream:id,name', 'item:id,name']);
        return view('bandwidth.purchases.show', compact('bandwidthPurchase'));
    }

    public function edit(BandwidthPurchase $bandwidthPurchase): View
    {
        $upstreams = \App\Models\BandwidthUpstream::orderBy('name')->get();
        $items = \App\Models\BandwidthItem::orderBy('name')->get();

        return view('bandwidth.purchases.edit', compact('bandwidthPurchase', 'upstreams', 'items'));
    }

    public function update(Request $request, BandwidthPurchase $bandwidthPurchase): RedirectResponse
    {
        $validated = $request->validate([
            'bandwidth_upstream_id' => ['required', 'exists:bandwidth_upstreams,id'],
            'bandwidth_item_id' => ['required', 'exists:bandwidth_items,id'],
            'quantity' => ['required', 'numeric', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'total_price' => ['required', 'numeric', 'min:0'],
            'purchase_date' => ['required', 'date'],
            'reference' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $bandwidthPurchase->update($validated);

        return redirect()->route('bandwidth.purchases.index')->with('success', 'Purchase updated successfully.');
    }

    public function destroy(BandwidthPurchase $bandwidthPurchase): RedirectResponse
    {
        $bandwidthPurchase->delete();

        return redirect()->route('bandwidth.purchases.index')->with('success', 'Purchase deleted successfully.');
    }
}
