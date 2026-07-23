@extends('layouts.app')

@section('title', 'Convert Lead to Customer - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('crm.leads.show', $lead) }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Convert Lead to Customer</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $lead->full_name }} &mdash; {{ $lead->phone }}</p>
        </div>
    </div>

    <form action="{{ route('crm.leads.convert', $lead) }}" method="POST" class="space-y-6">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Customer Information</h3>
                <p class="text-xs text-slate-400">Pre-filled from lead data. Review and update as needed.</p>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Full Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="fullname" value="{{ old('fullname', $lead->full_name) }}" class="input @error('fullname') input-error @enderror" required>
                    @error('fullname')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Username <span class="text-danger-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username', \Illuminate\Support\Str::slug($lead->full_name)) }}" class="input @error('username') input-error @enderror" required>
                    @error('username')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Phone <span class="text-danger-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $lead->phone) }}" class="input @error('phone') input-error @enderror" required>
                    @error('phone')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $lead->email) }}" class="input @error('email') input-error @enderror">
                    @error('email')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Password <span class="text-danger-500">*</span></label>
                    <input type="text" name="password" value="{{ old('password') }}" class="input @error('password') input-error @enderror" required placeholder="Set customer password">
                    @error('password')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">National ID</label>
                    <input type="text" name="national_id" value="{{ old('national_id') }}" class="input @error('national_id') input-error @enderror">
                    @error('national_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Address</label>
                    <textarea name="address" rows="2" class="input @error('address') input-error @enderror">{{ old('address', $lead->address) }}</textarea>
                    @error('address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Service Setup</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="label">Package <span class="text-danger-500">*</span></label>
                    <select name="package_id" class="input @error('package_id') input-error @enderror" required>
                        <option value="">Select Package</option>
                        @foreach($packages ?? [] as $package)
                            <option value="{{ $package->id }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>{{ $package->name }} - ${{ number_format($package->price ?? 0, 2) }}</option>
                        @endforeach
                    </select>
                    @error('package_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">POP / Branch</label>
                    <select name="pop_id" class="input @error('pop_id') input-error @enderror">
                        <option value="">Select POP</option>
                        @foreach($pops ?? [] as $pop)
                            <option value="{{ $pop->id }}" {{ old('pop_id') == $pop->id ? 'selected' : '' }}>{{ $pop->name }}</option>
                        @endforeach
                    </select>
                    @error('pop_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Area</label>
                    <select name="area_id" class="input @error('area_id') input-error @enderror">
                        <option value="">Select Area</option>
                        @foreach($areas ?? [] as $area)
                            <option value="{{ $area->id }}" {{ old('area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                        @endforeach
                    </select>
                    @error('area_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">IP Address</label>
                    <input type="text" name="ip_address" value="{{ old('ip_address') }}" class="input @error('ip_address') input-error @enderror" placeholder="e.g. 192.168.1.100">
                    @error('ip_address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">MAC Address</label>
                    <input type="text" name="mac_address" value="{{ old('mac_address') }}" class="input @error('mac_address') input-error @enderror" placeholder="e.g. AA:BB:CC:DD:EE:FF">
                    @error('mac_address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Connection Date</label>
                    <input type="date" name="connection_date" value="{{ old('connection_date', now()->format('Y-m-d')) }}" class="input @error('connection_date') input-error @enderror">
                    @error('connection_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Notes</h3>
            </div>
            <div class="card-body">
                <textarea name="notes" rows="3" class="input @error('notes') input-error @enderror" placeholder="Additional notes about this conversion...">{{ old('notes') }}</textarea>
                @error('notes')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary" onclick="return confirm('Convert this lead to a customer?')">Convert to Customer</button>
            <a href="{{ route('crm.leads.show', $lead) }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
