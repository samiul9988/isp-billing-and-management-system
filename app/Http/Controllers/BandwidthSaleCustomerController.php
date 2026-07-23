<?php

namespace App\Http\Controllers;

use App\Models\BandwidthSaleCustomer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BandwidthSaleCustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = BandwidthSaleCustomer::when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
            ->orWhere('company', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('bandwidth.sale-customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('bandwidth.sale-customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        BandwidthSaleCustomer::create($validated);

        return redirect()->route('bandwidth.sale-customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(BandwidthSaleCustomer $bandwidthSaleCustomer): View
    {
        $bandwidthSaleCustomer->loadCount('sales');
        return view('bandwidth.sale-customers.show', compact('bandwidthSaleCustomer'));
    }

    public function edit(BandwidthSaleCustomer $bandwidthSaleCustomer): View
    {
        return view('bandwidth.sale-customers.edit', compact('bandwidthSaleCustomer'));
    }

    public function update(Request $request, BandwidthSaleCustomer $bandwidthSaleCustomer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $bandwidthSaleCustomer->update($validated);

        return redirect()->route('bandwidth.sale-customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(BandwidthSaleCustomer $bandwidthSaleCustomer): RedirectResponse
    {
        $bandwidthSaleCustomer->delete();

        return redirect()->route('bandwidth.sale-customers.index')->with('success', 'Customer deleted successfully.');
    }
}
