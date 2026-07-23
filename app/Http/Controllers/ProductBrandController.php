<?php

namespace App\Http\Controllers;

use App\Models\ProductBrand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductBrandController extends Controller
{
    public function index(Request $request): View
    {
        $brands = ProductBrand::withCount('products')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('inventory.brands.index', compact('brands'));
    }

    public function create(): View
    {
        return view('inventory.brands.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:product_brands,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        ProductBrand::create($validated);

        return redirect()->route('inventory.brands.index')->with('success', 'Brand created successfully.');
    }

    public function edit(ProductBrand $productBrand): View
    {
        return view('inventory.brands.edit', compact('productBrand'));
    }

    public function update(Request $request, ProductBrand $productBrand): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:product_brands,name,'.$productBrand->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $productBrand->update($validated);

        return redirect()->route('inventory.brands.index')->with('success', 'Brand updated successfully.');
    }

    public function destroy(ProductBrand $productBrand): RedirectResponse
    {
        $productBrand->delete();

        return redirect()->route('inventory.brands.index')->with('success', 'Brand deleted successfully.');
    }
}
