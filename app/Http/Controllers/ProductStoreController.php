<?php

namespace App\Http\Controllers;

use App\Models\ProductStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductStoreController extends Controller
{
    public function index(Request $request): View
    {
        $stores = ProductStore::when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('inventory.stores.index', compact('stores'));
    }

    public function create(): View
    {
        return view('inventory.stores.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:product_stores,name'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        ProductStore::create($validated);

        return redirect()->route('inventory.stores.index')->with('success', 'Store created successfully.');
    }

    public function edit(ProductStore $productStore): View
    {
        return view('inventory.stores.edit', compact('productStore'));
    }

    public function update(Request $request, ProductStore $productStore): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:product_stores,name,'.$productStore->id],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $productStore->update($validated);

        return redirect()->route('inventory.stores.index')->with('success', 'Store updated successfully.');
    }

    public function destroy(ProductStore $productStore): RedirectResponse
    {
        $productStore->delete();

        return redirect()->route('inventory.stores.index')->with('success', 'Store deleted successfully.');
    }
}
