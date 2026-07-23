@extends('layouts.app')

@section('title', 'Bulk Create Users - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="bulkCreate">
    <div class="flex items-center gap-4">
        <a href="{{ route('hotspot.users.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Bulk Create Users</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Generate multiple hotspot user accounts at once</p>
        </div>
    </div>

    <form action="{{ route('hotspot.users.bulk') }}" method="POST" class="space-y-6">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Bulk Generation Settings</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Profile <span class="text-danger-500">*</span></label>
                    <select name="profile_id" x-model="profileId" class="input @error('profile_id') input-error @enderror" required>
                        <option value="">Select Profile</option>
                        @foreach($profiles ?? [] as $profile)
                            <option value="{{ $profile->id }}" {{ old('profile_id') == $profile->id ? 'selected' : '' }}>{{ $profile->name }}</option>
                        @endforeach
                    </select>
                    @error('profile_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Prefix <span class="text-danger-500">*</span></label>
                    <input type="text" name="prefix" x-model="prefix" value="{{ old('prefix') }}" placeholder="e.g. hs-user" class="input @error('prefix') input-error @enderror" required>
                    @error('prefix')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Number of Users <span class="text-danger-500">*</span></label>
                    <input type="number" name="count" x-model="count" value="{{ old('count', 10) }}" min="1" max="1000" class="input @error('count') input-error @enderror" required>
                    @error('count')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Password Pattern</label>
                    <input type="text" name="password_pattern" x-model="passwordPattern" value="{{ old('password_pattern', 'auto') }}" placeholder="'auto' for random, or a fixed pattern" class="input @error('password_pattern') input-error @enderror">
                    @error('password_pattern')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Preview</h3>
            </div>
            <div class="card-body">
                <p class="text-sm text-slate-500 mb-3">These usernames will be generated:</p>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-8 gap-2 max-h-48 overflow-y-auto">
                    <template x-for="i in Math.min(count || 0, 50)" :key="i">
                        <span class="px-3 py-1.5 text-xs font-mono bg-slate-100 dark:bg-slate-700 rounded-lg text-slate-700 dark:text-slate-300" x-text="(prefix || 'user') + '-' + String(i).padStart(3, '0')"></span>
                    </template>
                    <p x-show="count > 50" class="col-span-full text-xs text-slate-400">...and <span x-text="count - 50"></span> more</p>
                    <p x-show="!count || !prefix" class="col-span-full text-center py-4 text-slate-500">Fill in the prefix and count to preview usernames.</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Generate Users</button>
            <a href="{{ route('hotspot.users.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
