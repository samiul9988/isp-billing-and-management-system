@extends('layouts.app')

@section('title', 'Edit Upstream Provider - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('bandwidth.upstreams.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Upstream Provider</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update upstream: {{ $upstream->name }}</p>
        </div>
    </div>

    <form action="{{ route('bandwidth.upstreams.update', $upstream) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Provider Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $upstream->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Company</label>
                    <input type="text" name="company" value="{{ old('company', $upstream->company) }}" class="input @error('company') input-error @enderror">
                    @error('company')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $upstream->phone) }}" class="input @error('phone') input-error @enderror">
                    @error('phone')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $upstream->email) }}" class="input @error('email') input-error @enderror">
                    @error('email')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', $upstream->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $upstream->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Address</label>
                    <textarea name="address" rows="2" class="input @error('address') input-error @enderror" placeholder="Provider address...">{{ old('address', $upstream->address) }}</textarea>
                    @error('address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Notes</label>
                    <textarea name="notes" rows="2" class="input @error('notes') input-error @enderror" placeholder="Additional notes...">{{ old('notes', $upstream->notes) }}</textarea>
                    @error('notes')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Upstream</button>
            <a href="{{ route('bandwidth.upstreams.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
