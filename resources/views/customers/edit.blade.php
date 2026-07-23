@extends('layouts.app')

@section('title', 'Edit Customer - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="customerForm">
    <div class="flex items-center gap-4">
        <a href="{{ route('customers.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Customer</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update customer: {{ $customer->fullname }} (#{{ $customer->id }})</p>
        </div>
    </div>

    <form action="{{ route('customers.update', $customer) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Account Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Username <span class="text-danger-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username', $customer->username) }}" class="input @error('username') input-error @enderror" required>
                    @error('username')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Full Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="fullname" value="{{ old('fullname', $customer->fullname) }}" class="input @error('fullname') input-error @enderror" required>
                    @error('fullname')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Phone <span class="text-danger-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="input @error('phone') input-error @enderror" required>
                    @error('phone')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="input @error('email') input-error @enderror">
                    @error('email')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">NID</label>
                    <input type="text" name="nid" value="{{ old('nid', $customer->nid) }}" class="input @error('nid') input-error @enderror">
                    @error('nid')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Password (leave blank to keep current)</label>
                    <input type="password" name="password" class="input @error('password') input-error @enderror">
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
                    <textarea name="address" rows="2" class="input @error('address') input-error @enderror">{{ old('address', $customer->address) }}</textarea>
                    @error('address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Latitude</label>
                    <input type="text" name="lat" value="{{ old('lat', $customer->lat) }}" class="input @error('lat') input-error @enderror">
                    @error('lat')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Longitude</label>
                    <input type="text" name="lng" value="{{ old('lng', $customer->lng) }}" class="input @error('lng') input-error @enderror">
                    @error('lng')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">POP</label>
                    <select name="pop_id" x-model="popId" @change="loadAreas()" class="input @error('pop_id') input-error @enderror">
                        <option value="">Select POP</option>
                        @foreach($pops ?? [] as $pop)
                            <option value="{{ $pop->id }}" {{ old('pop_id', $customer->pop_id) == $pop->id ? 'selected' : '' }}>{{ $pop->name }}</option>
                        @endforeach
                    </select>
                    @error('pop_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Area</label>
                    <select name="area_id" x-model="areaId" @change="loadSubAreas()" class="input @error('area_id') input-error @enderror" :disabled="!popId">
                        <option value="">Select Area</option>
                        <template x-for="area in areas" :key="area.id">
                            <option :value="area.id" x-text="area.name" :selected="area.id == '{{ old('area_id', $customer->area_id) }}'"></option>
                        </template>
                    </select>
                    @error('area_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Sub Area</label>
                    <select name="sub_area_id" class="input @error('sub_area_id') input-error @enderror" :disabled="!areaId">
                        <option value="">Select Sub Area</option>
                        <template x-for="sub in subAreas" :key="sub.id">
                            <option :value="sub.id" x-text="sub.name" :selected="sub.id == '{{ old('sub_area_id', $customer->sub_area_id) }}'"></option>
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
                            <option value="{{ $package->id }}" {{ old('package_id', $customer->package_id) == $package->id ? 'selected' : '' }}>{{ $package->name }} - {{ number_format($package->price, 2) }}</option>
                        @endforeach
                    </select>
                    @error('package_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Connection Type</label>
                    <select name="connection_type" class="input @error('connection_type') input-error @enderror">
                        <option value="">Select Type</option>
                        <option value="pppoe" {{ old('connection_type', $customer->connection_type) === 'pppoe' ? 'selected' : '' }}>PPPoE</option>
                        <option value="hotspot" {{ old('connection_type', $customer->connection_type) === 'hotspot' ? 'selected' : '' }}>Hotspot</option>
                        <option value="static" {{ old('connection_type', $customer->connection_type) === 'static' ? 'selected' : '' }}>Static</option>
                        <option value="dhcp" {{ old('connection_type', $customer->connection_type) === 'dhcp' ? 'selected' : '' }}>DHCP</option>
                    </select>
                    @error('connection_type')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Billing Type</label>
                    <select name="billing_type" class="input @error('billing_type') input-error @enderror">
                        <option value="">Select Type</option>
                        <option value="prepaid" {{ old('billing_type', $customer->billing_type) === 'prepaid' ? 'selected' : '' }}>Prepaid</option>
                        <option value="postpaid" {{ old('billing_type', $customer->billing_type) === 'postpaid' ? 'selected' : '' }}>Postpaid</option>
                    </select>
                    @error('billing_type')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Billing Cycle</label>
                    <select name="billing_cycle" class="input @error('billing_cycle') input-error @enderror">
                        <option value="">Select Cycle</option>
                        <option value="monthly" {{ old('billing_cycle', $customer->billing_cycle) === 'monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="quarterly" {{ old('billing_cycle', $customer->billing_cycle) === 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                        <option value="half-yearly" {{ old('billing_cycle', $customer->billing_cycle) === 'half-yearly' ? 'selected' : '' }}>Half-Yearly</option>
                        <option value="yearly" {{ old('billing_cycle', $customer->billing_cycle) === 'yearly' ? 'selected' : '' }}>Yearly</option>
                    </select>
                    @error('billing_cycle')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Monthly Amount</label>
                    <input type="number" name="amount" value="{{ old('amount', $customer->amount) }}" step="0.01" class="input @error('amount') input-error @enderror">
                    @error('amount')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Connection Charge</label>
                    <input type="number" name="con_charge" value="{{ old('con_charge', $customer->con_charge) }}" step="0.01" class="input @error('con_charge') input-error @enderror">
                    @error('con_charge')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Liabilities</label>
                    <input type="number" name="liabilities" value="{{ old('liabilities', $customer->liabilities) }}" step="0.01" class="input @error('liabilities') input-error @enderror">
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
                        <option value="active" {{ old('status', $customer->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="disabled" {{ old('status', $customer->status) === 'disabled' ? 'selected' : '' }}>Disabled</option>
                        <option value="discontinue" {{ old('status', $customer->status) === 'discontinue' ? 'selected' : '' }}>Discontinue</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Connected Date</label>
                    <input type="date" name="connected_at" value="{{ old('connected_at', $customer->connected_at?->format('Y-m-d')) }}" class="input @error('connected_at') input-error @enderror">
                    @error('connected_at')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Expiry Date</label>
                    <input type="date" name="expires_at" value="{{ old('expires_at', $customer->expires_at?->format('Y-m-d')) }}" class="input @error('expires_at') input-error @enderror">
                    @error('expires_at')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-center gap-3 pt-5">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="auto_recharge" value="1" {{ old('auto_recharge', $customer->auto_recharge) ? 'checked' : '' }} class="sr-only peer">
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
                @foreach($customer->devices ?? [] as $device)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end p-4 bg-slate-50 dark:bg-slate-700/30 rounded-xl">
                    <input type="hidden" name="existing_devices[{{ $device->id }}][id]" value="{{ $device->id }}">
                    <div>
                        <label class="label text-xs">Device Type</label>
                        <input type="text" name="existing_devices[{{ $device->id }}][device_type]" value="{{ old('existing_devices.'.$device->id.'.device_type', $device->device_type) }}" class="input">
                    </div>
                    <div>
                        <label class="label text-xs">Device Name</label>
                        <input type="text" name="existing_devices[{{ $device->id }}][device_name]" value="{{ old('existing_devices.'.$device->id.'.device_name', $device->device_name) }}" class="input">
                    </div>
                    <div>
                        <label class="label text-xs">Serial No</label>
                        <input type="text" name="existing_devices[{{ $device->id }}][serial_no]" value="{{ old('existing_devices.'.$device->id.'.serial_no', $device->serial_no) }}" class="input">
                    </div>
                    <div>
                        <label class="label text-xs">Assign Date</label>
                        <input type="date" name="existing_devices[{{ $device->id }}][assign_date]" value="{{ old('existing_devices.'.$device->id.'.assign_date', $device->assign_date?->format('Y-m-d')) }}" class="input">
                    </div>
                    <div class="flex items-center">
                        <label class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="checkbox" name="remove_devices[]" value="{{ $device->id }}" class="rounded border-slate-300 text-danger-500 focus:ring-danger-500"> Remove
                        </label>
                    </div>
                </div>
                @endforeach

                <template x-for="(device, index) in devices" :key="index">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end p-4 bg-slate-100 dark:bg-slate-700/40 rounded-xl">
                        <div>
                            <label class="label text-xs">Device Type</label>
                            <input type="text" :name="'devices['+index+'][device_type]'" x-model="device.device_type" class="input">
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
                        <div>
                            <button type="button" @click="removeDevice(index)" class="btn-danger btn-sm">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                </template>
                <p x-show="devices.length === 0 && {{ ($customer->devices->count() ?? 0) }} === 0" class="text-sm text-slate-500 text-center py-4">No devices added yet.</p>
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
                @foreach($customer->documents ?? [] as $doc)
                <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-700/30 rounded-xl">
                    <div class="flex-1">
                        <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="text-primary-600 hover:underline text-sm font-medium">{{ $doc->name }}</a>
                        <span class="text-xs text-slate-500 ml-2">{{ $doc->file_type }} - {{ number_format($doc->file_size / 1024, 1) }} KB</span>
                    </div>
                    <label class="flex items-center gap-2 text-sm cursor-pointer">
                        <input type="checkbox" name="remove_documents[]" value="{{ $doc->id }}" class="rounded border-slate-300 text-danger-500 focus:ring-danger-500"> Remove
                    </label>
                </div>
                @endforeach

                <template x-for="(doc, index) in documents" :key="index">
                    <div class="flex items-center gap-3 p-3 bg-slate-100 dark:bg-slate-700/40 rounded-xl">
                        <input type="file" :name="'documents['+index+']'" class="input flex-1">
                        <button type="button" @click="removeDocument(index)" class="btn-danger btn-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </template>
                <p x-show="documents.length === 0 && {{ ($customer->documents->count() ?? 0) }} === 0" class="text-sm text-slate-500 text-center py-4">No documents uploaded yet.</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Remarks</h3>
            </div>
            <div class="card-body">
                <textarea name="remarks" rows="3" class="input" placeholder="Any additional notes...">{{ old('remarks', $customer->remarks) }}</textarea>
                @error('remarks')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Customer</button>
            <a href="{{ route('customers.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('customerForm', () => ({
            popId: '{{ old('pop_id', $customer->pop_id) }}',
            areaId: '{{ old('area_id', $customer->area_id) }}',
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
