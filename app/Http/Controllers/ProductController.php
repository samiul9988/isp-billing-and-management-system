<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['category:id,name', 'brand:id,name', 'unit:id,name'])
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('sku', 'like', "%{$s}%"))
            ->when($request->category_id, fn ($q, $id) => $q->where('product_category_id', $id))
            ->when($request->brand_id, fn ($q, $id) => $q->where('product_brand_id', $id))
            ->latest()
            ->paginate(15);

        $categories = \App\Models\ProductCategory::orderBy('name')->get();
        $brands = \App\Models\ProductBrand::orderBy('name')->get();

        return view('inventory.products.index', compact('products', 'categories', 'brands'));
    }

    public function create(): View
    {
        $categories = \App\Models\ProductCategory::orderBy('name')->get();
        $brands = \App\Models\ProductBrand::orderBy('name')->get();
        $units = \App\Models\ProductUnit::orderBy('name')->get();
        $stores = \App\Models\ProductStore::orderBy('name')->get();
        $suppliers = \App\Models\Supplier::orderBy('name')->get();

        return view('inventory.products.create', compact('categories', 'brands', 'units', 'stores', 'suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_category_id' => ['nullable', 'exists:product_categories,id'],
            'product_brand_id' => ['nullable', 'exists:product_brands,id'],
            'product_unit_id' => ['nullable', 'exists:product_units,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', 'unique:products,sku'],
            'description' => ['nullable', 'string', 'max:1000'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'reorder_level' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        Product::create($validated);

        return redirect()->route('inventory.products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product): View
    {
        $product->load(['category:id,name', 'brand:id,name', 'unit:id,name']);
        return view('inventory.products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        $categories = \App\Models\ProductCategory::orderBy('name')->get();
        $brands = \App\Models\ProductBrand::orderBy('name')->get();
        $units = \App\Models\ProductUnit::orderBy('name')->get();
        $stores = \App\Models\ProductStore::orderBy('name')->get();
        $suppliers = \App\Models\Supplier::orderBy('name')->get();

        return view('inventory.products.edit', compact('product', 'categories', 'brands', 'units', 'stores', 'suppliers'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'product_category_id' => ['nullable', 'exists:product_categories,id'],
            'product_brand_id' => ['nullable', 'exists:product_brands,id'],
            'product_unit_id' => ['nullable', 'exists:product_units,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:100', 'unique:products,sku,'.$product->id],
            'description' => ['nullable', 'string', 'max:1000'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'reorder_level' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $product->update($validated);

        return redirect()->route('inventory.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('inventory.products.index')->with('success', 'Product deleted successfully.');
    }
}
