<?php

namespace App\Http\Controllers;

use App\Models\DealStage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DealStageController extends Controller
{
    public function index(Request $request): View
    {
        $stages = DealStage::withCount('deals')
            ->orderBy('position')
            ->paginate(15);

        return view('deal-stages.index', compact('stages'));
    }

    public function create(): View
    {
        return view('deal-stages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:deal_stages,name'],
            'position' => ['required', 'integer', 'min:0'],
            'probability' => ['nullable', 'integer', 'min:0', 'max:100'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        DealStage::create($validated);

        return redirect()->route('crm.deal-stages.index')->with('success', 'Deal stage created successfully.');
    }

    public function show(DealStage $dealStage): View
    {
        $deals = $dealStage->deals()->with('lead:id,title')->latest()->paginate(15);
        return view('deal-stages.show', compact('dealStage', 'deals'));
    }

    public function edit(DealStage $dealStage): View
    {
        return view('deal-stages.edit', compact('dealStage'));
    }

    public function update(Request $request, DealStage $dealStage): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:deal_stages,name,'.$dealStage->id],
            'position' => ['required', 'integer', 'min:0'],
            'probability' => ['nullable', 'integer', 'min:0', 'max:100'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        $dealStage->update($validated);

        return redirect()->route('crm.deal-stages.index')->with('success', 'Deal stage updated successfully.');
    }

    public function destroy(DealStage $dealStage): RedirectResponse
    {
        $dealStage->delete();

        return redirect()->route('crm.deal-stages.index')->with('success', 'Deal stage deleted successfully.');
    }
}
