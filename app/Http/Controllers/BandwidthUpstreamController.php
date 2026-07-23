<?php

namespace App\Http\Controllers;

use App\Models\BandwidthUpstream;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BandwidthUpstreamController extends Controller
{
    public function index(Request $request): View
    {
        $upstreams = BandwidthUpstream::when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('bandwidth.upstreams.index', compact('upstreams'));
    }

    public function create(): View
    {
        return view('bandwidth.upstreams.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        BandwidthUpstream::create($validated);

        return redirect()->route('bandwidth.upstreams.index')->with('success', 'Upstream created successfully.');
    }

    public function show(BandwidthUpstream $bandwidthUpstream): View
    {
        $bandwidthUpstream->loadCount('purchases');
        return view('bandwidth.upstreams.show', compact('bandwidthUpstream'));
    }

    public function edit(BandwidthUpstream $bandwidthUpstream): View
    {
        return view('bandwidth.upstreams.edit', compact('bandwidthUpstream'));
    }

    public function update(Request $request, BandwidthUpstream $bandwidthUpstream): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'remarks' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $bandwidthUpstream->update($validated);

        return redirect()->route('bandwidth.upstreams.index')->with('success', 'Upstream updated successfully.');
    }

    public function destroy(BandwidthUpstream $bandwidthUpstream): RedirectResponse
    {
        $bandwidthUpstream->delete();

        return redirect()->route('bandwidth.upstreams.index')->with('success', 'Upstream deleted successfully.');
    }
}
