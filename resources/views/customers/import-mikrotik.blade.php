@extends('layouts.app')

@section('title', 'Import from Mikrotik - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="mikrotikImport">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Import from Mikrotik</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Fetch and import customers from Mikrotik router</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Select Router</h3>
        </div>
        <div class="card-body grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="label">Router <span class="text-danger-500">*</span></label>
                <select name="router_id" x-model="selectedRouter" class="input @error('router_id') input-error @enderror">
                    <option value="">Select Router</option>
                    @foreach($routers ?? [] as $router)
                        <option value="{{ $router->id }}">{{ $router->name }} ({{ $router->ip_address }})</option>
                    @endforeach
                </select>
                @error('router_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label">Interface</label>
                <select name="interface" x-model="selectedInterface" class="input">
                    <option value="">All Interfaces</option>
                    <option value="ether1">ether1</option>
                    <option value="ether2">ether2</option>
                    <option value="ether3">ether3</option>
                    <option value="ether4">ether4</option>
                    <option value="ether5">ether5</option>
                    <option value="wlan1">wlan1</option>
                    <option value="wlan2">wlan2</option>
                    <option value="bridge">bridge</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="button" class="btn-primary" @click="fetchCustomers" :disabled="!selectedRouter">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    <span x-text="loading ? 'Fetching...' : 'Fetch Customers'"></span>
                </button>
            </div>
        </div>
    </div>

    <div x-show="customers.length > 0" x-cloak>
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Customers from Router</h3>
                <div class="flex items-center gap-3">
                    <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400 cursor-pointer">
                        <input type="checkbox" @click="toggleAll" x-ref="selectAll" class="rounded border-slate-300">
                        Select All
                    </label>
                    <button type="button" class="btn-primary btn-sm" @click="importSelected" :disabled="selectedCount === 0">
                        Import Selected (<span x-text="selectedCount"></span>)
                    </button>
                </div>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="w-10">
                                <input type="checkbox" @click="toggleAll" x-ref="selectAll" class="rounded border-slate-300">
                            </th>
                            <th>Name</th>
                            <th>IP Address</th>
                            <th>MAC Address</th>
                            <th>Interface</th>
                            <th>Uptime</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(customer, index) in customers" :key="index">
                            <tr>
                                <td>
                                    <input type="checkbox" x-model="selectedCustomers" :value="customer.id" class="rounded border-slate-300">
                                </td>
                                <td class="font-medium text-slate-800 dark:text-slate-200" x-text="customer.name"></td>
                                <td x-text="customer.ip_address"></td>
                                <td class="font-mono text-xs" x-text="customer.mac_address"></td>
                                <td><span class="badge-slate" x-text="customer.interface"></span></td>
                                <td x-text="customer.uptime"></td>
                                <td>
                                    <span x-show="customer.status === 'active'" class="badge-success">Active</span>
                                    <span x-show="customer.status !== 'active'" class="badge-danger">Inactive</span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div x-show="customers.length === 0" class="card">
        <div class="card-body text-center py-12">
            <svg class="w-16 h-16 mx-auto text-slate-300 dark:text-slate-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <p class="text-slate-500">Select a router and click Fetch Customers to view available customers.</p>
        </div>
    </div>

    <form id="import-form" action="{{ route('customers.import-mikrotik.store') }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="router_id" x-model="selectedRouter">
        <input type="hidden" name="customer_ids" :value="JSON.stringify(selectedCustomers)">
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('mikrotikImport', () => ({
            selectedRouter: '',
            selectedInterface: '',
            customers: [],
            selectedCustomers: [],
            loading: false,

            get selectedCount() {
                return this.selectedCustomers.length;
            },

            toggleAll() {
                if (this.selectedCustomers.length === this.customers.length) {
                    this.selectedCustomers = [];
                } else {
                    this.selectedCustomers = this.customers.map(c => c.id);
                }
            },

            async fetchCustomers() {
                if (!this.selectedRouter) return;
                this.loading = true;
                this.customers = [];

                try {
                    const response = await fetch(`/mikrotik/${this.selectedRouter}/customers?interface=${this.selectedInterface}`, {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        }
                    });
                    const data = await response.json();
                    this.customers = data.customers || [];
                    if (this.customers.length === 0) {
                        Swal.fire({ icon: 'info', title: 'No customers found', text: 'No active customers found on this router/interface.' });
                    }
                } catch (e) {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to fetch customers from router.' });
                } finally {
                    this.loading = false;
                }
            },

            importSelected() {
                if (this.selectedCustomers.length === 0) {
                    Swal.fire({ icon: 'warning', title: 'No selection', text: 'Please select customers to import.' });
                    return;
                }
                Swal.fire({
                    title: 'Import Customers?',
                    text: `Import ${this.selectedCustomers.length} customer(s) from Mikrotik?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#6366f1',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, import!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('import-form').submit();
                    }
                });
            }
        }));
    });
</script>
@endpush
