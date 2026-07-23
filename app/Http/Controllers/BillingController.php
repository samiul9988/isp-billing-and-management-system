<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\CreditRecharge;
use App\Models\Customer;
use App\Models\GraceRecharge;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function generate(): View
    {
        $customers = Customer::with('package:id,name')
            ->whereIn('status', ['active', 'expired'])
            ->orderBy('fullname')
            ->get();

        return view('billing.generate', compact('customers'));
    }

    public function processGenerate(Request $request): RedirectResponse
    {
        $request->validate([
            'month' => ['required', 'string'],
            'customer_ids' => ['nullable', 'array'],
            'customer_ids.*' => ['exists:customers,id'],
        ]);

        $customerIds = $request->customer_ids
            ? Customer::whereIn('id', $request->customer_ids)->pluck('id')->toArray()
            : Customer::whereIn('status', ['active', 'expired'])->pluck('id');

        $month = $request->month;
        $billCount = 0;

        foreach ($customerIds as $customerId) {
            $customer = Customer::find($customerId);
            if (! $customer) {
                continue;
            }

            $existingBill = Bill::where('customer_id', $customerId)
                ->where('month', $month)
                ->exists();

            if ($existingBill) {
                continue;
            }

            $amount = $customer->amount ?: ($customer->package?->price ?? 0);
            $vat = $customer->package?->vat ?? 0;
            $totalAmount = $amount + $vat;

            Bill::create([
                'customer_id' => $customerId,
                'invoice_no' => 'INV-'.$month.'-'.$customerId.'-'.rand(100, 999),
                'month' => $month,
                'package_amount' => $amount,
                'vat' => $vat,
                'discount' => 0,
                'total_amount' => $totalAmount,
                'paid_amount' => 0,
                'due_amount' => $totalAmount,
                'billing_date' => now(),
                'due_date' => now()->addDays(7),
                'payment_status' => 'unpaid',
                'type' => 'monthly',
            ]);

            $billCount++;
        }

        return redirect()->route('billing.due')->with('success', "{$billCount} bills generated for {$month}.");
    }

    public function due(Request $request): View
    {
        $bills = Bill::with('customer:id,fullname,username,phone')
            ->where('payment_status', 'unpaid')
            ->when($request->search, function ($q, $s) {
                $q->whereHas('customer', fn ($cq) => $cq->where('fullname', 'like', "%{$s}%")
                    ->orWhere('username', 'like', "%{$s}%"));
            })
            ->latest()
            ->paginate(15);

        $totalDue = Bill::where('payment_status', 'unpaid')->sum('due_amount');

        return view('billing.due', compact('bills', 'totalDue'));
    }

    public function paid(Request $request): View
    {
        $payments = Payment::with('customer:id,fullname,username', 'paymentMethod:id,name')
            ->when($request->search, function ($q, $s) {
                $q->whereHas('customer', fn ($cq) => $cq->where('fullname', 'like', "%{$s}%")
                    ->orWhere('username', 'like', "%{$s}%"));
            })
            ->latest()
            ->paginate(15);

        return view('billing.paid', compact('payments'));
    }

    public function history(Request $request): View
    {
        $bills = Bill::with('customer:id,fullname,username')
            ->when($request->search, function ($q, $s) {
                $q->where('invoice_no', 'like', "%{$s}%")
                    ->orWhereHas('customer', fn ($cq) => $cq->where('fullname', 'like', "%{$s}%"));
            })
            ->when($request->month, fn ($q, $m) => $q->where('month', $m))
            ->latest()
            ->paginate(15);

        return view('billing.history', compact('bills'));
    }

    public function bulkRecharge(): View
    {
        $customers = Customer::with('package:id,name,price')
            ->where('status', 'active')
            ->orderBy('fullname')
            ->get();

        return view('billing.bulk-recharge', compact('customers'));
    }

    public function processBulkRecharge(Request $request): RedirectResponse
    {
        $request->validate([
            'customer_ids' => ['required', 'array'],
            'customer_ids.*' => ['exists:customers,id'],
            'month' => ['required', 'string'],
            'payment_method_id' => ['required', 'exists:payment_methods,id'],
        ]);

        $rechargeCount = 0;

        foreach ($request->customer_ids as $customerId) {
            $customer = Customer::find($customerId);
            if (! $customer) {
                continue;
            }

            $amount = $customer->amount ?: ($customer->package?->price ?? 0);
            $vat = $customer->package?->vat ?? 0;
            $totalAmount = $amount + $vat;

            $existingBill = Bill::where('customer_id', $customerId)
                ->where('month', $request->month)
                ->where('payment_status', 'unpaid')
                ->first();

            if ($existingBill) {
                $existingBill->update([
                    'paid_amount' => $totalAmount,
                    'due_amount' => 0,
                    'payment_status' => 'paid',
                ]);

                Payment::create([
                    'customer_id' => $customerId,
                    'bill_id' => $existingBill->id,
                    'payment_method_id' => $request->payment_method_id,
                    'collected_by' => auth()->id(),
                    'invoice_no' => $existingBill->invoice_no,
                    'amount' => $totalAmount,
                    'discount' => 0,
                    'collection_date' => now(),
                    'month' => $request->month,
                    'type' => 'monthly',
                    'status' => 'completed',
                ]);
            } else {
                $bill = Bill::create([
                    'customer_id' => $customerId,
                    'invoice_no' => 'REC-'.$request->month.'-'.$customerId.'-'.rand(100, 999),
                    'month' => $request->month,
                    'package_amount' => $amount,
                    'vat' => $vat,
                    'discount' => 0,
                    'total_amount' => $totalAmount,
                    'paid_amount' => $totalAmount,
                    'due_amount' => 0,
                    'billing_date' => now(),
                    'due_date' => now()->addDays(7),
                    'payment_status' => 'paid',
                    'type' => 'monthly',
                ]);

                Payment::create([
                    'customer_id' => $customerId,
                    'bill_id' => $bill->id,
                    'payment_method_id' => $request->payment_method_id,
                    'collected_by' => auth()->id(),
                    'invoice_no' => $bill->invoice_no,
                    'amount' => $totalAmount,
                    'discount' => 0,
                    'collection_date' => now(),
                    'month' => $request->month,
                    'type' => 'monthly',
                    'status' => 'completed',
                ]);
            }

            $expiryDate = now()->addDays($customer->package?->validity_days ?? 30);
            $customer->update([
                'status' => 'active',
                'expires_at' => $expiryDate,
            ]);

            $rechargeCount++;
        }

        return redirect()->route('billing.bulk-recharge')->with('success', "{$rechargeCount} customers recharged successfully.");
    }

    public function creditRechargeList(Request $request): View
    {
        $creditRecharges = CreditRecharge::with('customer:id,fullname,username')
            ->when($request->search, function ($q, $s) {
                $q->whereHas('customer', fn ($cq) => $cq->where('fullname', 'like', "%{$s}%"));
            })
            ->latest()
            ->paginate(15);

        return view('billing.credit-recharge', compact('creditRecharges'));
    }

    public function addCreditRecharge(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'type' => ['required', 'string', 'in:credit,debit'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        CreditRecharge::create($validated);

        return redirect()->route('billing.credit-recharge')->with('success', 'Credit recharge added.');
    }

    public function graceRechargeLogs(Request $request): View
    {
        $graceRecharges = GraceRecharge::with('customer:id,fullname,username')
            ->when($request->search, function ($q, $s) {
                $q->whereHas('customer', fn ($cq) => $cq->where('fullname', 'like', "%{$s}%"));
            })
            ->latest()
            ->paginate(15);

        return view('billing.grace-recharge-logs', compact('graceRecharges'));
    }

    public function collectPayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'bill_id' => ['nullable', 'exists:bills,id'],
            'payment_method_id' => ['required', 'exists:payment_methods,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'month' => ['required', 'string'],
            'collection_date' => ['required', 'date'],
            'type' => ['required', 'string'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['collected_by'] = auth()->id();
        $validated['invoice_no'] = 'PAY-'.now()->format('Ymd').'-'.rand(1000, 9999);

        $payment = Payment::create($validated);

        if ($payment->bill_id) {
            $bill = Bill::find($payment->bill_id);
            if ($bill) {
                $newPaid = $bill->paid_amount + $payment->amount;
                $newDue = max(0, $bill->total_amount - $newPaid);
                $bill->update([
                    'paid_amount' => $newPaid,
                    'due_amount' => $newDue,
                    'payment_status' => $newDue <= 0 ? 'paid' : 'partial',
                ]);
            }
        }

        return redirect()->route('billing.paid')->with('success', 'Payment collected successfully.');
    }
}
