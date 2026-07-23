<?php

namespace App\Http\Controllers;

use App\Enums\OLTProtocol;
use App\Models\Olt;
use Illuminate\Http\Request;

class OltController extends Controller
{
    public function index(Request $request)
    {
        $query = Olt::withCount('onus');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhere('vendor', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%");
            });
        }
        if ($request->filled('vendor')) {
            $query->where('vendor', $request->vendor);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $olts = $query->latest()->paginate(15)->appends($request->query());

        $totalOlts = Olt::count();
        $activeOlts = Olt::where('status', 'active')->count();
        $totalOnus = \App\Models\Onu::count();
        $vendors = Olt::select('vendor')->distinct()->whereNotNull('vendor')->pluck('vendor');

        return view('olts.index', compact('olts', 'totalOlts', 'activeOlts', 'totalOnus', 'vendors'));
    }

    public function create()
    {
        $protocols = OLTProtocol::cases();

        return view('olts.create', compact('protocols'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:olts,name',
            'ip_address' => 'required|ip',
            'port' => 'nullable|integer|min:1|max:65535',
            'username' => 'nullable|string|max:255',
            'password' => 'nullable|string|max:255',
            'vendor' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'brand' => 'nullable|string|max:100',
            'serial_number' => 'nullable|string|max:255|unique:olts,serial_number',
            'firmware_version' => 'nullable|string|max:50',
            'protocol' => 'nullable|string',
            'mode' => 'nullable|string|max:50',
            'snmp_version' => 'nullable|string|max:10',
            'snmp_community' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|string|in:active,inactive',
        ]);

        try {
            Olt::create($validated);
            session()->flash('success', 'OLT created successfully.');
            return redirect()->route('olts.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to create OLT: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function show(Olt $olt)
    {
        $olt->load([
            'onus' => function ($q) {
                $q->with('customer')->latest()->limit(20);
            },
        ]);
        $totalOnus = $olt->onus()->count();
        $assignedOnus = $olt->onus()->whereNotNull('customer_id')->count();
        $unassignedOnus = $olt->onus()->whereNull('customer_id')->count();

        return view('olts.show', compact('olt', 'totalOnus', 'assignedOnus', 'unassignedOnus'));
    }

    public function edit(Olt $olt)
    {
        $protocols = OLTProtocol::cases();

        return view('olts.edit', compact('olt', 'protocols'));
    }

    public function update(Request $request, Olt $olt)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:olts,name,' . $olt->id,
            'ip_address' => 'required|ip',
            'port' => 'nullable|integer|min:1|max:65535',
            'username' => 'nullable|string|max:255',
            'password' => 'nullable|string|max:255',
            'vendor' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'brand' => 'nullable|string|max:100',
            'serial_number' => 'nullable|string|max:255|unique:olts,serial_number,' . $olt->id,
            'firmware_version' => 'nullable|string|max:50',
            'protocol' => 'nullable|string',
            'mode' => 'nullable|string|max:50',
            'snmp_version' => 'nullable|string|max:10',
            'snmp_community' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|string|in:active,inactive',
        ]);

        try {
            $olt->update($validated);
            session()->flash('success', 'OLT updated successfully.');
            return redirect()->route('olts.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update OLT: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy(Olt $olt)
    {
        try {
            if ($olt->onus()->count() > 0) {
                session()->flash('error', 'Cannot delete OLT with associated ONUs.');
                return redirect()->route('olts.index');
            }
            $olt->delete();
            session()->flash('success', 'OLT deleted successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete OLT: ' . $e->getMessage());
        }
        return redirect()->route('olts.index');
    }
}
