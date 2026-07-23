@extends('layouts.app')

@section('title', 'Edit Area - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('network.areas.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Area</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update area: {{ $area->name }}</p>
        </div>
    </div>

    <form action="{{ route('network.areas.update', $area) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Area Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">POP Branch <span class="text-danger-500">*</span></label>
                    <select name="pop_id" class="input @error('pop_id') input-error @enderror" required>
                        <option value="">Select POP Branch</option>
                        @foreach($popBranches ?? [] as $popBranch)
                            <option value="{{ $popBranch->id }}" {{ old('pop_id', $area->pop_id) == $popBranch->id ? 'selected' : '' }}>{{ $popBranch->name }} ({{ $popBranch->code }})</option>
                        @endforeach
                    </select>
                    @error('pop_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Area Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $area->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Code <span class="text-danger-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $area->code) }}" class="input @error('code') input-error @enderror" required>
                    @error('code')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', $area->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $area->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Area</button>
            <a href="{{ route('network.areas.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
