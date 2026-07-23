@extends('layouts.app')

@section('title', 'Edit Profile - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('hotspot.profiles.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Profile</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update profile: {{ $profile->name }}</p>
        </div>
    </div>

    <form action="{{ route('hotspot.profiles.update', $profile) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Profile Details</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $profile->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Rate Limit</label>
                    <input type="text" name="rate_limit" value="{{ old('rate_limit', $profile->rate_limit) }}" placeholder="e.g. 2M/2M" class="input @error('rate_limit') input-error @enderror">
                    @error('rate_limit')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Session Timeout</label>
                    <input type="text" name="session_timeout" value="{{ old('session_timeout', $profile->session_timeout) }}" placeholder="e.g. 01:00:00" class="input @error('session_timeout') input-error @enderror">
                    @error('session_timeout')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Idle Timeout</label>
                    <input type="text" name="idle_timeout" value="{{ old('idle_timeout', $profile->idle_timeout) }}" placeholder="e.g. 00:15:00" class="input @error('idle_timeout') input-error @enderror">
                    @error('idle_timeout')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', $profile->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $profile->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Description</label>
                    <textarea name="description" rows="3" class="input @error('description') input-error @enderror" placeholder="Optional description...">{{ old('description', $profile->description) }}</textarea>
                    @error('description')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Profile</button>
            <a href="{{ route('hotspot.profiles.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
