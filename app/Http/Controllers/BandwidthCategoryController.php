<?php

namespace App\Http\Controllers;

use App\Models\BandwidthCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BandwidthCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = BandwidthCategory::when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('bandwidth.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('bandwidth.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:bandwidth_categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        BandwidthCategory::create($validated);

        return redirect()->route('bandwidth.categories.index')->with('success', 'Bandwidth category created successfully.');
    }

    public function edit(BandwidthCategory $bandwidthCategory): View
    {
        return view('bandwidth.categories.edit', compact('bandwidthCategory'));
    }

    public function update(Request $request, BandwidthCategory $bandwidthCategory): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:bandwidth_categories,name,'.$bandwidthCategory->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $bandwidthCategory->update($validated);

        return redirect()->route('bandwidth.categories.index')->with('success', 'Bandwidth category updated successfully.');
    }

    public function destroy(BandwidthCategory $bandwidthCategory): RedirectResponse
    {
        $bandwidthCategory->delete();

        return redirect()->route('bandwidth.categories.index')->with('success', 'Bandwidth category deleted successfully.');
    }
}
