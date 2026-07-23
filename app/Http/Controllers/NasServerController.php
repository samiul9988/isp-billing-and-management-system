<?php

namespace App\Http\Controllers;

use App\Models\NasServer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NasServerController extends Controller
{
    public function index(Request $request): View
    {
        $nasServers = NasServer::when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
            ->orWhere('ip_address', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('mikrotik.nas-servers.index', compact('nasServers'));
    }

    public function create(): View
    {
        return view('mikrotik.nas-servers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'ip_address' => ['required', 'string', 'max:255'],
            'secret' => ['required', 'string', 'max:255'],
            'port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'type' => ['required', 'string', 'in:pppoe,hotspot,dhcp'],
            'status' => ['required', 'in:active,inactive'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        NasServer::create($validated);

        return redirect()->route('mikrotik.nas-servers.index')->with('success', 'NAS server created successfully.');
    }

    public function show(NasServer $nasServer): View
    {
        return view('mikrotik.nas-servers.show', compact('nasServer'));
    }

    public function edit(NasServer $nasServer): View
    {
        return view('mikrotik.nas-servers.edit', compact('nasServer'));
    }

    public function update(Request $request, NasServer $nasServer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'ip_address' => ['required', 'string', 'max:255'],
            'secret' => ['required', 'string', 'max:255'],
            'port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'type' => ['required', 'string', 'in:pppoe,hotspot,dhcp'],
            'status' => ['required', 'in:active,inactive'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $nasServer->update($validated);

        return redirect()->route('mikrotik.nas-servers.index')->with('success', 'NAS server updated successfully.');
    }

    public function destroy(NasServer $nasServer): RedirectResponse
    {
        $nasServer->delete();

        return redirect()->route('mikrotik.nas-servers.index')->with('success', 'NAS server deleted successfully.');
    }
}
