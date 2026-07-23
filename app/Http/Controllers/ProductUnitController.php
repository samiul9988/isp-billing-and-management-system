<?php

namespace App\Http\Controllers;

use App\Models\ProductUnit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductUnitController extends Controller
{
    public function index(Request $request): View
    {
        $units = ProductUnit::withCount('products')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('inventory.units.index', compact('units'));
    }

    public function create(): View
    {
        return view('inventory.units.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:product_units,name'],
            'short_name' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        ProductUnit::create($validated);

        return redirect()->route('inventory.units.index')->with('success', 'Unit created successfully.');
    }

    public function edit(ProductUnit $productUnit): View
    {
        return view('inventory.units.edit', compact('productUnit'));
    }

    public function update(Request $request, ProductUnit $productUnit): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:product_units,name,'.$productUnit->id],
            'short_name' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $productUnit->update($validated);

        return redirect()->route('inventory.units.index')->with('success', 'Unit updated successfully.');
    }

    public function destroy(ProductUnit $productUnit): RedirectResponse
    {
        $productUnit->delete();

        return redirect()->route('inventory.units.index')->with('success', 'Unit deleted successfully.');
    }
}
