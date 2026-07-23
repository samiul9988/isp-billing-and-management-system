@extends('layouts.app')

@section('title', 'Edit Role - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('users.roles.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Role</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $role->name }}</p>
        </div>
    </div>

    <form action="{{ route('users.roles.update', $role) }}" method="POST">
        @csrf @method('PUT')
        <div class="card">
            <div class="card-body space-y-4">
                <div>
                    <label class="label">Role Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $role->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card mt-6">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Permissions</h3>
            </div>
            <div class="card-body space-y-6">
                @php
                    $rolePermissions = $role->permissions->pluck('name')->toArray();
                    $modules = [
                        'customers' => ['view', 'create', 'edit', 'delete'],
                        'packages' => ['view', 'create', 'edit', 'delete'],
                        'billing' => ['view', 'generate', 'collect', 'history'],
                        'payments' => ['view', 'create', 'history'],
                        'tickets' => ['view', 'create', 'assign', 'manage'],
                        'leads' => ['view', 'create', 'edit', 'delete', 'convert'],
                        'users' => ['view', 'create', 'edit', 'delete'],
                        'roles' => ['view', 'create', 'edit', 'delete'],
                        'settings' => ['view', 'edit'],
                        'reports' => ['view', 'export'],
                        'inventory' => ['view', 'manage'],
                        'network' => ['view', 'manage'],
                    ];
                @endphp

                @foreach($modules as $module => $perms)
                <div class="bg-slate-50 dark:bg-slate-700/30 rounded-xl p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-200 uppercase">{{ $module }}</h4>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="this.closest('.bg-slate-50').querySelectorAll('input[type=checkbox]').forEach(cb => cb.checked = true)" class="text-xs text-primary-600 hover:underline dark:text-primary-400">Select All</button>
                            <span class="text-xs text-slate-400">|</span>
                            <button type="button" onclick="this.closest('.bg-slate-50').querySelectorAll('input[type=checkbox]').forEach(cb => cb.checked = false)" class="text-xs text-danger-600 hover:underline dark:text-danger-400">Deselect All</button>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        @foreach($perms as $perm)
                            <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300 cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="{{ $module }}.{{ $perm }}" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600" {{ in_array($module.'.'.$perm, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                {{ ucfirst($perm) }}
                            </label>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            <div class="card-footer flex items-center gap-3">
                <button type="submit" class="btn-primary">Update Role</button>
                <a href="{{ route('users.roles.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
