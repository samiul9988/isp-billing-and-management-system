@extends('layouts.app')

@section('title', 'Sync Packages to Mikrotik - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="packageSync">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Sync Packages to Mikrotik</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Push package configurations to Mikrotik routers</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Select Routers</h3>
        </div>
        <div class="card-body">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                @forelse($routers ?? [] as $router)
                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 cursor-pointer transition-colors">
                    <input type="checkbox" name="router_ids[]" value="{{ $router->id }}" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200 truncate">{{ $router->name }}</p>
                        <p class="text-xs text-slate-500">{{ $router->ip_address }}</p>
                    </div>
                </label>
                @empty
                <p class="text-sm text-slate-500 col-span-full py-4">No routers configured. Please add a router first.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header flex items-center justify-between">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Packages to Sync</h3>
            <button type="button" class="btn-outline btn-sm" @click="toggleAllPackages">
                <span x-text="allSelected ? 'Deselect All' : 'Select All'"></span>
            </button>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-10">
                            <input type="checkbox" @click="toggleAllPackages" x-ref="selectAllPackages" class="rounded border-slate-300">
                        </th>
                        <th>Package Name</th>
                        <th>Download Speed</th>
                        <th>Upload Speed</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Last Synced</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($packages ?? [] as $package)
                    <tr>
                        <td>
                            <input type="checkbox" name="package_ids[]" value="{{ $package->id }}" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                        </td>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $package->name }}</td>
                        <td>{{ $package->download_speed ?? 'N/A' }}</td>
                        <td>{{ $package->upload_speed ?? 'N/A' }}</td>
                        <td>${{ number_format($package->price ?? 0, 2) }}</td>
                        <td>
                            @if($package->status === 'active')
                                <span class="badge-success">Active</span>
                            @else
                                <span class="badge-slate">Inactive</span>
                            @endif
                        </td>
                        <td class="text-xs text-slate-500">{{ $package->last_synced_at?->format('M d, Y h:i A') ?? 'Never' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-slate-500">No packages found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="button" class="btn-primary" @click="syncNow">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182"/></svg>
            Sync Packages
        </button>
        <span x-show="syncStatus" class="text-sm" x-text="syncStatus"></span>
    </div>

    <form id="sync-form" action="{{ route('packages.sync') }}" method="POST" class="hidden">
        @csrf
    </form>

    <div class="card" x-show="syncLogs.length > 0" x-cloak>
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Sync Log</h3>
        </div>
        <div class="card-body">
            <div class="space-y-2 max-h-64 overflow-y-auto bg-slate-900 rounded-xl p-4 font-mono text-xs" x-ref="logContainer">
                <template x-for="log in syncLogs" :key="log.id">
                    <div>
                        <span class="text-slate-500" x-text="log.timestamp"></span>
                        <span :class="{ 'text-emerald-400': log.type === 'success', 'text-red-400': log.type === 'error', 'text-blue-400': log.type === 'info', 'text-slate-400': !log.type }" x-text="log.message"></span>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('packageSync', () => ({
            allSelected: false,
            syncing: false,
            syncStatus: '',
            syncLogs: [],

            toggleAllPackages() {
                const checkboxes = document.querySelectorAll('input[name="package_ids[]"]');
                this.allSelected = !this.allSelected;
                checkboxes.forEach(cb => { cb.checked = this.allSelected; });
            },

            syncNow() {
                const selectedRouters = document.querySelectorAll('input[name="router_ids[]"]:checked');
                const selectedPackages = document.querySelectorAll('input[name="package_ids[]"]:checked');

                if (selectedRouters.length === 0) {
                    Swal.fire({ icon: 'warning', title: 'No Router Selected', text: 'Please select at least one router.' });
                    return;
                }
                if (selectedPackages.length === 0) {
                    Swal.fire({ icon: 'warning', title: 'No Package Selected', text: 'Please select at least one package.' });
                    return;
                }

                Swal.fire({
                    title: 'Confirm Sync',
                    text: `Sync ${selectedPackages.length} package(s) to ${selectedRouters.length} router(s)?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#6366f1',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, sync!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.doSync(selectedRouters, selectedPackages);
                    }
                });
            },

            async doSync(routers, packages) {
                this.syncing = true;
                this.syncStatus = 'Syncing...';
                this.syncLogs = [];

                const routerIds = Array.from(routers).map(r => r.value);
                const packageIds = Array.from(packages).map(p => p.value);

                try {
                    const response = await fetch('{{ route("packages.sync") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ router_ids: routerIds, package_ids: packageIds }),
                    });
                    const data = await response.json();
                    this.syncLogs = data.logs || [];
                    this.syncStatus = 'Sync completed.';
                    Swal.fire({ icon: 'success', title: 'Sync Complete', text: data.message || 'Packages synced successfully.' });
                } catch (e) {
                    this.syncStatus = 'Sync failed.';
                    this.syncLogs.push({ timestamp: new Date().toLocaleTimeString(), message: 'Failed to sync packages.', type: 'error' });
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to sync packages.' });
                } finally {
                    this.syncing = false;
                }
            }
        }));
    });
</script>
@endpush
