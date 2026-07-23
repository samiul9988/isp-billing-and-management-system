<?php

namespace App\Http\Controllers;

use App\Models\BandwidthSale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BandwidthSaleController extends Controller
{
    public function index(Request $request): View
    {
        $sales = BandwidthSale::with(['customer:id,name', 'item:id,name'])
            ->when($request->search, fn ($q, $s) => $q->where('reference', 'like', "%{$s}%"))
            ->when($request->customer_id, fn ($q, $id) => $q->where('bandwidth_sale_customer_id', $id))
            ->latest()
            ->paginate(15);

        $customers = \App\Models\BandwidthSaleCustomer::orderBy('name')->get();

        return view('bandwidth.sales.index', compact('sales', 'customers'));
    }

    public function create(): View
    {
        $customers = \App\Models\BandwidthSaleCustomer::orderBy('name')->get();
        $items = \App\Models\BandwidthItem::orderBy('name')->get();

        return view('bandwidth.sales.create', compact('customers', 'items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bandwidth_sale_customer_id' => ['required', 'exists:bandwidth_sale_customers,id'],
            'bandwidth_item_id' => ['required', 'exists:bandwidth_items,id'],
            'quantity' => ['required', 'numeric', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'total_price' => ['required', 'numeric', 'min:0'],
            'sale_date' => ['required', 'date'],
            'reference' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        BandwidthSale::create($validated);

        return redirect()->route('bandwidth.sales.index')->with('success', 'Sale created successfully.');
    }

    public function show(BandwidthSale $bandwidthSale): View
    {
        $bandwidthSale->load(['customer:id,name', 'item:id,name']);
        return view('bandwidth.sales.show', compact('bandwidthSale'));
    }

    public function edit(BandwidthSale $bandwidthSale): View
    {
        $customers = \App\Models\BandwidthSaleCustomer::orderBy('name')->get();
        $items = \App\Models\BandwidthItem::orderBy('name')->get();

        return view('bandwidth.sales.edit', compact('bandwidthSale', 'customers', 'items'));
    }

    public function update(Request $request, BandwidthSale $bandwidthSale): RedirectResponse
    {
        $validated = $request->validate([
            'bandwidth_sale_customer_id' => ['required', 'exists:bandwidth_sale_customers,id'],
            'bandwidth_item_id' => ['required', 'exists:bandwidth_items,id'],
            'quantity' => ['required', 'numeric', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'total_price' => ['required', 'numeric', 'min:0'],
            'sale_date' => ['required', 'date'],
            'reference' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $bandwidthSale->update($validated);

        return redirect()->route('bandwidth.sales.index')->with('success', 'Sale updated successfully.');
    }

    public function destroy(BandwidthSale $bandwidthSale): RedirectResponse
    {
        $bandwidthSale->delete();

        return redirect()->route('bandwidth.sales.index')->with('success', 'Sale deleted successfully.');
    }
}
