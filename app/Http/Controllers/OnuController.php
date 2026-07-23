<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Olt;
use App\Models\Onu;
use Illuminate\Http\Request;

class OnuController extends Controller
{
    public function index(Request $request)
    {
        $query = Onu::with(['olt', 'customer']);

        if ($request->filled('olt_id')) {
            $query->where('olt_id', $request->olt_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('assigned')) {
            if ($request->assigned === 'yes') {
                $query->whereNotNull('customer_id');
            } else {
                $query->whereNull('customer_id');
            }
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%")
                    ->orWhere('mac_address', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $onus = $query->latest()->paginate(15)->appends($request->query());

        $olts = Olt::where('status', 'active')->get();
        $totalOnus = Onu::count();
        $assignedOnus = Onu::whereNotNull('customer_id')->count();
        $unassignedOnus = Onu::whereNull('customer_id')->count();

        return view('onus.index', compact('onus', 'olts', 'totalOnus', 'assignedOnus', 'unassignedOnus'));
    }

    public function create()
    {
        $olts = Olt::where('status', 'active')->get();
        $customers = Customer::whereIn('status', ['active', 'online', 'inactive'])->get();

        return view('onus.create', compact('olts', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'olt_id' => 'nullable|exists:olts,id',
            'customer_id' => 'nullable|exists:customers,id',
            'name' => 'required|string|max:255',
            'serial_number' => 'nullable|string|max:255|unique:onus,serial_number',
            'mac_address' => 'nullable|string|max:17',
            'model' => 'nullable|string|max:100',
            'port' => 'nullable|string|max:50',
            'status' => 'required|string|in:active,inactive,faulty',
        ]);

        try {
            Onu::create($validated);
            session()->flash('success', 'ONU created successfully.');
            return redirect()->route('onus.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to create ONU: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function show(Onu $onu)
    {
        $onu->load(['olt', 'customer']);
        return view('onus.show', compact('onu'));
    }

    public function edit(Onu $onu)
    {
        $olts = Olt::where('status', 'active')->get();
        $customers = Customer::whereIn('status', ['active', 'online', 'inactive'])->get();

        return view('onus.edit', compact('onu', 'olts', 'customers'));
    }

    public function update(Request $request, Onu $onu)
    {
        $validated = $request->validate([
            'olt_id' => 'nullable|exists:olts,id',
            'customer_id' => 'nullable|exists:customers,id',
            'name' => 'required|string|max:255',
            'serial_number' => 'nullable|string|max:255|unique:onus,serial_number,' . $onu->id,
            'mac_address' => 'nullable|string|max:17',
            'model' => 'nullable|string|max:100',
            'port' => 'nullable|string|max:50',
            'status' => 'required|string|in:active,inactive,faulty',
        ]);

        try {
            $onu->update($validated);
            session()->flash('success', 'ONU updated successfully.');
            return redirect()->route('onus.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update ONU: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy(Onu $onu)
    {
        try {
            $onu->delete();
            session()->flash('success', 'ONU deleted successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete ONU: ' . $e->getMessage());
        }
        return redirect()->route('onus.index');
    }

    public function assign(Request $request)
    {
        $request->validate([
            'onu_id' => 'required|exists:onus,id',
            'customer_id' => 'required|exists:customers,id',
        ]);

        try {
            $onu = Onu::findOrFail($request->onu_id);
            $onu->update(['customer_id' => $request->customer_id]);
            session()->flash('success', 'ONU assigned to customer successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to assign ONU: ' . $e->getMessage());
        }

        return redirect()->back();
    }

    public function unassign(Onu $onu)
    {
        try {
            $onu->update(['customer_id' => null]);
            session()->flash('success', 'ONU unassigned successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to unassign ONU: ' . $e->getMessage());
        }

        return redirect()->back();
    }
}
