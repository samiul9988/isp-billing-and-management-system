<?php

namespace App\Http\Controllers;

use App\Models\HotspotVoucherBatch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotspotVoucherBatchController extends Controller
{
    public function index(Request $request): View
    {
        $batches = HotspotVoucherBatch::with('profile:id,name')
            ->withCount('vouchers')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('hotspot.batches.index', compact('batches'));
    }

    public function create(): View
    {
        $profiles = \App\Models\HotspotProfile::where('status', 'active')->orderBy('name')->get();
        return view('hotspot.batches.create', compact('profiles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hotspot_profile_id' => ['required', 'exists:hotspot_profiles,id'],
            'name' => ['required', 'string', 'max:255'],
            'prefix' => ['required', 'string', 'max:20'],
            'count' => ['required', 'integer', 'min:1', 'max:1000'],
            'validity_minutes' => ['nullable', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $batch = HotspotVoucherBatch::create([
            'hotspot_profile_id' => $validated['hotspot_profile_id'],
            'name' => $validated['name'],
            'prefix' => $validated['prefix'],
            'total_count' => $validated['count'],
            'validity_minutes' => $validated['validity_minutes'] ?? null,
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
        ]);

        for ($i = 1; $i <= $validated['count']; $i++) {
            $code = strtoupper($validated['prefix'].'-'.substr(bin2hex(random_bytes(4)), 0, 8));

            \App\Models\HotspotVoucher::create([
                'hotspot_voucher_batch_id' => $batch->id,
                'code' => $code,
                'status' => 'available',
            ]);
        }

        return redirect()->route('hotspot.batches.index')->with('success', "Batch created with {$validated['count']} vouchers.");
    }

    public function show(HotspotVoucherBatch $batch): View
    {
        $batch->load(['profile:id,name', 'vouchers' => fn ($q) => $q->latest()]);
        return view('hotspot.batches.show', compact('batch'));
    }

    public function edit(HotspotVoucherBatch $batch): View
    {
        $profiles = \App\Models\HotspotProfile::where('status', 'active')->orderBy('name')->get();
        return view('hotspot.batches.edit', compact('batch', 'profiles'));
    }

    public function update(Request $request, HotspotVoucherBatch $batch): RedirectResponse
    {
        $validated = $request->validate([
            'hotspot_profile_id' => ['required', 'exists:hotspot_profiles,id'],
            'name' => ['required', 'string', 'max:255'],
            'validity_minutes' => ['nullable', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $batch->update($validated);

        return redirect()->route('hotspot.batches.index')->with('success', 'Batch updated successfully.');
    }

    public function destroy(HotspotVoucherBatch $batch): RedirectResponse
    {
        $batch->vouchers()->delete();
        $batch->delete();

        return redirect()->route('hotspot.batches.index')->with('success', 'Batch deleted successfully.');
    }
}
