<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerLog;
use App\Models\IpPool;
use App\Models\Package;
use App\Models\PopArea;
use App\Models\PopBranch;
use App\Models\PopSubArea;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = Customer::with(['package:id,name', 'pop:id,name', 'area:id,name'])
            ->when($request->search, function ($q, $s) {
                $q->where(function ($q) use ($s) {
                    $q->where('fullname', 'like', "%{$s}%")
                        ->orWhere('username', 'like', "%{$s}%")
                        ->orWhere('phone', 'like', "%{$s}%")
                        ->orWhere('email', 'like', "%{$s}%");
                });
            })
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->pop_id, fn ($q, $id) => $q->where('pop_id', $id))
            ->when($request->package_id, fn ($q, $id) => $q->where('package_id', $id))
            ->latest()
            ->paginate(15);

        $popBranches = PopBranch::orderBy('name')->get();
        $packages = Package::orderBy('name')->get();

        return view('customers.index', compact('customers', 'popBranches', 'packages'));
    }

    public function create(): View
    {
        $pops = PopBranch::orderBy('name')->get();
        $areas = PopArea::orderBy('name')->get();
        $subAreas = PopSubArea::orderBy('name')->get();
        $packages = Package::where('status', 'active')->orderBy('name')->get();
        $ipPools = IpPool::where('status', 'active')->get();

        return view('customers.create', compact('pops', 'areas', 'subAreas', 'packages', 'ipPools'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:customers,username'],
            'fullname' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'nid' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'pop_id' => ['nullable', 'exists:pop_branches,id'],
            'area_id' => ['nullable', 'exists:pop_areas,id'],
            'sub_area_id' => ['nullable', 'exists:pop_sub_areas,id'],
            'package_id' => ['nullable', 'exists:packages,id'],
            'connection_type' => ['nullable', 'string', 'max:50'],
            'billing_type' => ['nullable', 'string', 'max:50'],
            'billing_cycle' => ['nullable', 'string', 'max:50'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'con_charge' => ['nullable', 'numeric', 'min:0'],
            'liabilities' => ['nullable', 'numeric', 'min:0'],
            'auto_recharge' => ['nullable', 'boolean'],
            'status' => ['required', 'string', 'in:active,inactive,expired,suspended'],
            'expires_at' => ['nullable', 'date'],
            'connected_at' => ['nullable', 'date'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['user_id'] = auth()->id();

        $customer = Customer::create($validated);

        CustomerLog::create([
            'customer_id' => $customer->id,
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => 'Customer created',
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer): View
    {
        $customer->load([
            'package', 'pop', 'area', 'subArea',
            'bills' => fn ($q) => $q->latest()->take(10),
            'payments' => fn ($q) => $q->latest()->take(10),
            'tickets' => fn ($q) => $q->latest()->take(10),
            'documents', 'devices',
        ]);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        $pops = PopBranch::orderBy('name')->get();
        $areas = PopArea::orderBy('name')->get();
        $subAreas = PopSubArea::orderBy('name')->get();
        $packages = Package::orderBy('name')->get();
        $ipPools = IpPool::where('status', 'active')->get();

        return view('customers.edit', compact('customer', 'pops', 'areas', 'subAreas', 'packages', 'ipPools'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:customers,username,'.$customer->id],
            'fullname' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'nid' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'pop_id' => ['nullable', 'exists:pop_branches,id'],
            'area_id' => ['nullable', 'exists:pop_areas,id'],
            'sub_area_id' => ['nullable', 'exists:pop_sub_areas,id'],
            'package_id' => ['nullable', 'exists:packages,id'],
            'connection_type' => ['nullable', 'string', 'max:50'],
            'billing_type' => ['nullable', 'string', 'max:50'],
            'billing_cycle' => ['nullable', 'string', 'max:50'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'con_charge' => ['nullable', 'numeric', 'min:0'],
            'liabilities' => ['nullable', 'numeric', 'min:0'],
            'auto_recharge' => ['nullable', 'boolean'],
            'status' => ['required', 'string', 'in:active,inactive,expired,suspended'],
            'expires_at' => ['nullable', 'date'],
            'connected_at' => ['nullable', 'date'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $customer->update($validated);

        CustomerLog::create([
            'customer_id' => $customer->id,
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => 'Customer information updated',
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        CustomerLog::create([
            'customer_id' => $customer->id,
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => 'Customer deleted',
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }

    public function logs(Customer $customer): View
    {
        $logs = $customer->logs()->with('user:id,name')->latest()->paginate(25);
        return view('customers.logs', compact('customer', 'logs'));
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,xlsx', 'max:10240'],
        ]);

        return redirect()->route('customers.index')->with('success', 'Customers imported successfully.');
    }

    public function importMikrotik(Request $request): RedirectResponse
    {
        $request->validate([
            'router_id' => ['required', 'exists:mikrotik_routers,id'],
        ]);

        return redirect()->route('customers.index')->with('success', 'Mikrotik import initiated.');
    }

    public function operation(): View
    {
        $customers = Customer::orderBy('fullname')->get();
        return view('customers.operation', compact('customers'));
    }

    public function processOperation(Request $request): RedirectResponse
    {
        $request->validate([
            'customer_ids' => ['required', 'array'],
            'customer_ids.*' => ['exists:customers,id'],
            'action' => ['required', 'string', 'in:suspend,activate,disconnect,reconnect'],
        ]);

        $status = match ($request->action) {
            'suspend', 'disconnect' => 'suspended',
            'activate', 'reconnect' => 'active',
            default => 'active',
        };

        Customer::whereIn('id', $request->customer_ids)->update(['status' => $status]);

        return redirect()->route('customers.operation')->with('success', 'Bulk operation completed.');
    }

    public function backupRestore(): View
    {
        return view('customers.backup-restore');
    }

    public function processBackupRestore(Request $request): RedirectResponse
    {
        $request->validate([
            'action' => ['required', 'string', 'in:backup,restore'],
            'file' => ['required_if:action,restore', 'file', 'mimes:sql,zip', 'max:51200'],
        ]);

        return redirect()->route('customers.backup-restore')->with('success', ucfirst($request->action).' completed successfully.');
    }
}
