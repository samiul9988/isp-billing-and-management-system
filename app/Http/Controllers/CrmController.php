<?php

namespace App\Http\Controllers;

use App\Enums\DealStatus;
use App\Enums\LeadStatus;
use App\Models\Customer;
use App\Models\Deal;
use App\Models\DealStage;
use App\Models\Lead;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CrmController extends Controller
{
    public function dashboard()
    {
        $leadStatusCounts = [];
        foreach (LeadStatus::cases() as $status) {
            $leadStatusCounts[$status->value] = Lead::where('status', $status->value)->count();
        }

        $leadCountsBySource = Lead::select('source', DB::raw('count(*) as count'))
            ->whereNotNull('source')
            ->groupBy('source')
            ->orderByDesc('count')
            ->get()
            ->pluck('count', 'source')
            ->toArray();

        $dealStatusCounts = [];
        foreach (DealStatus::cases() as $status) {
            $dealStatusCounts[$status->value] = Deal::where('status', $status->value)->count();
        }

        $dealPipeline = DealStage::withCount(['deals' => function ($q) {
            $q->where('status', DealStatus::Open->value);
        }])
            ->orderBy('order')
            ->get();

        $totalPipelineValue = Deal::where('status', DealStatus::Open->value)->sum('value');
        $wonDealsValue = Deal::where('status', DealStatus::Won->value)->sum('value');

        $totalLeads = Lead::count();
        $wonLeads = Lead::where('status', LeadStatus::Won->value)->count();
        $conversionRate = $totalLeads > 0 ? round(($wonLeads / $totalLeads) * 100, 2) : 0;

        $totalCustomers = Customer::count();
        $activeCustomers = Customer::where('status', 'active')->count();
        $totalRevenue = Payment::sum('amount');
        $currentMonthRevenue = Payment::whereMonth('collection_date', now()->month)
            ->whereYear('collection_date', now()->year)
            ->sum('amount');

        $recentLeads = Lead::with('assignedTo')->latest()->limit(10)->get();
        $recentDeals = Deal::with(['lead', 'dealStage', 'assignedTo'])->latest()->limit(10)->get();

        $monthlyRevenue = Payment::select(
            DB::raw('YEAR(collection_date) as year'),
            DB::raw('MONTH(collection_date) as month'),
            DB::raw('SUM(amount) as total')
        )
            ->whereDate('collection_date', '>=', now()->subMonths(12))
            ->groupBy(DB::raw('YEAR(collection_date)'), DB::raw('MONTH(collection_date)'))
            ->orderBy(DB::raw('YEAR(collection_date)'))
            ->orderBy(DB::raw('MONTH(collection_date)'))
            ->get();

        $dealStages = DealStage::withCount(['deals' => fn ($q) => $q->where('status', 'open')])
            ->orderBy('order')
            ->get();
        $pipelineMax = $dealStages->max('deals_count') ?: 1;
        $upcomingDeals = Deal::with(['lead:id,full_name', 'dealStage:id,name'])
            ->where('status', 'open')
            ->orderBy('expected_close_date')
            ->limit(5)
            ->get();
        $monthlyLeads = Lead::select(DB::raw('MONTH(created_at) as month'), DB::raw('count(*) as count'))
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy(DB::raw('MONTH(created_at)'))
            ->pluck('count', 'month')
            ->toArray();
        $formattedMonthlyLeads = array_fill(0, 12, 0);
        foreach ($monthlyLeads as $m => $c) {
            $formattedMonthlyLeads[(int)$m - 1] = $c;
        }
        $monthlyLeads = $formattedMonthlyLeads;
        $leadSources = collect($leadCountsBySource);
        $leadGrowth = $conversionRate;
        $leadsWon = $leadStatusCounts['won'] ?? 0;
        $leadsLost = $leadStatusCounts['lost'] ?? 0;

        return view('crm.dashboard', compact(
            'leadStatusCounts',
            'leadCountsBySource',
            'dealStatusCounts',
            'dealPipeline',
            'totalPipelineValue',
            'wonDealsValue',
            'totalLeads',
            'wonLeads',
            'conversionRate',
            'totalCustomers',
            'activeCustomers',
            'totalRevenue',
            'currentMonthRevenue',
            'recentLeads',
            'recentDeals',
            'monthlyRevenue',
            'dealStages',
            'pipelineMax',
            'upcomingDeals',
            'monthlyLeads',
            'leadSources',
            'leadGrowth',
            'leadsWon',
            'leadsLost'
        ));
    }

    public function reports(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());

        $leadsByStatus = Lead::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        $dealsByStatus = Deal::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        $dealsByStage = Deal::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->select('deal_stage_id', DB::raw('count(*) as count'))
            ->groupBy('deal_stage_id')
            ->with('dealStage')
            ->get();

        $totalNewLeads = Lead::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])->count();
        $totalConvertedLeads = Lead::whereBetween('updated_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('status', LeadStatus::Won->value)
            ->count();

        $revenueByMonth = Payment::whereBetween('collection_date', [$startDate, $endDate])
            ->select(
                DB::raw('MONTH(collection_date) as month'),
                DB::raw('YEAR(collection_date) as year'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy(DB::raw('YEAR(collection_date)'), DB::raw('MONTH(collection_date)'))
            ->orderBy(DB::raw('YEAR(collection_date)'))
            ->orderBy(DB::raw('MONTH(collection_date)'))
            ->get();

        $sourceChartLabels = Lead::whereNotNull('source')->distinct()->pluck('source')->toArray();
        $sourceChartData = Lead::select('source', DB::raw('count(*) as count'))
            ->whereNotNull('source')
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->groupBy('source')
            ->pluck('count', 'source')
            ->toArray();
        $conversionRate = $totalNewLeads > 0 ? round(($totalConvertedLeads / $totalNewLeads) * 100) : 0;
        $conversionMetrics = [['label' => 'Conversion Rate', 'value' => $conversionRate . '%']];
        $dealStageChartLabels = \App\Models\DealStage::orderBy('order')->pluck('name')->toArray();
        $dealStageChartData = \App\Models\DealStage::orderBy('order')->pluck('id')->toArray();
        $dealStageChartColors = ['#3b82f6', '#22c55e', '#f59e0b', '#ef4444', '#8b5cf6'];
        $totalDealValue = Deal::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])->sum('value');
        $totalLeads = $totalNewLeads;
        $sources = $sourceChartLabels;
        $avgCloseTime = 0;

        return view('crm.reports', compact(
            'startDate',
            'endDate',
            'leadsByStatus',
            'dealsByStatus',
            'dealsByStage',
            'totalNewLeads',
            'totalConvertedLeads',
            'revenueByMonth',
            'sourceChartLabels',
            'sourceChartData',
            'conversionMetrics',
            'conversionRate',
            'dealStageChartData',
            'dealStageChartLabels',
            'dealStageChartColors',
            'totalDealValue',
            'totalLeads',
            'sources',
            'avgCloseTime'
        ));
    }
}
