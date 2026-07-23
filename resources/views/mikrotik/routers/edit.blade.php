@extends('layouts.app')

@section('title', 'Edit Router - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('mikrotik.routers.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Mikrotik Router</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update router: {{ $router->name }}</p>
        </div>
    </div>

    <form action="{{ route('mikrotik.routers.update', $router) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Router Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $router->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">IP Address <span class="text-danger-500">*</span></label>
                    <input type="text" name="ip_address" value="{{ old('ip_address', $router->ip_address) }}" class="input @error('ip_address') input-error @enderror" required>
                    @error('ip_address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Username <span class="text-danger-500">*</span></label>
                    <input type="text" name="username" value="{{ old('username', $router->username) }}" class="input @error('username') input-error @enderror" required>
                    @error('username')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Password</label>
                    <input type="password" name="password" class="input @error('password') input-error @enderror" placeholder="Leave blank to keep current">
                    @error('password')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">API Port</label>
                    <input type="number" name="api_port" value="{{ old('api_port', $router->api_port) }}" class="input @error('api_port') input-error @enderror">
                    @error('api_port')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">SSH Port</label>
                    <input type="number" name="ssh_port" value="{{ old('ssh_port', $router->ssh_port) }}" class="input @error('ssh_port') input-error @enderror">
                    @error('ssh_port')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', $router->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $router->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Router</button>
            <a href="{{ route('mikrotik.routers.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
