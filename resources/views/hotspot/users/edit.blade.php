@extends('layouts.app')

@section('title', 'Edit Hotspot User - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('hotspot.users.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Hotspot User</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update user: {{ $user->username }}</p>
        </div>
    </div>

    <form action="{{ route('hotspot.users.update', $user) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Account Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Username <span class="text-danger-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" class="input @error('username') input-error @enderror" required>
                    @error('username')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Password (leave blank to keep current)</label>
                    <input type="password" name="password" class="input @error('password') input-error @enderror">
                    @error('password')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Profile <span class="text-danger-500">*</span></label>
                    <select name="profile_id" class="input @error('profile_id') input-error @enderror" required>
                        <option value="">Select Profile</option>
                        @foreach($profiles ?? [] as $profile)
                            <option value="{{ $profile->id }}" {{ old('profile_id', $user->profile_id) == $profile->id ? 'selected' : '' }}>{{ $profile->name }}</option>
                        @endforeach
                    </select>
                    @error('profile_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Customer</label>
                    <select name="customer_id" class="input @error('customer_id') input-error @enderror">
                        <option value="">None</option>
                        @foreach($customers ?? [] as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', $user->customer_id) == $customer->id ? 'selected' : '' }}>{{ $customer->fullname }} ({{ $customer->username }})</option>
                        @endforeach
                    </select>
                    @error('customer_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input @error('phone') input-error @enderror">
                    @error('phone')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input @error('email') input-error @enderror">
                    @error('email')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Network Settings</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">MAC Address</label>
                    <input type="text" name="mac_address" value="{{ old('mac_address', $user->mac_address) }}" placeholder="e.g. 00:11:22:33:44:55" class="input @error('mac_address') input-error @enderror">
                    @error('mac_address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">IP Address</label>
                    <input type="text" name="ip_address" value="{{ old('ip_address', $user->ip_address) }}" class="input @error('ip_address') input-error @enderror">
                    @error('ip_address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Uptime Limit</label>
                    <input type="text" name="uptime_limit" value="{{ old('uptime_limit', $user->uptime_limit) }}" class="input @error('uptime_limit') input-error @enderror">
                    @error('uptime_limit')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Data Limit</label>
                    <input type="text" name="data_limit" value="{{ old('data_limit', $user->data_limit) }}" class="input @error('data_limit') input-error @enderror">
                    @error('data_limit')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Validity & Status</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Expiry Date</label>
                    <input type="datetime-local" name="expires_at" value="{{ old('expires_at', $user->expires_at?->format('Y-m-d\TH:i')) }}" class="input @error('expires_at') input-error @enderror">
                    @error('expires_at')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="disabled" {{ old('status', $user->status) === 'disabled' ? 'selected' : '' }}>Disabled</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update User</button>
            <a href="{{ route('hotspot.users.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
