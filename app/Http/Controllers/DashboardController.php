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
        $monthNums = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];

        if ($driver === 'sqlite') {
            $revenueByMonth = Payment::select(
                DB::raw("strftime('%m', collection_date) as month_num"),
                DB::raw('SUM(amount) as total')
            )
                ->whereRaw("strftime('%Y', collection_date) = ?", [(string) $year])
                ->groupBy('month_num')
                ->orderBy('month_num')
                ->pluck('total', 'month_num')
                ->toArray();
        } else {
            $revenueByMonth = Payment::select(
                DB::raw("DATE_FORMAT(collection_date, '%b') as month"),
                DB::raw('SUM(amount) as total')
            )
                ->whereYear('collection_date', $year)
                ->groupBy('month')
                ->orderBy(DB::raw("STR_TO_DATE(CONCAT('01-', month, '-{$year}'), '%d-%b-%Y')"))
                ->pluck('total', 'month')
                ->toArray();
        }

        $formattedRevenue = [];
        foreach ($monthNums as $i => $m) {
            if ($driver === 'sqlite') {
                $formattedRevenue[] = (float) ($revenueByMonth[$m] ?? 0);
            } else {
                $formattedRevenue[] = (float) ($revenueByMonth[$allMonths[$i]] ?? 0);
            }
        }

        if ($driver === 'sqlite') {
            $customerGrowth = Customer::select(
                DB::raw("strftime('%m', created_at) as month_num"),
                DB::raw('COUNT(*) as count')
            )
                ->whereRaw("strftime('%Y', created_at) = ?", [(string) $year])
                ->groupBy('month_num')
                ->orderBy('month_num')
                ->pluck('count', 'month_num')
                ->toArray();

            $formattedGrowth = [];
            foreach ($monthNums as $m) {
                $formattedGrowth[] = (int) ($customerGrowth[$m] ?? 0);
            }
        } else {
            $customerGrowth = Customer::select(
                DB::raw("DATE_FORMAT(created_at, '%b') as month"),
                DB::raw('COUNT(*) as count')
            )
                ->whereYear('created_at', $year)
                ->groupBy('month')
                ->orderBy(DB::raw("STR_TO_DATE(CONCAT('01-', month, '-{$year}'), '%d-%b-%Y')"))
                ->pluck('count', 'month')
                ->toArray();

            $formattedGrowth = [];
            foreach ($allMonths as $m) {
                $formattedGrowth[] = (int) ($customerGrowth[$m] ?? 0);
            }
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
