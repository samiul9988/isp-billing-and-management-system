<?php

namespace App\Http\Controllers;

use App\Models\HotspotProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotspotProfileController extends Controller
{
    public function index(Request $request): View
    {
        $profiles = HotspotProfile::withCount('hotspotUsers')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('hotspot.profiles.index', compact('profiles'));
    }

    public function create(): View
    {
        return view('hotspot.profiles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:hotspot_profiles,name'],
            'rate_limit' => ['nullable', 'string', 'max:100'],
            'validity' => ['nullable', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
            'shared_users' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        HotspotProfile::create($validated);

        return redirect()->route('hotspot.profiles.index')->with('success', 'Hotspot profile created successfully.');
    }

    public function show(HotspotProfile $profile): View
    {
        $profile->loadCount('users');
        $users = $profile->users()->latest()->take(10)->get();

        return view('hotspot.profiles.show', compact('profile', 'users'));
    }

    public function edit(HotspotProfile $profile): View
    {
        return view('hotspot.profiles.edit', compact('profile'));
    }

    public function update(Request $request, HotspotProfile $profile): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:hotspot_profiles,name,'.$profile->id],
            'rate_limit' => ['nullable', 'string', 'max:100'],
            'validity' => ['nullable', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
            'shared_users' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $profile->update($validated);

        return redirect()->route('hotspot.profiles.index')->with('success', 'Hotspot profile updated successfully.');
    }

    public function destroy(HotspotProfile $profile): RedirectResponse
    {
        $profile->delete();

        return redirect()->route('hotspot.profiles.index')->with('success', 'Hotspot profile deleted successfully.');
    }
}
