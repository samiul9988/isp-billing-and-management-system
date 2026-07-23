@extends('layouts.app')

@section('title', 'Change Password - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="max-w-lg space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Change Password</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update your account password</p>
    </div>

    <form action="{{ route('settings.password.update') }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-body space-y-4">
                <div>
                    <label class="label">Current Password <span class="text-danger-500">*</span></label>
                    <input type="password" name="current_password" class="input @error('current_password') input-error @enderror" required>
                    @error('current_password')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">New Password <span class="text-danger-500">*</span></label>
                    <input type="password" name="password" class="input @error('password') input-error @enderror" required>
                    @error('password')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Confirm New Password <span class="text-danger-500">*</span></label>
                    <input type="password" name="password_confirmation" class="input" required>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn-primary">Update Password</button>
            </div>
        </div>
    </form>
</div>
@endsection
