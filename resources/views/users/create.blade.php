@extends('layouts.app')

@section('title', 'Add User - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="max-w-lg space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('users.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Add New User</h1>
        </div>
    </div>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-body space-y-4">
                <div>
                    <label class="label">Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Email <span class="text-danger-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" class="input @error('email') input-error @enderror" required>
                    @error('email')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Password <span class="text-danger-500">*</span></label>
                    <input type="password" name="password" class="input @error('password') input-error @enderror" required>
                    @error('password')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Role <span class="text-danger-500">*</span></label>
                    <select name="role" class="input @error('role') input-error @enderror" required>
                        <option value="">Select Role</option>
                        @foreach($roles ?? [] as $role)
                            <option value="{{ $role->name }}" {{ old('role') === $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                        @endforeach
                    </select>
                    @error('role')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="card-footer flex items-center gap-3">
                <button type="submit" class="btn-primary">Create User</button>
                <a href="{{ route('users.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
