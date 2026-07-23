<?php

namespace App\Http\Controllers;

use App\Models\SmsConfiguration;
use App\Models\SmsLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SmsController extends Controller
{
    public function send(): View
    {
        $customers = \App\Models\Customer::orderBy('fullname')->get();
        return view('sms.send', compact('customers'));
    }

    public function sendMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:50'],
            'message' => ['required', 'string', 'max:1600'],
        ]);

        SmsLog::create([
            'phone' => $validated['phone'],
            'message' => $validated['message'],
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        return redirect()->route('sms.send')->with('success', 'SMS sent successfully.');
    }

    public function bulk(): View
    {
        $customers = \App\Models\Customer::orderBy('fullname')->get();
        $templates = \App\Models\SmsTemplate::orderBy('name')->get();

        return view('sms.bulk', compact('customers', 'templates'));
    }

    public function sendBulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_ids' => ['required', 'array'],
            'customer_ids.*' => ['exists:customers,id'],
            'message' => ['required', 'string', 'max:1600'],
        ]);

        $customers = \App\Models\Customer::whereIn('id', $validated['customer_ids'])
            ->whereNotNull('phone')
            ->get();

        foreach ($customers as $customer) {
            SmsLog::create([
                'phone' => $customer->phone,
                'customer_id' => $customer->id,
                'message' => $validated['message'],
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        }

        return redirect()->route('sms.bulk')->with('success', "Bulk SMS sent to {$customers->count()} customers.");
    }

    public function reports(Request $request): View
    {
        $logs = SmsLog::with('customer:id,fullname,username')
            ->when($request->search, fn ($q, $s) => $q->where('phone', 'like', "%{$s}%")
                ->orWhere('message', 'like', "%{$s}%"))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(25);

        return view('sms.reports', compact('logs'));
    }

    public function configuration(): View
    {
        $config = SmsConfiguration::first();
        return view('sms.configuration', compact('config'));
    }

    public function updateConfiguration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'provider' => ['required', 'string', 'max:100'],
            'api_key' => ['nullable', 'string', 'max:255'],
            'api_secret' => ['nullable', 'string', 'max:255'],
            'sender_id' => ['nullable', 'string', 'max:50'],
            'base_url' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $config = SmsConfiguration::first() ?? new SmsConfiguration;
        $config->fill($validated)->save();

        return redirect()->route('sms.configuration')->with('success', 'SMS configuration updated.');
    }
}
