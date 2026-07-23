<?php

namespace App\Http\Controllers;

use App\Models\ClientInvoice;
use App\Models\ClientInvoiceItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientInvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $invoices = ClientInvoice::with(['client:id,name', 'items'])
            ->when($request->search, fn ($q, $s) => $q->where('invoice_no', 'like', "%{$s}%")
                ->orWhereHas('client', fn ($cq) => $cq->where('name', 'like', "%{$s}%")))
            ->latest()
            ->paginate(15);

        return view('inventory.client-invoices.index', compact('invoices'));
    }

    public function create(): View
    {
        $clients = \App\Models\Client::orderBy('name')->get();
        $products = \App\Models\Product::orderBy('name')->get();

        return view('inventory.client-invoices.create', compact('clients', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $invoice = ClientInvoice::create([
            'client_id' => $validated['client_id'],
            'invoice_no' => 'CI-'.now()->format('Ymd').'-'.rand(100, 999),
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

            ClientInvoiceItem::create([
                'client_invoice_id' => $invoice->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $subtotal,
            ]);

            $totalAmount += $subtotal;
        }

        $invoice->update([
            'total_amount' => max(0, $totalAmount - $invoice->discount),
        ]);

        return redirect()->route('inventory.clients-inv.index')->with('success', 'Invoice created successfully.');
    }

    public function show(ClientInvoice $clientInvoice): View
    {
        $clientInvoice->load(['client:id,name', 'items.product:id,name']);
        return view('inventory.client-invoices.show', compact('clientInvoice'));
    }

    public function edit(ClientInvoice $clientInvoice): View
    {
        $clientInvoice->load('items');
        $clients = \App\Models\Client::orderBy('name')->get();
        $products = \App\Models\Product::orderBy('name')->get();

        return view('inventory.client-invoices.edit', compact('clientInvoice', 'clients', 'products'));
    }

    public function update(Request $request, ClientInvoice $clientInvoice): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:unpaid,paid,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $clientInvoice->update($validated);

        return redirect()->route('inventory.clients-inv.index')->with('success', 'Invoice updated successfully.');
    }

    public function destroy(ClientInvoice $clientInvoice): RedirectResponse
    {
        $clientInvoice->items()->delete();
        $clientInvoice->delete();

        return redirect()->route('inventory.clients-inv.index')->with('success', 'Invoice deleted successfully.');
    }

    public function invoices(): View
    {
        $invoices = ClientInvoice::with(['client:id,name', 'items'])
            ->latest()
            ->paginate(25);

        return view('inventory.client-invoices.list', compact('invoices'));
    }
}
