<?php

namespace App\Http\Controllers;

use App\Models\SupplierInvoice;
use App\Models\SupplierInvoiceItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierInvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $invoices = SupplierInvoice::with(['supplier:id,name', 'items'])
            ->when($request->search, fn ($q, $s) => $q->where('invoice_no', 'like', "%{$s}%")
                ->orWhereHas('supplier', fn ($cq) => $cq->where('name', 'like', "%{$s}%")))
            ->latest()
            ->paginate(15);

        return view('inventory.supplier-invoices.index', compact('invoices'));
    }

    public function create(): View
    {
        $suppliers = \App\Models\Supplier::orderBy('name')->get();
        $products = \App\Models\Product::orderBy('name')->get();

        return view('inventory.supplier-invoices.create', compact('suppliers', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $invoice = SupplierInvoice::create([
            'supplier_id' => $validated['supplier_id'],
            'invoice_no' => 'SI-'.now()->format('Ymd').'-'.rand(100, 999),
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'] ?? now()->addDays(30),
            'discount' => $validated['discount'] ?? 0,
            'status' => 'unpaid',
            'notes' => $validated['notes'] ?? null,
        ]);

        $totalAmount = 0;

        foreach ($validated['items'] as $item) {
            $product = \App\Models\Product::find($item['product_id']);
            $subtotal = $item['quantity'] * $item['unit_price'];

            SupplierInvoiceItem::create([
                'supplier_invoice_id' => $invoice->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $subtotal,
            ]);

            if ($product) {
                $product->increment('quantity', $item['quantity']);
            }

            $totalAmount += $subtotal;
        }

        $invoice->update([
            'total_amount' => max(0, $totalAmount - $invoice->discount),
        ]);

        return redirect()->route('inventory.supplier-invoices.index')->with('success', 'Purchase invoice created successfully.');
    }

    public function show(SupplierInvoice $supplierInvoice): View
    {
        $supplierInvoice->load(['supplier:id,name', 'items.product:id,name']);
        return view('inventory.supplier-invoices.show', compact('supplierInvoice'));
    }

    public function edit(SupplierInvoice $supplierInvoice): View
    {
        $supplierInvoice->load('items');
        $suppliers = \App\Models\Supplier::orderBy('name')->get();
        $products = \App\Models\Product::orderBy('name')->get();

        return view('inventory.supplier-invoices.edit', compact('supplierInvoice', 'suppliers', 'products'));
    }

    public function update(Request $request, SupplierInvoice $supplierInvoice): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:unpaid,paid,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $supplierInvoice->update($validated);

        return redirect()->route('inventory.supplier-invoices.index')->with('success', 'Invoice updated successfully.');
    }

    public function destroy(SupplierInvoice $supplierInvoice): RedirectResponse
    {
        $supplierInvoice->items()->delete();
        $supplierInvoice->delete();

        return redirect()->route('inventory.supplier-invoices.index')->with('success', 'Invoice deleted successfully.');
    }
}
