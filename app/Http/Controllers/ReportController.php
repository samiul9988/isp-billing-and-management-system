<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function financial(Request $request): View
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $revenue = Payment::whereYear('collection_date', $year)
            ->when($month, fn ($q) => $q->whereMonth('collection_date', $month))
            ->sum('amount');

        $collections = Payment::whereYear('collection_date', $year)
            ->when($month, fn ($q) => $q->whereMonth('collection_date', $month))
            ->with('customer:id,fullname,username')
            ->latest()
            ->paginate(25);

        return view('reports.financial', compact('revenue', 'collections', 'year', 'month'));
    }

    public function customer(Request $request): View
    {
        $customers = Customer::withCount(['payments', 'bills'])
            ->withSum('payments', 'amount')
            ->when($request->search, fn ($q, $s) => $q->where(function ($q) use ($s) {
                $q->where('fullname', 'like', "%{$s}%")
                    ->orWhere('username', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%");
            }))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(25);

        return view('reports.customer', compact('customers'));
    }

    public function billing(Request $request): View
    {
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $bills = Bill::with('customer:id,fullname,username')
            ->whereYear('billing_date', $year)
            ->when($month, fn ($q) => $q->whereMonth('billing_date', $month))
            ->when($request->status, fn ($q, $s) => $q->where('payment_status', $s))
            ->latest()
            ->paginate(25);

        $totalBilled = Bill::whereYear('billing_date', $year)
            ->when($month, fn ($q) => $q->whereMonth('billing_date', $month))
            ->sum('total_amount');

        $totalCollected = Bill::whereYear('billing_date', $year)
            ->when($month, fn ($q) => $q->whereMonth('billing_date', $month))
            ->sum('paid_amount');

        $totalDue = Bill::whereYear('billing_date', $year)
            ->when($month, fn ($q) => $q->whereMonth('billing_date', $month))
            ->sum('due_amount');

        return view('reports.billing', compact('bills', 'year', 'month', 'totalBilled', 'totalCollected', 'totalDue'));
    }

    public function network(Request $request): View
    {
        $networkData = Customer::with(['pop:id,name', 'area:id,name', 'package:id,name'])
            ->when($request->pop_id, fn ($q, $id) => $q->where('pop_id', $id))
            ->groupBy('pop_id', 'area_id', 'package_id')
            ->selectRaw('pop_id, area_id, package_id, COUNT(*) as count')
            ->get();

        return view('reports.network', compact('networkData'));
    }

    public function export(string $type, Request $request): StreamedResponse
    {
        $fileName = $type.'_report_'.now()->format('Y-m-d').'.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
        ];

        $callback = function () use ($type, $request) {
            $file = fopen('php://output', 'w');

            match ($type) {
                'financial' => $this->exportFinancial($file, $request),
                'customer' => $this->exportCustomer($file, $request),
                'billing' => $this->exportBilling($file, $request),
                'network' => $this->exportNetwork($file, $request),
                default => fputcsv($file, ['No data available']),
            };

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportFinancial($file, Request $request): void
    {
        fputcsv($file, ['Date', 'Customer', 'Amount', 'Method', 'Status']);

        Payment::with('customer:id,fullname,username', 'paymentMethod:id,name')
            ->when($request->year, fn ($q) => $q->whereYear('collection_date', $request->year))
            ->latest()
            ->chunk(200, function ($payments) use ($file) {
                foreach ($payments as $payment) {
                    fputcsv($file, [
                        $payment->collection_date?->format('Y-m-d'),
                        $payment->customer?->fullname,
                        $payment->amount,
                        $payment->paymentMethod?->name,
                        $payment->status,
                    ]);
                }
            });
    }

    private function exportCustomer($file, Request $request): void
    {
        fputcsv($file, ['Name', 'Username', 'Phone', 'Email', 'Package', 'Status', 'Balance', 'Connected At']);

        Customer::with('package:id,name')
            ->when($request->search, fn ($q, $s) => $q->where('fullname', 'like', "%{$s}%"))
            ->chunk(200, function ($customers) use ($file) {
                foreach ($customers as $customer) {
                    fputcsv($file, [
                        $customer->fullname,
                        $customer->username,
                        $customer->phone,
                        $customer->email,
                        $customer->package?->name,
                        $customer->status,
                        $customer->amount,
                        $customer->connected_at?->format('Y-m-d'),
                    ]);
                }
            });
    }

    private function exportBilling($file, Request $request): void
    {
        fputcsv($file, ['Invoice No', 'Customer', 'Month', 'Total', 'Paid', 'Due', 'Status', 'Date']);

        Bill::with('customer:id,fullname,username')
            ->when($request->year, fn ($q) => $q->whereYear('billing_date', $request->year))
            ->when($request->month, fn ($q) => $q->whereMonth('billing_date', $request->month))
            ->latest()
            ->chunk(200, function ($bills) use ($file) {
                foreach ($bills as $bill) {
                    fputcsv($file, [
                        $bill->invoice_no,
                        $bill->customer?->fullname,
                        $bill->month,
                        $bill->total_amount,
                        $bill->paid_amount,
                        $bill->due_amount,
                        $bill->payment_status,
                        $bill->created_at?->format('Y-m-d'),
                    ]);
                }
            });
    }

    private function exportNetwork($file, Request $request): void
    {
        fputcsv($file, ['Name', 'Username', 'POP', 'Area', 'Package', 'Status', 'Expires At']);

        Customer::with(['pop:id,name', 'area:id,name', 'package:id,name'])
            ->when($request->pop_id, fn ($q, $id) => $q->where('pop_id', $id))
            ->chunk(200, function ($customers) use ($file) {
                foreach ($customers as $customer) {
                    fputcsv($file, [
                        $customer->fullname,
                        $customer->username,
                        $customer->pop?->name,
                        $customer->area?->name,
                        $customer->package?->name,
                        $customer->status,
                        $customer->expires_at?->format('Y-m-d'),
                    ]);
                }
            });
    }
}
