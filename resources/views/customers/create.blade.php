@extends('layouts.app')

@section('title', 'Add Customer - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="customerForm">
    <div class="flex items-center gap-4">
        <a href="{{ route('customers.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Add New Customer</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Create a new internet service customer</p>
        </div>
    </div>

    <form action="{{ route('customers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Account Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Username <span class="text-danger-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username') }}" class="input @error('username') input-error @enderror" required>
                    @error('username')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Full Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="fullname" value="{{ old('fullname') }}" class="input @error('fullname') input-error @enderror" required>
                    @error('fullname')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Phone <span class="text-danger-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="input @error('phone') input-error @enderror" required>
                    @error('phone')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="input @error('email') input-error @enderror">
                    @error('email')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">NID</label>
                    <input type="text" name="nid" value="{{ old('nid') }}" class="input @error('nid') input-error @enderror">
                    @error('nid')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Password <span class="text-danger-500">*</span></label>
                    <input type="password" name="password" class="input @error('password') input-error @enderror" required>
                    @error('password')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Address Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="label">Address</label>
                    <textarea name="address" rows="2" class="input @error('address') input-error @enderror">{{ old('address') }}</textarea>
                    @error('address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Latitude</label>
                    <input type="text" name="lat" value="{{ old('lat') }}" class="input @error('lat') input-error @enderror">
                    @error('lat')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Longitude</label>
                    <input type="text" name="lng" value="{{ old('lng') }}" class="input @error('lng') input-error @enderror">
                    @error('lng')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">POP <span class="text-danger-500">*</span></label>
                    <select name="pop_id" x-model="popId" @change="loadAreas()" class="input @error('pop_id') input-error @enderror">
                        <option value="">Select POP</option>
                        @foreach($pops ?? [] as $pop)
                            <option value="{{ $pop->id }}" {{ old('pop_id') == $pop->id ? 'selected' : '' }}>{{ $pop->name }}</option>
                        @endforeach
                    </select>
                    @error('pop_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Area</label>
                    <select name="area_id" x-model="areaId" @change="loadSubAreas()" class="input @error('area_id') input-error @enderror" :disabled="!popId">
                        <option value="">Select Area</option>
                        <template x-for="area in areas" :key="area.id">
                            <option :value="area.id" x-text="area.name" :selected="area.id == '{{ old('area_id') }}'"></option>
                        </template>
                    </select>
                    @error('area_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Sub Area</label>
                    <select name="sub_area_id" class="input @error('sub_area_id') input-error @enderror" :disabled="!areaId">
                        <option value="">Select Sub Area</option>
                        <template x-for="sub in subAreas" :key="sub.id">
                            <option :value="sub.id" x-text="sub.name" :selected="sub.id == '{{ old('sub_area_id') }}'"></option>
                        </template>
                    </select>
                    @error('sub_area_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Package & Billing</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Package</label>
                    <select name="package_id" class="input @error('package_id') input-error @enderror">
                        <option value="">Select Package</option>
                        @foreach($packages ?? [] as $package)
                            <option value="{{ $package->id }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>{{ $package->name }} - {{ number_format($package->price, 2) }}</option>
                        @endforeach
                    </select>
                    @error('package_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Connection Type</label>
                    <select name="connection_type" class="input @error('connection_type') input-error @enderror">
                        <option value="">Select Type</option>
                        <option value="pppoe" {{ old('connection_type') === 'pppoe' ? 'selected' : '' }}>PPPoE</option>
                        <option value="hotspot" {{ old('connection_type') === 'hotspot' ? 'selected' : '' }}>Hotspot</option>
                        <option value="static" {{ old('connection_type') === 'static' ? 'selected' : '' }}>Static</option>
                        <option value="dhcp" {{ old('connection_type') === 'dhcp' ? 'selected' : '' }}>DHCP</option>
                    </select>
                    @error('connection_type')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Billing Type</label>
                    <select name="billing_type" class="input @error('billing_type') input-error @enderror">
                        <option value="">Select Type</option>
                        <option value="prepaid" {{ old('billing_type') === 'prepaid' ? 'selected' : '' }}>Prepaid</option>
                        <option value="postpaid" {{ old('billing_type') === 'postpaid' ? 'selected' : '' }}>Postpaid</option>
                    </select>
                    @error('billing_type')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Billing Cycle</label>
                    <select name="billing_cycle" class="input @error('billing_cycle') input-error @enderror">
                        <option value="">Select Cycle</option>
                        <option value="monthly" {{ old('billing_cycle') === 'monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="quarterly" {{ old('billing_cycle') === 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                        <option value="half-yearly" {{ old('billing_cycle') === 'half-yearly' ? 'selected' : '' }}>Half-Yearly</option>
                        <option value="yearly" {{ old('billing_cycle') === 'yearly' ? 'selected' : '' }}>Yearly</option>
                    </select>
                    @error('billing_cycle')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Monthly Amount</label>
                    <input type="number" name="amount" value="{{ old('amount') }}" step="0.01" class="input @error('amount') input-error @enderror">
                    @error('amount')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Connection Charge</label>
                    <input type="number" name="con_charge" value="{{ old('con_charge') }}" step="0.01" class="input @error('con_charge') input-error @enderror">
                    @error('con_charge')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Liabilities</label>
                    <input type="number" name="liabilities" value="{{ old('liabilities') }}" step="0.01" class="input @error('liabilities') input-error @enderror">
                    @error('liabilities')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Status & Settings</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="disabled" {{ old('status') === 'disabled' ? 'selected' : '' }}>Disabled</option>
                        <option value="discontinue" {{ old('status') === 'discontinue' ? 'selected' : '' }}>Discontinue</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Connected Date</label>
                    <input type="date" name="connected_at" value="{{ old('connected_at') }}" class="input @error('connected_at') input-error @enderror">
                    @error('connected_at')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Expiry Date</label>
                    <input type="date" name="expires_at" value="{{ old('expires_at') }}" class="input @error('expires_at') input-error @enderror">
                    @error('expires_at')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-center gap-3 pt-5">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="auto_recharge" value="1" {{ old('auto_recharge') ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-primary-500/20 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-primary-600"></div>
                    </label>
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Auto Recharge</span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Devices</h3>
                <button type="button" @click="addDevice()" class="btn-primary btn-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Add Device
                </button>
            </div>
            <div class="card-body space-y-4">
                <template x-for="(device, index) in devices" :key="index">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end p-4 bg-slate-50 dark:bg-slate-700/30 rounded-xl relative">
                        <div>
                            <label class="label text-xs">Device Type</label>
                            <input type="text" :name="'devices['+index+'][device_type]'" x-model="device.device_type" class="input" required>
                        </div>
                        <div>
                            <label class="label text-xs">Device Name</label>
                            <input type="text" :name="'devices['+index+'][device_name]'" x-model="device.device_name" class="input">
                        </div>
                        <div>
                            <label class="label text-xs">Serial No</label>
                            <input type="text" :name="'devices['+index+'][serial_no]'" x-model="device.serial_no" class="input">
                        </div>
                        <div>
                            <label class="label text-xs">Assign Date</label>
                            <input type="date" :name="'devices['+index+'][assign_date]'" x-model="device.assign_date" class="input">
                        </div>
                        <div class="flex items-center">
                            <button type="button" @click="removeDevice(index)" class="btn-danger btn-sm">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                Remove
                            </button>
                        </div>
                    </div>
                </template>
                <p x-show="devices.length === 0" class="text-sm text-slate-500 text-center py-4">No devices added yet. Click "Add Device" to add one.</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Documents</h3>
                <button type="button" @click="addDocument()" class="btn-primary btn-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Add Document
                </button>
            </div>
            <div class="card-body space-y-3">
                <template x-for="(doc, index) in documents" :key="index">
                    <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-700/30 rounded-xl">
                        <input type="file" :name="'documents['+index+']'" class="input flex-1">
                        <button type="button" @click="removeDocument(index)" class="btn-danger btn-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </template>
                <p x-show="documents.length === 0" class="text-sm text-slate-500 text-center py-4">No documents uploaded yet.</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Remarks</h3>
            </div>
            <div class="card-body">
                <textarea name="remarks" rows="3" class="input" placeholder="Any additional notes...">{{ old('remarks') }}</textarea>
                @error('remarks')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Save Customer</button>
            <a href="{{ route('customers.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('customerForm', () => ({
            popId: '{{ old('pop_id') }}',
            areaId: '{{ old('area_id') }}',
            areas: [],
            subAreas: [],
            devices: [],
            documents: [],

            async loadAreas() {
                if (!this.popId) { this.areas = []; this.subAreas = []; return; }
                try {
                    const res = await fetch(`/api/pop/${this.popId}/areas`);
                    this.areas = await res.json();
                    this.subAreas = [];
                } catch (e) { this.areas = []; }
            },

            async loadSubAreas() {
                if (!this.areaId) { this.subAreas = []; return; }
                try {
                    const res = await fetch(`/api/area/${this.areaId}/sub-areas`);
                    this.subAreas = await res.json();
                } catch (e) { this.subAreas = []; }
            },

            addDevice() {
                this.devices.push({ device_type: '', device_name: '', serial_no: '', assign_date: '' });
            },

            removeDevice(index) {
                this.devices.splice(index, 1);
            },

            addDocument() {
                this.documents.push(null);
            },

            removeDocument(index) {
                this.documents.splice(index, 1);
            },

            init() {
                if (this.popId) this.loadAreas();
                if (this.areaId) this.loadSubAreas();
            }
        }));
    });
</script>
@endpush
