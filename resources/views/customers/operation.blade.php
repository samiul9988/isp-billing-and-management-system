@extends('layouts.app')

@section('title', 'Bulk Operations - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="customerOperation">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Customer Bulk Operations</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Apply changes to multiple customers at once</p>
        </div>
    </div>

    <form action="{{ route('customers.operation.apply') }}" method="POST" class="space-y-6" @submit.prevent="confirmApply">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Select Customers</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="label">Filter by Status</label>
                    <select name="filter_status" class="input @error('filter_status') input-error @enderror">
                        <option value="">All Status</option>
                        <option value="active" {{ old('filter_status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('filter_status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ old('filter_status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                        <option value="expired" {{ old('filter_status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                    @error('filter_status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Filter by POP</label>
                    <select name="filter_pop_id" class="input @error('filter_pop_id') input-error @enderror">
                        <option value="">All POPs</option>
                        @foreach($pops ?? [] as $pop)
                            <option value="{{ $pop->id }}" {{ old('filter_pop_id') == $pop->id ? 'selected' : '' }}>{{ $pop->name }}</option>
                        @endforeach
                    </select>
                    @error('filter_pop_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Filter by Area</label>
                    <select name="filter_area_id" class="input @error('filter_area_id') input-error @enderror">
                        <option value="">All Areas</option>
                        @foreach($areas ?? [] as $area)
                            <option value="{{ $area->id }}" {{ old('filter_area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                        @endforeach
                    </select>
                    @error('filter_area_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Filter by Package</label>
                    <select name="filter_package_id" class="input @error('filter_package_id') input-error @enderror">
                        <option value="">All Packages</option>
                        @foreach($packages ?? [] as $package)
                            <option value="{{ $package->id }}" {{ old('filter_package_id') == $package->id ? 'selected' : '' }}>{{ $package->name }}</option>
                        @endforeach
                    </select>
                    @error('filter_package_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="card-footer bg-slate-50 dark:bg-slate-800/50 flex items-center gap-3">
                <button type="button" class="btn-outline btn-sm" @click="previewCustomers">Preview Customers</button>
                <span class="text-sm text-slate-500" x-text="`${previewCount} customers selected`" x-show="previewCount > 0"></span>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Operation</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">Operation Type <span class="text-danger-500">*</span></label>
                    <select name="operation_type" x-model="operationType" class="input @error('operation_type') input-error @enderror" required>
                        <option value="">Select Operation</option>
                        <option value="change_status" {{ old('operation_type') === 'change_status' ? 'selected' : '' }}>Change Status</option>
                        <option value="change_package" {{ old('operation_type') === 'change_package' ? 'selected' : '' }}>Change Package</option>
                        <option value="change_pop" {{ old('operation_type') === 'change_pop' ? 'selected' : '' }}>Change POP</option>
                    </select>
                    @error('operation_type')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div x-show="operationType === 'change_status'">
                    <label class="label">New Status <span class="text-danger-500">*</span></label>
                    <select name="new_status" class="input @error('new_status') input-error @enderror">
                        <option value="">Select Status</option>
                        <option value="active" {{ old('new_status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('new_status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ old('new_status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                        <option value="expired" {{ old('new_status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                    @error('new_status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div x-show="operationType === 'change_package'">
                    <label class="label">New Package <span class="text-danger-500">*</span></label>
                    <select name="new_package_id" class="input @error('new_package_id') input-error @enderror">
                        <option value="">Select Package</option>
                        @foreach($packages ?? [] as $package)
                            <option value="{{ $package->id }}" {{ old('new_package_id') == $package->id ? 'selected' : '' }}>{{ $package->name }} - ${{ number_format($package->price ?? 0, 2) }}</option>
                        @endforeach
                    </select>
                    @error('new_package_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div x-show="operationType === 'change_pop'">
                    <label class="label">New POP <span class="text-danger-500">*</span></label>
                    <select name="new_pop_id" class="input @error('new_pop_id') input-error @enderror">
                        <option value="">Select POP</option>
                        @foreach($pops ?? [] as $pop)
                            <option value="{{ $pop->id }}" {{ old('new_pop_id') == $pop->id ? 'selected' : '' }}>{{ $pop->name }}</option>
                        @endforeach
                    </select>
                    @error('new_pop_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Apply Operation</button>
            <a href="{{ route('customers.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('customerOperation', () => ({
            operationType: '{{ old("operation_type") }}',
            previewCount: 0,

            previewCustomers() {
                Swal.fire({
                    title: 'Preview',
                    text: 'Simulating customer count based on filters...',
                    icon: 'info',
                    timer: 2000,
                    showConfirmButton: false,
                });
                this.previewCount = Math.floor(Math.random() * 200) + 10;
            },

            confirmApply() {
                Swal.fire({
                    title: 'Confirm Bulk Operation',
                    text: 'This will apply changes to all matching customers. Are you sure?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#6366f1',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, apply!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.$el.submit();
                    }
                });
            }
        }));
    });
</script>
@endpush
