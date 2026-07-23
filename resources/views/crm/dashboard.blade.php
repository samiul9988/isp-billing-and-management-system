@extends('layouts.app')

@section('title', 'CRM Dashboard - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="crmDashboard">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">CRM Dashboard</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Overview of sales pipeline and lead performance</p>
        </div>
        <div class="flex items-center gap-2">
            <select class="input w-32 text-sm">
                <option>This Month</option>
                <option>Last Month</option>
                <option>This Quarter</option>
                <option>This Year</option>
            </select>
            <a href="{{ route('crm.leads.create') }}" class="btn-primary btn-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Add Lead
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="stat-card group cursor-pointer">
            <div class="stat-icon bg-gradient-to-br from-blue-500 to-blue-600 shadow-lg shadow-blue-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <p class="stat-value">{{ $totalLeads ?? 0 }}</p>
                    <span class="badge-success text-xs">+{{ $leadGrowth ?? '0' }}%</span>
                </div>
                <p class="stat-label">Total Leads</p>
            </div>
        </div>

        <div class="stat-card group cursor-pointer">
            <div class="stat-icon bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-lg shadow-emerald-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <p class="stat-value">{{ $leadsWon ?? 0 }}</p>
                </div>
                <p class="stat-label">Leads Won</p>
            </div>
        </div>

        <div class="stat-card group cursor-pointer">
            <div class="stat-icon bg-gradient-to-br from-red-500 to-rose-600 shadow-lg shadow-red-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <p class="stat-value">{{ $leadsLost ?? 0 }}</p>
                </div>
                <p class="stat-label">Leads Lost</p>
            </div>
        </div>

        <div class="stat-card group cursor-pointer">
            <div class="stat-icon bg-gradient-to-br from-violet-500 to-purple-600 shadow-lg shadow-violet-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <p class="stat-value">{{ $conversionRate ?? '0' }}%</p>
                </div>
                <p class="stat-label">Conversion Rate</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Monthly Leads</h3>
            </div>
            <div class="card-body">
                <div class="h-72">
                    <canvas id="monthlyLeadsChart"></canvas>
                </div>
            </div>
        </div>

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
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Deal Pipeline</h3>
                </div>
                <div class="card-body space-y-4">
                    @forelse($dealStages ?? [] as $stage)
                    <div class="flex items-center gap-4">
                        <span class="w-3 h-3 rounded-full flex-shrink-0" style="background-color: {{ $stage->color ?? '#6366f1' }}"></span>
                        <span class="w-28 text-sm font-medium text-slate-700 dark:text-slate-300 flex-shrink-0">{{ $stage->name }}</span>
                        <div class="flex-1 h-3 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all" style="width: {{ isset($stage->deals_count, $pipelineMax) && $pipelineMax > 0 ? round(($stage->deals_count / $pipelineMax) * 100) : 0 }}%; background-color: {{ $stage->color ?? '#6366f1' }}"></div>
                        </div>
                        <span class="text-sm font-semibold text-slate-600 dark:text-slate-400 w-10 text-right">{{ $stage->deals_count ?? 0 }}</span>
                    </div>
                    @empty
                    <p class="text-sm text-slate-500 text-center py-6">No deal stages defined yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Upcoming Close Dates</h3>
                </div>
                <div class="card-body space-y-3">
                    @forelse($upcomingDeals ?? [] as $deal)
                    <div class="flex items-center justify-between">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-slate-800 dark:text-slate-200 truncate">{{ $deal->title }}</p>
                            <p class="text-xs text-slate-500">{{ $deal->expected_close_date?->format('M d, Y') ?? 'N/A' }}</p>
                        </div>
                        <span class="text-sm font-semibold text-success-600">${{ number_format($deal->value ?? 0, 2) }}</span>
                    </div>
                    @empty
                    <p class="text-sm text-slate-500 text-center py-6">No upcoming deadlines.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Recent Leads</h3>
            <a href="{{ route('crm.leads.index') }}" class="text-xs font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400">View All</a>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Source</th>
                        <th>Service Interest</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentLeads ?? [] as $lead)
                    <tr>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $lead->full_name }}</td>
                        <td>{{ $lead->phone }}</td>
                        <td><span class="badge-slate">{{ $lead->source ?? 'N/A' }}</span></td>
                        <td>{{ $lead->service_interest ?? 'N/A' }}</td>
                        <td>
                            @if($lead->priority === 'high')
                                <span class="badge-danger">High</span>
                            @elseif($lead->priority === 'medium')
                                <span class="badge-warning">Medium</span>
                            @else
                                <span class="badge-slate">Low</span>
                            @endif
                        </td>
                        <td>
                            @if($lead->status === 'new')
                                <span class="badge-primary">New</span>
                            @elseif($lead->status === 'contacted')
                                <span class="badge-warning">Contacted</span>
                            @elseif($lead->status === 'qualified')
                                <span class="badge-success">Qualified</span>
                            @elseif($lead->status === 'won')
                                <span class="badge-success">Won</span>
                            @elseif($lead->status === 'lost')
                                <span class="badge-danger">Lost</span>
                            @else
                                <span class="badge-slate">{{ ucfirst($lead->status) }}</span>
                            @endif
                        </td>
                        <td class="text-xs text-slate-500">{{ $lead->created_at?->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-slate-500">No leads found.</td>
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
        Alpine.data('crmDashboard', () => ({
            init() {
                this.initMonthlyLeadsChart();
                this.initLeadsBySourceChart();
            },

            initMonthlyLeadsChart() {
                const ctx = document.getElementById('monthlyLeadsChart');
                if (!ctx) return;
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [{
                            label: 'Leads',
                            data: {{ json_encode($monthlyLeads ?? []) }},
                            fill: true,
                            backgroundColor: 'rgba(99, 102, 241, 0.08)',
                            borderColor: 'rgb(99, 102, 241)',
                            borderWidth: 2,
                            tension: 0.4,
                            pointRadius: 0,
                            pointHoverRadius: 5,
                            pointBackgroundColor: 'rgb(99, 102, 241)',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { intersect: false, mode: 'index' },
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                            y: { grid: { color: 'rgba(226, 232, 240, 0.8)' }, ticks: { color: '#94a3b8', font: { size: 11 } } }
                        }
                    }
                });
            },

            initLeadsBySourceChart() {
                const ctx = document.getElementById('leadsBySourceChart');
                if (!ctx) return;
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: {!! json_encode($leadSources->keys() ?? []) !!},
                        datasets: [{
                            data: {!! json_encode($leadSources->values() ?? []) !!},
                            backgroundColor: ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#64748b'],
                            borderWidth: 0,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '65%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { usePointStyle: true, padding: 16, color: '#94a3b8', font: { size: 11 } }
                            }
                        }
                    }
                });
            }
        }));
    });
</script>
@endpush
