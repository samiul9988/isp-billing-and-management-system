<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = ProductCategory::withCount('products')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('inventory.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('inventory.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:product_categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        ProductCategory::create($validated);

        return redirect()->route('inventory.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(ProductCategory $productCategory): View
    {
        return view('inventory.categories.edit', compact('productCategory'));
    }

    public function update(Request $request, ProductCategory $productCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:product_categories,name,'.$productCategory->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $productCategory->update($validated);

        return redirect()->route('inventory.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(ProductCategory $productCategory): RedirectResponse
    {
        $productCategory->delete();

        return redirect()->route('inventory.categories.index')->with('success', 'Category deleted successfully.');
    }
}
