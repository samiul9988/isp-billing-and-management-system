@extends('layouts.app')

@section('title', 'CRM Reports - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="crmReports">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">CRM Reports</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Analytics and performance reports</p>
        </div>
    </div>

    <form method="GET" action="{{ route('crm.reports') }}" class="card">
        <div class="card-body">
            <div class="flex flex-wrap items-end gap-4">
                <div>
                    <label class="label">From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="input text-sm">
                </div>
                <div>
                    <label class="label">To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="input text-sm">
                </div>
                <div>
                    <label class="label">Lead Source</label>
                    <select name="source" class="input text-sm">
                        <option value="">All Sources</option>
                        @foreach($sources ?? [] as $source)
                            <option value="{{ $source }}" {{ request('source') === $source ? 'selected' : '' }}>{{ $source }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Assigned To</label>
                    <select name="assigned_to" class="input text-sm">
                        <option value="">All Users</option>
                        @foreach($users ?? [] as $user)
                            <option value="{{ $user->id }}" {{ request('assigned_to') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn-primary btn-sm">Filter</button>
                    <a href="{{ route('crm.reports') }}" class="btn-outline btn-sm">Reset</a>
                </div>
            </div>
        </div>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-blue-500 to-blue-600 shadow-lg shadow-blue-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $conversionRate ?? '0' }}%</p>
                <p class="stat-label">Conversion Rate</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-lg shadow-emerald-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $totalLeads ?? 0 }}</p>
                <p class="stat-label">Total Leads</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-violet-500 to-purple-600 shadow-lg shadow-violet-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">${{ number_format($totalDealValue ?? 0, 2) }}</p>
                <p class="stat-label">Total Deal Value</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-gradient-to-br from-amber-500 to-orange-600 shadow-lg shadow-amber-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="stat-value">{{ $avgCloseTime ?? '0' }} days</p>
                <p class="stat-label">Avg. Close Time</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Leads by Source</h3>
            </div>
            <div class="card-body">
                <div class="h-72">
                    <canvas id="leadsBySourceChart"></canvas>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Deal Value by Stage</h3>
            </div>
            <div class="card-body">
                <div class="h-72">
                    <canvas id="dealValueByStageChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Leads by Status Summary</h3>
        </div>
        <div class="card-body">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($leadsByStatus ?? [] as $status)
                <div class="text-center p-4 rounded-xl bg-slate-50 dark:bg-slate-800">
                    <p class="text-2xl font-bold text-slate-800 dark:text-slate-200">{{ $status->count }}</p>
                    <p class="text-xs text-slate-500 mt-1 uppercase">{{ $status->status }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Lead Conversion Metrics</h3>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Source</th>
                        <th>Total Leads</th>
                        <th>Won</th>
                        <th>Lost</th>
                        <th>Conversion Rate</th>
                        <th>Avg. Deal Value</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($conversionMetrics ?? [] as $metric)
                    <tr>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $metric->source }}</td>
                        <td>{{ $metric->total }}</td>
                        <td><span class="badge-success">{{ $metric->won }}</span></td>
                        <td><span class="badge-danger">{{ $metric->lost }}</span></td>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-20 h-2 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full bg-primary-500" style="width: {{ $metric->conversion_rate }}%"></div>
                                </div>
                                <span class="text-xs text-slate-600">{{ $metric->conversion_rate }}%</span>
                            </div>
                        </td>
                        <td>${{ number_format($metric->avg_deal_value ?? 0, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-12 text-slate-500">No data available for the selected period.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('crmReports', () => ({
            init() {
                this.initLeadsBySourceChart();
                this.initDealValueByStageChart();
            },

            initLeadsBySourceChart() {
                const ctx = document.getElementById('leadsBySourceChart');
                if (!ctx) return;
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($sourceChartLabels ?? []) !!},
                        datasets: [{
                            label: 'Leads',
                            data: {!! json_encode($sourceChartData ?? []) !!},
                            backgroundColor: 'rgb(99, 102, 241)',
                            borderRadius: 8,
                            borderSkipped: false,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                            y: { grid: { color: 'rgba(226, 232, 240, 0.8)' }, ticks: { color: '#94a3b8', font: { size: 11 }, stepSize: 1 } }
                        }
                    }
                });
            },

            initDealValueByStageChart() {
                const ctx = document.getElementById('dealValueByStageChart');
                if (!ctx) return;
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($dealStageChartLabels ?? []) !!},
                        datasets: [{
                            label: 'Deal Value ($)',
                            data: {!! json_encode($dealStageChartData ?? []) !!},
                            backgroundColor: {!! json_encode($dealStageChartColors ?? ['#6366f1']) !!},
                            borderRadius: 8,
                            borderSkipped: false,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                            y: { grid: { color: 'rgba(226, 232, 240, 0.8)' }, ticks: { color: '#94a3b8', font: { size: 11 }, callback: v => '$' + v } }
                        }
                    }
                });
            }
        }));
    });
</script>
@endpush
