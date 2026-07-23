@extends('layouts.app')

@section('title', 'Dashboard - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="dashboard">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
                Welcome back, <span class="text-primary-600 dark:text-primary-400">{{ explode(' ', Auth::user()->name ?? 'User')[0] }}!</span>
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                {{ \Carbon\Carbon::now()->format('l, F j, Y') }} &mdash; Here's what's happening today.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" class="btn-outline btn-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                Export
            </button>
            <button type="button" class="btn-primary btn-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Generate Report
            </button>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        {{-- Total Customers --}}
        <div class="stat-card group cursor-pointer">
            <div class="stat-icon bg-gradient-to-br from-blue-500 to-blue-600 shadow-lg shadow-blue-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <p class="stat-value">1,248</p>
                    <span class="badge-success text-xs">+12.5%</span>
                </div>
                <p class="stat-label">Total Customers</p>
            </div>
        </div>

        {{-- Active Customers --}}
        <div class="stat-card group cursor-pointer">
            <div class="stat-icon bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-lg shadow-emerald-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <p class="stat-value">1,102</p>
                    <span class="badge-success text-xs">+8.2%</span>
                </div>
                <p class="stat-label">Active Customers</p>
            </div>
        </div>

        {{-- Expired Customers --}}
        <div class="stat-card group cursor-pointer">
            <div class="stat-icon bg-gradient-to-br from-red-500 to-rose-600 shadow-lg shadow-red-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <p class="stat-value">146</p>
                    <span class="badge-danger text-xs">+3.8%</span>
                </div>
                <p class="stat-label">Expired Customers</p>
            </div>
        </div>

        {{-- Total Revenue --}}
        <div class="stat-card group cursor-pointer">
            <div class="stat-icon bg-gradient-to-br from-violet-500 to-purple-600 shadow-lg shadow-violet-500/25">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <p class="stat-value">$48,295</p>
                    <span class="badge-success text-xs">+22.4%</span>
                </div>
                <p class="stat-label">Total Revenue (Monthly)</p>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="card overflow-hidden">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Quick Actions</h3>
        </div>
        <div class="card-body">
            <div class="flex flex-wrap gap-3">
                <button class="btn-primary btn-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Add Customer
                </button>
                <button class="btn-secondary btn-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    Generate Invoice
                </button>
                <button class="btn-secondary btn-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Record Payment
                </button>
                <button class="btn-outline btn-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182"/></svg>
                    Bulk Recharge
                </button>
                <button class="btn-outline btn-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    Create Ticket
                </button>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        {{-- Revenue Chart --}}
        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Revenue Overview</h3>
                <div class="flex items-center gap-1 text-xs">
                    <button class="px-3 py-1 rounded-lg bg-primary-50 text-primary-600 font-medium dark:bg-primary-900/30 dark:text-primary-400">Monthly</button>
                    <button class="px-3 py-1 rounded-lg text-slate-500 hover:bg-slate-50 dark:text-slate-400 dark:hover:bg-slate-700/50 transition-colors">Weekly</button>
                </div>
            </div>
            <div class="card-body">
                <div class="h-72 flex items-center justify-center">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Customer Growth Chart --}}
        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Customer Growth</h3>
                <div class="flex items-center gap-1 text-xs">
                    <button class="px-3 py-1 rounded-lg bg-primary-50 text-primary-600 font-medium dark:bg-primary-900/30 dark:text-primary-400">Monthly</button>
                    <button class="px-3 py-1 rounded-lg text-slate-500 hover:bg-slate-50 dark:text-slate-400 dark:hover:bg-slate-700/50 transition-colors">Weekly</button>
                </div>
            </div>
            <div class="card-body">
                <div class="h-72 flex items-center justify-center">
                    <canvas id="customerChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Tables Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        {{-- Recent Customers --}}
        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Recent Customers</h3>
                <a href="#" class="text-xs font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400">View All</a>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Package</th>
                            <th>Status</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white text-xs font-bold">JD</div>
                                    <div>
                                        <p class="font-medium text-slate-800 dark:text-slate-200">John Doe</p>
                                        <p class="text-xs text-slate-500">johndoe@example.com</p>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-primary">Premium 50Mbps</span></td>
                            <td><span class="badge-success">Active</span></td>
                            <td class="text-xs text-slate-500">Jul 20, 2026</td>
                        </tr>
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-white text-xs font-bold">SR</div>
                                    <div>
                                        <p class="font-medium text-slate-800 dark:text-slate-200">Sarah Rahman</p>
                                        <p class="text-xs text-slate-500">sarah@example.com</p>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-warning">Basic 20Mbps</span></td>
                            <td><span class="badge-success">Active</span></td>
                            <td class="text-xs text-slate-500">Jul 19, 2026</td>
                        </tr>
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-violet-400 to-violet-600 flex items-center justify-center text-white text-xs font-bold">AK</div>
                                    <div>
                                        <p class="font-medium text-slate-800 dark:text-slate-200">Amit Kumar</p>
                                        <p class="text-xs text-slate-500">amit@example.com</p>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-primary">Premium 100Mbps</span></td>
                            <td><span class="badge-danger">Expired</span></td>
                            <td class="text-xs text-slate-500">Jul 15, 2026</td>
                        </tr>
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center text-white text-xs font-bold">FH</div>
                                    <div>
                                        <p class="font-medium text-slate-800 dark:text-slate-200">Fatima Hasan</p>
                                        <p class="text-xs text-slate-500">fatima@example.com</p>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-slate">Standard 30Mbps</span></td>
                            <td><span class="badge-success">Active</span></td>
                            <td class="text-xs text-slate-500">Jul 12, 2026</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Recent Payments --}}
        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Recent Payments</h3>
                <a href="#" class="text-xs font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400">View All</a>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="font-medium text-slate-800 dark:text-slate-200">John Doe</td>
                            <td><span class="font-semibold text-success-600">$49.99</span></td>
                            <td><span class="badge-slate">bKash</span></td>
                            <td class="text-xs text-slate-500">Jul 23, 2026</td>
                        </tr>
                        <tr>
                            <td class="font-medium text-slate-800 dark:text-slate-200">Sarah Rahman</td>
                            <td><span class="font-semibold text-success-600">$29.99</span></td>
                            <td><span class="badge-slate">Nagad</span></td>
                            <td class="text-xs text-slate-500">Jul 22, 2026</td>
                        </tr>
                        <tr>
                            <td class="font-medium text-slate-800 dark:text-slate-200">Amit Kumar</td>
                            <td><span class="font-semibold text-danger-600">$79.99</span></td>
                            <td><span class="badge-slate">Bank Transfer</span></td>
                            <td class="text-xs text-slate-500">Jul 21, 2026</td>
                        </tr>
                        <tr>
                            <td class="font-medium text-slate-800 dark:text-slate-200">Fatima Hasan</td>
                            <td><span class="font-semibold text-success-600">$39.99</span></td>
                            <td><span class="badge-slate">Cash</span></td>
                            <td class="text-xs text-slate-500">Jul 20, 2026</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Package Distribution --}}
    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Package Distribution</h3>
        </div>
        <div class="card-body">
            <div class="h-64 flex items-center justify-center">
                <canvas id="packageChart"></canvas>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dashboard', () => ({
            init() {
                this.initRevenueChart();
                this.initCustomerChart();
                this.initPackageChart();
            },

            initRevenueChart() {
                const ctx = document.getElementById('revenueChart');
                if (!ctx) return;
                const isDark = document.documentElement.classList.contains('dark');
                new Chart(ctx, {
                    type: 'area',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [{
                            label: 'Revenue',
                            data: [28000, 32000, 35000, 38000, 42000, 45000, 48295, 0, 0, 0, 0, 0],
                            fill: true,
                            backgroundColor: 'rgba(99, 102, 241, 0.08)',
                            borderColor: 'rgb(99, 102, 241)',
                            borderWidth: 2,
                            tension: 0.4,
                            pointRadius: 0,
                            pointHoverRadius: 5,
                            pointBackgroundColor: 'rgb(99, 102, 241)',
                            pointHoverBackgroundColor: '#fff',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { intersect: false, mode: 'index' },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: document.documentElement.classList.contains('dark') ? '#1e293b' : '#0f172a',
                                titleColor: '#fff',
                                bodyColor: '#cbd5e1',
                                padding: 12,
                                cornerRadius: 8,
                                displayColors: false,
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: document.documentElement.classList.contains('dark') ? '#64748b' : '#94a3b8', font: { size: 11 } }
                            },
                            y: {
                                grid: { color: document.documentElement.classList.contains('dark') ? 'rgba(71, 85, 105, 0.3)' : 'rgba(226, 232, 240, 0.8)' },
                                ticks: { color: document.documentElement.classList.contains('dark') ? '#64748b' : '#94a3b8', font: { size: 11 }, callback: v => '$' + (v / 1000).toFixed(0) + 'k' }
                            }
                        }
                    }
                });
            },

            initCustomerChart() {
                const ctx = document.getElementById('customerChart');
                if (!ctx) return;
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                        datasets: [
                            {
                                label: 'New Customers',
                                data: [45, 52, 38, 55, 62, 48, 58],
                                backgroundColor: 'rgb(99, 102, 241)',
                                borderRadius: 8,
                                borderSkipped: false,
                            },
                            {
                                label: 'Churned',
                                data: [12, 8, 15, 10, 7, 14, 9],
                                backgroundColor: 'rgb(239, 68, 68)',
                                borderRadius: 8,
                                borderSkipped: false,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    padding: 20,
                                    color: document.documentElement.classList.contains('dark') ? '#94a3b8' : '#64748b',
                                    font: { size: 11 }
                                }
                            },
                            tooltip: {
                                backgroundColor: document.documentElement.classList.contains('dark') ? '#1e293b' : '#0f172a',
                                padding: 12,
                                cornerRadius: 8,
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: document.documentElement.classList.contains('dark') ? '#64748b' : '#94a3b8', font: { size: 11 } }
                            },
                            y: {
                                grid: { color: document.documentElement.classList.contains('dark') ? 'rgba(71, 85, 105, 0.3)' : 'rgba(226, 232, 240, 0.8)' },
                                ticks: { color: document.documentElement.classList.contains('dark') ? '#64748b' : '#94a3b8', font: { size: 11 } }
                            }
                        }
                    }
                });
            },

            initPackageChart() {
                const ctx = document.getElementById('packageChart');
                if (!ctx) return;
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Basic 20Mbps', 'Standard 30Mbps', 'Premium 50Mbps', 'Premium 100Mbps', 'Enterprise'],
                        datasets: [{
                            data: [320, 410, 280, 158, 80],
                            backgroundColor: [
                                'rgb(251, 191, 36)',
                                'rgb(148, 163, 184)',
                                'rgb(99, 102, 241)',
                                'rgb(16, 185, 129)',
                                'rgb(139, 92, 246)',
                            ],
                            borderWidth: 0,
                            hoverBorderWidth: 3,
                            hoverBorderColor: document.documentElement.classList.contains('dark') ? '#1e293b' : '#fff',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '65%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    padding: 16,
                                    color: document.documentElement.classList.contains('dark') ? '#94a3b8' : '#64748b',
                                    font: { size: 11 },
                                    generateLabels: function(chart) {
                                        const data = chart.data;
                                        return data.labels.map((label, i) => ({
                                            text: `${label} (${data.datasets[0].data[i]})`,
                                            fillStyle: data.datasets[0].backgroundColor[i],
                                            strokeStyle: data.datasets[0].backgroundColor[i],
                                            lineWidth: 0,
                                            hidden: false,
                                            index: i,
                                            pointStyle: 'circle',
                                            borderRadius: 4,
                                        }));
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: document.documentElement.classList.contains('dark') ? '#1e293b' : '#0f172a',
                                padding: 12,
                                cornerRadius: 8,
                            }
                        }
                    }
                });
            }
        }));
    });
</script>
@endpush
