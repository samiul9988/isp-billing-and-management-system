<?php

namespace App\Http\Controllers;

use App\Models\SmsTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SmsTemplateController extends Controller
{
    public function index(Request $request): View
    {
        $templates = SmsTemplate::when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15);

        return view('sms.templates.index', compact('templates'));
    }

    public function create(): View
    {
        return view('sms.templates.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:1600'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        SmsTemplate::create($validated);

        return redirect()->route('sms.templates.index')->with('success', 'SMS template created successfully.');
    }

    public function show(SmsTemplate $smsTemplate): View
    {
        return view('sms.templates.show', compact('smsTemplate'));
    }

    public function edit(SmsTemplate $smsTemplate): View
    {
        return view('sms.templates.edit', compact('smsTemplate'));
    }

    public function update(Request $request, SmsTemplate $smsTemplate): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:1600'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $smsTemplate->update($validated);

        return redirect()->route('sms.templates.index')->with('success', 'SMS template updated successfully.');
    }

    public function destroy(SmsTemplate $smsTemplate): RedirectResponse
    {
        $smsTemplate->delete();

        return redirect()->route('sms.templates.index')->with('success', 'SMS template deleted successfully.');
    }
}
