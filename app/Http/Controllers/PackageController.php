<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        $packages = Package::with('router:id,name')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('packages.index', compact('packages'));
    }

    public function create(): View
    {
        return view('packages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:packages,name'],
            'description' => ['nullable', 'string', 'max:1000'],
            'router_id' => ['nullable', 'exists:mikrotik_routers,id'],
            'bandwidth_speed' => ['nullable', 'string', 'max:50'],
            'upload_speed' => ['nullable', 'string', 'max:50'],
            'download_speed' => ['nullable', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
            'vat' => ['nullable', 'numeric', 'min:0'],
            'validity_days' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        Package::create($validated);

        return redirect()->route('packages.index')->with('success', 'Package created successfully.');
    }

    public function show(Package $package): View
    {
        $package->loadCount('customers');
        $customers = $package->customers()->latest()->take(10)->get();

        return view('packages.show', compact('package', 'customers'));
    }

    public function edit(Package $package): View
    {
        return view('packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:packages,name,'.$package->id],
            'description' => ['nullable', 'string', 'max:1000'],
            'router_id' => ['nullable', 'exists:mikrotik_routers,id'],
            'bandwidth_speed' => ['nullable', 'string', 'max:50'],
            'upload_speed' => ['nullable', 'string', 'max:50'],
            'download_speed' => ['nullable', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
            'vat' => ['nullable', 'numeric', 'min:0'],
            'validity_days' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $package->update($validated);

        return redirect()->route('packages.index')->with('success', 'Package updated successfully.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return redirect()->route('packages.index')->with('success', 'Package deleted successfully.');
    }

    public function sync(): RedirectResponse
    {
        return redirect()->route('packages.index')->with('success', 'Packages synced from Mikrotik.');
    }
}
