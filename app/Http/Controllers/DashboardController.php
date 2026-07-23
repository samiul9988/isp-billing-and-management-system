<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalCustomers = Customer::count();
        $activeCustomers = Customer::where('status', 'active')->count();
        $expiredCustomers = Customer::where('status', 'expired')->count();
        $totalRevenue = Payment::sum('amount');

        $recentCustomers = Customer::with('package')->latest()->take(10)->get();

        $recentPayments = Payment::with('customer:id,fullname,username')->latest()->take(10)->get();

        $driver = DB::connection()->getDriverName();
        $year = now()->year;
        $allMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        $revenueByMonth = Payment::select(
            DB::raw("DATE_FORMAT(collection_date, '%b') as month"),
            DB::raw('SUM(amount) as total')
        )
            ->whereYear('collection_date', $year)
            ->groupBy(DB::raw("DATE_FORMAT(collection_date, '%b')"))
            ->orderBy(DB::raw("MIN(collection_date)"))
            ->pluck('total', 'month')
            ->toArray();

        $formattedRevenue = [];
        foreach ($allMonths as $m) {
            $formattedRevenue[] = (float) ($revenueByMonth[$m] ?? 0);
        }

        $customerGrowth = Customer::select(
            DB::raw("DATE_FORMAT(created_at, '%b') as month"),
            DB::raw('COUNT(*) as count')
        )
            ->whereYear('created_at', $year)
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%b')"))
            ->orderBy(DB::raw("MIN(created_at)"))
            ->pluck('count', 'month')
            ->toArray();

        $formattedGrowth = [];
        foreach ($allMonths as $m) {
            $formattedGrowth[] = (int) ($customerGrowth[$m] ?? 0);
        }

        $packageDistribution = Customer::select('package_id', DB::raw('COUNT(*) as count'))
            ->with('package:id,name')
            ->groupBy('package_id')
            ->get()
            ->map(fn ($item) => [
                'label' => $item->package?->name ?? 'No Package',
                'count' => $item->count,
            ]);

        return view('dashboard', compact(
            'totalCustomers',
            'activeCustomers',
            'expiredCustomers',
            'totalRevenue',
            'recentCustomers',
            'recentPayments',
            'formattedRevenue',
            'formattedGrowth',
            'packageDistribution'
        ));
    }
}
