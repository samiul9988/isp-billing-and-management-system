<?php

namespace App\Http\Controllers;

use App\Models\HotspotUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotspotUserController extends Controller
{
    public function index(Request $request): View
    {
        $users = HotspotUser::with(['profile:id,name', 'customer:id,fullname,username'])
            ->when($request->search, fn ($q, $s) => $q->where('username', 'like', "%{$s}%")
                ->orWhere('name', 'like', "%{$s}%"))
            ->when($request->profile_id, fn ($q, $id) => $q->where('hotspot_profile_id', $id))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15);

        $profiles = \App\Models\HotspotProfile::orderBy('name')->get();

        return view('hotspot.users.index', compact('users', 'profiles'));
    }

    public function create(): View
    {
        $profiles = \App\Models\HotspotProfile::where('status', 'active')->orderBy('name')->get();
        $customers = \App\Models\Customer::orderBy('fullname')->get();

        return view('hotspot.users.create', compact('profiles', 'customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hotspot_profile_id' => ['required', 'exists:hotspot_profiles,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'username' => ['required', 'string', 'max:255', 'unique:hotspot_users,username'],
            'password' => ['required', 'string', 'min:6'],
            'name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'status' => ['required', 'in:active,inactive,expired'],
            'expires_at' => ['nullable', 'date'],
        ]);

        HotspotUser::create($validated);

        return redirect()->route('hotspot.users.index')->with('success', 'Hotspot user created successfully.');
    }

    public function show(HotspotUser $user): View
    {
        $user->load(['profile:id,name', 'customer:id,fullname,username', 'sessions']);
        return view('hotspot.users.show', compact('user'));
    }

    public function edit(HotspotUser $user): View
    {
        $profiles = \App\Models\HotspotProfile::where('status', 'active')->orderBy('name')->get();
        $customers = \App\Models\Customer::orderBy('fullname')->get();

        return view('hotspot.users.edit', compact('user', 'profiles', 'customers'));
    }

    public function update(Request $request, HotspotUser $user): RedirectResponse
    {
        $validated = $request->validate([
            'hotspot_profile_id' => ['required', 'exists:hotspot_profiles,id'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'username' => ['required', 'string', 'max:255', 'unique:hotspot_users,username,'.$user->id],
            'password' => ['nullable', 'string', 'min:6'],
            'name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'status' => ['required', 'in:active,inactive,expired'],
            'expires_at' => ['nullable', 'date'],
        ]);

        if (! $request->password) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('hotspot.users.index')->with('success', 'Hotspot user updated successfully.');
    }

    public function destroy(HotspotUser $user): RedirectResponse
    {
        $user->delete();

        return redirect()->route('hotspot.users.index')->with('success', 'Hotspot user deleted successfully.');
    }

    public function bulkStore(Request $request): RedirectResponse
    {
        $request->validate([
            'hotspot_profile_id' => ['required', 'exists:hotspot_profiles,id'],
            'prefix' => ['required', 'string', 'max:50'],
            'count' => ['required', 'integer', 'min:1', 'max:500'],
            'password_length' => ['nullable', 'integer', 'min:6', 'max:20'],
        ]);

        $profile = \App\Models\HotspotProfile::findOrFail($request->hotspot_profile_id);

        for ($i = 1; $i <= $request->count; $i++) {
            $username = $request->prefix.str_pad($i, 4, '0', STR_PAD_LEFT);
            $password = substr(bin2hex(random_bytes(8)), 0, $request->password_length ?? 8);

            HotspotUser::create([
                'hotspot_profile_id' => $profile->id,
                'username' => $username,
                'password' => $password,
                'status' => 'active',
                'expires_at' => now()->addDays(30),
            ]);
        }

        return redirect()->route('hotspot.users.index')
            ->with('success', "{$request->count} users created successfully.");
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
            'hotspot_profile_id' => ['required', 'exists:hotspot_profiles,id'],
        ]);

        $handle = fopen($request->file('file')->getPathname(), 'r');
        $count = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) >= 2) {
                HotspotUser::create([
                    'hotspot_profile_id' => $request->hotspot_profile_id,
                    'username' => $row[0],
                    'password' => $row[1],
                    'name' => $row[2] ?? null,
                    'status' => 'active',
                ]);
                $count++;
            }
        }

        fclose($handle);

        return redirect()->route('hotspot.users.index')->with('success', "{$count} users imported successfully.");
    }
}
