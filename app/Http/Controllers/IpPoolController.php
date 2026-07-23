<?php

namespace App\Http\Controllers;

use App\Models\IpPool;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IpPoolController extends Controller
{
    public function index(Request $request): View
    {
        $ipPools = IpPool::when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('ip-pools.index', compact('ipPools'));
    }

    public function create(): View
    {
        return view('ip-pools.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'network' => ['required', 'string', 'max:255'],
            'gateway' => ['nullable', 'string', 'max:255'],
            'dns' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        IpPool::create($validated);

        return redirect()->route('ip-pools.index')->with('success', 'IP Pool created successfully.');
    }

    public function show(IpPool $ipPool): View
    {
        return view('ip-pools.show', compact('ipPool'));
    }

    public function edit(IpPool $ipPool): View
    {
        return view('ip-pools.edit', compact('ipPool'));
    }

    public function update(Request $request, IpPool $ipPool): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'network' => ['required', 'string', 'max:255'],
            'gateway' => ['nullable', 'string', 'max:255'],
            'dns' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $ipPool->update($validated);

        return redirect()->route('ip-pools.index')->with('success', 'IP Pool updated successfully.');
    }

    public function destroy(IpPool $ipPool): RedirectResponse
    {
        $ipPool->delete();

        return redirect()->route('ip-pools.index')->with('success', 'IP Pool deleted successfully.');
    }
}
