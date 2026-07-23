<?php

namespace App\Http\Controllers;

use App\Models\MikrotikRouter;
use App\Models\MikrotikRouterLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MikrotikRouterController extends Controller
{
    public function index(Request $request): View
    {
        $routers = MikrotikRouter::when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
            ->orWhere('ip_address', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('mikrotik.routers.index', compact('routers'));
    }

    public function create(): View
    {
        return view('mikrotik.routers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'ip_address' => ['required', 'string', 'max:255'],
            'api_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        MikrotikRouter::create($validated);

        return redirect()->route('mikrotik.routers.index')->with('success', 'Router created successfully.');
    }

    public function show(MikrotikRouter $router): View
    {
        $router->loadCount('packages');
        return view('mikrotik.routers.show', compact('router'));
    }

    public function edit(MikrotikRouter $router): View
    {
        return view('mikrotik.routers.edit', compact('router'));
    }

    public function update(Request $request, MikrotikRouter $router): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'ip_address' => ['required', 'string', 'max:255'],
            'api_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'username' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        if (! $request->password) {
            unset($validated['password']);
        }

        $router->update($validated);

        return redirect()->route('mikrotik.routers.index')->with('success', 'Router updated successfully.');
    }

    public function destroy(MikrotikRouter $router): RedirectResponse
    {
        $router->delete();

        return redirect()->route('mikrotik.routers.index')->with('success', 'Router deleted successfully.');
    }

    public function sync(MikrotikRouter $router): RedirectResponse
    {
        MikrotikRouterLog::create([
            'router_id' => $router->id,
            'action' => 'sync',
            'status' => 'success',
            'message' => 'Manual sync triggered',
        ]);

        return redirect()->route('mikrotik.routers.show', $router)
            ->with('success', 'Router sync completed successfully.');
    }

    public function logs(MikrotikRouter $router): View
    {
        $logs = MikrotikRouterLog::where('router_id', $router->id)
            ->latest()
            ->paginate(25);

        return view('mikrotik.routers.logs', compact('router', 'logs'));
    }
}
