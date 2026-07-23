<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => { localStorage.setItem('darkMode', val); val ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark') }); darkMode || localStorage.getItem('darkMode') === null ? document.documentElement.classList.toggle('dark', window.matchMedia('(prefers-color-scheme: dark)').matches && localStorage.getItem('darkMode') === null) : document.documentElement.classList.toggle('dark', darkMode)" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'ISP Billing'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-content-bg dark:bg-slate-900 text-slate-800 dark:text-slate-200 antialiased overflow-hidden">

<div x-data="{ sidebarOpen: window.innerWidth >= 1024, activeDropdown: localStorage.getItem('activeDropdown') || '' }" 
     x-init="window.addEventListener('resize', () => { sidebarOpen = window.innerWidth >= 1024 })"
     class="flex h-screen overflow-hidden">

    {{-- Mobile Overlay --}}
    <div x-show="sidebarOpen" x-transition.opacity.duration.300ms @click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-slate-900/60 backdrop-blur-sm lg:hidden" x-cloak></div>

    {{-- Sidebar --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col bg-sidebar-bg transition-transform duration-300 ease-in-out lg:relative">

        {{-- Logo --}}
        <div class="flex h-16 items-center gap-3 px-6 border-b border-white/5 flex-shrink-0">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 shadow-lg shadow-primary-500/25">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 017.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 011.06 0z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <h1 class="text-base font-bold text-white truncate">{{ config('app.name', 'ISP Billing') }}</h1>
                <p class="text-xs text-slate-400">Management System</p>
            </div>
            <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-sidebar-hover transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Nav Links --}}
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5">
            
            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.954a1.49 1.49 0 012.126 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                <span>Dashboard</span>
            </a>

            {{-- Customers --}}
            @include('layouts.partials.sidebar-dropdown', [
                'key' => 'customers',
                'label' => 'Customers',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>',
                'active_patterns' => ['customers*', 'customer*', 'ip-pool*', 'package*'],
                'links' => [
                    ['label' => 'Customer List', 'route' => 'customers.index'],
                    ['label' => 'Add Customer', 'route' => 'customers.create'],
                    ['label' => 'Customer Operation', 'route' => 'customers.operation'],
                    ['label' => 'Customer Import', 'route' => 'customers.import'],
                    ['label' => 'Import From Mikrotik', 'route' => 'customers.import-mikrotik'],
                    ['label' => 'IP Pool', 'route' => 'ip-pools.index'],
                    ['label' => 'Sync Package', 'route' => 'packages.sync'],
                    ['label' => 'Package', 'route' => 'packages.index'],
                    ['label' => 'Customer Logs', 'route' => 'customers.index'],
                    ['label' => 'Backup & Restore', 'route' => 'customers.backup-restore'],
                ]
            ])

            {{-- CRM --}}
            @include('layouts.partials.sidebar-dropdown', [
                'key' => 'crm',
                'label' => 'CRM',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>',
                'active_patterns' => ['crm*', 'leads*', 'deals*', 'client*'],
                'links' => [
                    ['label' => 'Dashboard', 'route' => 'crm.dashboard'],
                    ['label' => 'Create Leads', 'route' => 'crm.leads.create'],
                    ['label' => 'Manage Leads', 'route' => 'crm.leads.index'],
                    ['label' => 'Client', 'route' => 'crm.clients.index'],
                    ['label' => 'Deals', 'route' => 'crm.deals.index'],
                    ['label' => 'Deal Stage', 'route' => 'crm.deal-stages.index'],
                    ['label' => 'Reports / Analytics', 'route' => 'crm.reports'],
                ]
            ])

            {{-- Billing --}}
            @include('layouts.partials.sidebar-dropdown', [
                'key' => 'billing',
                'label' => 'Billing',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                'active_patterns' => ['billing*', 'bill*', 'payment*', 'recharge*'],
                'links' => [
                    ['label' => 'Generate Due Bills', 'route' => 'billing.due'],
                    ['label' => 'Bill Generate', 'route' => 'billing.generate'],
                    ['label' => 'Bulk Recharge', 'route' => 'billing.bulk-recharge'],
                    ['label' => 'Grace Recharge Logs', 'route' => 'billing.grace-recharge-logs'],
                    ['label' => 'Payment History', 'route' => 'billing.history'],
                    ['label' => 'Credit Recharge List', 'route' => 'billing.credit-recharge'],
                    ['label' => 'Paid Bills', 'route' => 'billing.paid'],
                ]
            ])

            {{-- Hotspot --}}
            @include('layouts.partials.sidebar-dropdown', [
                'key' => 'hotspot',
                'label' => 'Hotspot',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 017.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 011.06 0z"/>',
                'active_patterns' => ['hotspot*', 'voucher*', 'profile*'],
                'links' => [
                    ['label' => 'Hotspot Dashboard', 'route' => 'hotspot.dashboard'],
                    ['label' => 'All Profiles', 'route' => 'hotspot.profiles.index'],
                    ['label' => 'Create Profile', 'route' => 'hotspot.profiles.create'],
                    ['label' => 'Active Sessions', 'route' => 'hotspot.sessions'],
                    ['label' => 'All Users', 'route' => 'hotspot.users.index'],
                    ['label' => 'Create Single User', 'route' => 'hotspot.users.create'],
                    ['label' => 'Create Bulk User', 'route' => 'hotspot.users.create'],
                    ['label' => 'Bulk Import (CSV)', 'route' => 'hotspot.users.import'],
                    ['label' => 'All Batches', 'route' => 'hotspot.batches.index'],
                    ['label' => 'Generate Batch', 'route' => 'hotspot.batches.create'],
                    ['label' => 'Sold / Activated', 'route' => 'hotspot.vouchers.sold'],
                ]
            ])

            {{-- Network --}}
            @include('layouts.partials.sidebar-dropdown', [
                'key' => 'network',
                'label' => 'Network',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M5.25 14.25h13.5m-13.5 0a3 3 0 01-3-3m3 3a3 3 0 100 6h13.5a3 3 0 100-6m-16.5-3a3 3 0 013-3h13.5a3 3 0 013 3m-19.5 0a4.5 4.5 0 01.9-2.7L5.737 5.1a3.375 3.375 0 012.7-1.35h7.126c1.062 0 2.062.5 2.7 1.35l2.587 3.45a4.5 4.5 0 01.9 2.7m0 0a3 3 0 01-3 3m0 3h.008v.008h-.008v-.008zm0-6h.008v.008h-.008v-.008zm-3 6h.008v.008h-.008v-.008zm0-6h.008v.008h-.008v-.008z"/>',
                'active_patterns' => ['network*', 'olt*', 'onu*'],
                'links' => [
                    ['label' => 'Network Diagram', 'route' => 'network.diagram'],
                    ['label' => 'POP/Branch', 'route' => 'network.pop-branches.index'],
                    ['label' => 'POP Area', 'route' => 'network.areas.index'],
                    ['label' => 'Sub Area', 'route' => 'network.sub-areas.index'],
                    ['label' => 'OLT Dashboard', 'route' => 'olt.dashboard'],
                    ['label' => 'OLT List', 'route' => 'olts.index'],
                    ['label' => 'Add OLT', 'route' => 'olts.create'],
                    ['label' => 'ONU List', 'route' => 'onus.index'],
                ]
            ])

            {{-- Mikrotik --}}
            @include('layouts.partials.sidebar-dropdown', [
                'key' => 'mikrotik',
                'label' => 'Mikrotik',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
                'active_patterns' => ['mikrotik*', 'router*', 'nas*'],
                'links' => [
                    ['label' => 'Router List', 'route' => 'mikrotik.routers.index'],
                    ['label' => 'NAS Server', 'route' => 'mikrotik.nas-servers.index'],
                ]
            ])

            {{-- Inventory --}}
            @include('layouts.partials.sidebar-dropdown', [
                'key' => 'inventory',
                'label' => 'Inventory',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>',
                'active_patterns' => ['inventory*', 'brand*', 'category*', 'unit*', 'store*', 'supplier*', 'product*'],
                'links' => [
                    ['label' => 'Products', 'route' => 'inventory.products.index'],
                    ['label' => 'Categories', 'route' => 'inventory.categories.index'],
                    ['label' => 'Brands', 'route' => 'inventory.brands.index'],
                    ['label' => 'Units', 'route' => 'inventory.units.index'],
                    ['label' => 'Store', 'route' => 'inventory.stores.index'],
                    ['label' => 'Supplier', 'route' => 'inventory.suppliers.index'],
                    ['label' => 'Client Invoices', 'route' => 'inventory.clients-inv.index'],
                    ['label' => 'Supplier Invoices', 'route' => 'inventory.supplier-invoices.index'],
                ]
            ])

            {{-- Accounts --}}
            @include('layouts.partials.sidebar-dropdown', [
                'key' => 'accounts',
                'label' => 'Accounts',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V13.5zm0 2.25h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V18zm2.498-6.75h.007v.008h-.007v-.008zm0 2.25h.007v.008h-.007V13.5zm0 2.25h.007v.008h-.007v-.008zm0 2.25h.007v.008h-.007V18zm2.504-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zm2.498-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.65 4.5 4.757V19.5a2.25 2.25 0 002.25 2.25h10.5a2.25 2.25 0 002.25-2.25V4.757c0-1.108-.806-2.057-1.907-2.185A48.507 48.507 0 0012 2.25z"/>',
                'active_patterns' => ['accounts*', 'ledger*', 'trial*', 'profit*', 'balance*'],
                'links' => [
                    ['label' => 'Account List', 'route' => 'accounts.chart.index'],
                    ['label' => 'Account Transaction', 'route' => 'accounts.transactions.index'],
                    ['label' => 'Ledger Report', 'route' => 'accounts.ledger'],
                    ['label' => 'Trial Balance', 'route' => 'accounts.trial-balance'],
                    ['label' => 'Profit & Loss', 'route' => 'accounts.profit-loss'],
                    ['label' => 'Balance Sheet', 'route' => 'accounts.balance-sheet'],
                ]
            ])

            {{-- Bandwidth --}}
            @include('layouts.partials.sidebar-dropdown', [
                'key' => 'bandwidth',
                'label' => 'Bandwidth',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>',
                'active_patterns' => ['bandwidth*', 'bw*'],
                'links' => [
                    ['label' => 'Item', 'route' => 'bandwidth.items.index'],
                    ['label' => 'Category', 'route' => 'bandwidth.categories.index'],
                    ['label' => 'Upstream', 'route' => 'bandwidth.upstreams.index'],
                    ['label' => 'Purchase Bill', 'route' => 'bandwidth.purchases.index'],
                    ['label' => 'Customers (BW Sale)', 'route' => 'bandwidth.sale-customers.index'],
                    ['label' => 'Sale Invoice', 'route' => 'bandwidth.sales.index'],
                ]
            ])

            {{-- Tickets --}}
            @include('layouts.partials.sidebar-dropdown', [
                'key' => 'tickets',
                'label' => 'Tickets',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/>',
                'active_patterns' => ['tickets*', 'complaint*'],
                'links' => [
                    ['label' => 'All Tickets', 'route' => 'tickets.index'],
                    ['label' => 'Complaint Types', 'route' => 'complaint-types.index'],
                ]
            ])

            {{-- HR Management --}}
            @include('layouts.partials.sidebar-dropdown', [
                'key' => 'hr',
                'label' => 'HR Management',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/>',
                'active_patterns' => ['hr*', 'employee*', 'leave*', 'attendance*', 'salary*', 'payroll*', 'designation*', 'department*', 'shift*'],
                'links' => [
                    ['label' => 'Employee List', 'route' => 'hr.employees.index'],
                    ['label' => 'Add New Employee', 'route' => 'hr.employees.create'],
                    ['label' => 'Leave Management', 'route' => 'hr.leaves.index'],
                    ['label' => 'Attendance', 'route' => 'hr.attendances.index'],
                    ['label' => 'Attendance Report', 'route' => 'hr.attendance-report'],
                    ['label' => 'Salary', 'route' => 'hr.salaries.index'],
                    ['label' => 'Advance Salary', 'route' => 'hr.advance-salaries.index'],
                    ['label' => 'Advance Salary Report', 'route' => 'hr.advance-salary-report'],
                    ['label' => 'Employee Loans', 'route' => 'hr.loans.index'],
                    ['label' => 'Payroll Management', 'route' => 'hr.payrolls.index'],
                    ['label' => 'Designations', 'route' => 'hr.designations.index'],
                    ['label' => 'Departments', 'route' => 'hr.departments.index'],
                    ['label' => 'Shift Management', 'route' => 'hr.shifts.index'],
                ]
            ])

            {{-- SMS --}}
            @include('layouts.partials.sidebar-dropdown', [
                'key' => 'sms',
                'label' => 'SMS',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>',
                'active_patterns' => ['sms*'],
                'links' => [
                    ['label' => 'Send SMS', 'route' => 'sms.send'],
                    ['label' => 'Bulk Messages', 'route' => 'sms.bulk'],
                    ['label' => 'SMS Templates', 'route' => 'sms.templates.index'],
                    ['label' => 'SMS Reports', 'route' => 'sms.reports'],
                    ['label' => 'SMS Configuration', 'route' => 'sms.configuration'],
                ]
            ])

            {{-- Settings --}}
            @include('layouts.partials.sidebar-dropdown', [
                'key' => 'settings',
                'label' => 'Settings',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
                'active_patterns' => ['settings*', 'change-password*', 'payment-method*'],
                'links' => [
                    ['label' => 'Application Information', 'route' => 'settings.information'],
                    ['label' => 'Change Password', 'route' => 'settings.password'],
                    ['label' => 'Payment Method', 'route' => 'settings.payment-methods.index'],
                ]
            ])

            {{-- User Management --}}
            @include('layouts.partials.sidebar-dropdown', [
                'key' => 'users',
                'label' => 'User Management',
                'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>',
                'active_patterns' => ['users*', 'user*', 'login-activity*', 'roles*'],
                'links' => [
                    ['label' => 'Users', 'route' => 'users.index'],
                    ['label' => 'Login Activity', 'route' => 'users.activity-logs'],
                    ['label' => 'Roles', 'route' => 'users.roles'],
                ]
            ])

            {{-- Notifications --}}
            <a href="{{ route('notifications') }}" class="sidebar-link {{ request()->routeIs('notifications*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                <span>Notifications</span>
            </a>
        </nav>

        {{-- Sidebar Footer --}}
        <div class="flex-shrink-0 p-3 border-t border-white/5">
            <div class="flex items-center gap-3 px-3 py-2 rounded-xl bg-sidebar-hover">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name ?? 'User' }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ Auth::user()->email ?? '' }}</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex flex-1 flex-col min-w-0">
        {{-- Top Navbar --}}
        <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-slate-200/60 bg-white/80 backdrop-blur-xl px-4 lg:px-6 dark:border-slate-700 dark:bg-slate-900/80">
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 -ml-2 rounded-xl text-slate-600 hover:bg-slate-100 lg:hidden dark:text-slate-400 dark:hover:bg-slate-800 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
            </button>

            <div class="hidden sm:flex flex-1 max-w-md">
                <div class="relative w-full">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    <input type="search" placeholder="Search customers, tickets..." class="w-full pl-10 pr-4 py-2 text-sm bg-slate-100 border-0 rounded-xl text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:bg-white dark:bg-slate-800 dark:text-slate-200 dark:placeholder:text-slate-500 dark:focus:bg-slate-800 transition-all">
                </div>
            </div>

            <div class="flex-1 sm:hidden"></div>

            <div class="flex items-center gap-1.5">
                {{-- Dark Mode Toggle --}}
                <button @click="darkMode = !darkMode" class="p-2 rounded-xl text-slate-600 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800 transition-colors" aria-label="Toggle dark mode">
                    <svg x-show="!darkMode" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                    <svg x-show="darkMode" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                </button>

                {{-- User Menu --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors ml-1">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white text-xs font-bold">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
                        </div>
                        <svg :class="open ? 'rotate-180' : ''" class="hidden sm:block w-4 h-4 text-slate-400 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </button>
                    <div x-show="open" x-transition.opacity.duration.200ms @click.outside="open = false" class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-200/60 dark:bg-slate-800 dark:border-slate-700 py-2 z-50" x-cloak>
                        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700">
                            <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('settings.information') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-700/50 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Settings
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-danger-600 hover:bg-danger-50 dark:text-danger-400 dark:hover:bg-danger-900/20 transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto p-4 lg:p-6">
            @yield('content')
        </main>
    </div>
</div>

{{-- Scripts --}}
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('appLayout', () => ({
            sidebarOpen: window.innerWidth >= 1024,
        }));
    });
</script>

@stack('scripts')
</body>
</html>
