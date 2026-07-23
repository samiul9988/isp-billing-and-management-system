@extends('layouts.app')

@section('title', 'Edit Designation - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('hr.designations.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Designation</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update: {{ $designation->name }}</p>
        </div>
    </div>

    <form action="{{ route('hr.designations.update', $designation) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Designation Details</h3>
            </div>
            <div class="card-body space-y-4">
                <div>
                    <label class="label">Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $designation->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Department</label>
                    <select name="department_id" class="input @error('department_id') input-error @enderror">
                        <option value="">Select Department</option>
                        @foreach($departments ?? [] as $department)
                            <option value="{{ $department->id }}" {{ old('department_id', $designation->department_id) == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Description</label>
                    <textarea name="description" rows="3" class="input @error('description') input-error @enderror">{{ old('description', $designation->description) }}</textarea>
                    @error('description')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Designation</button>
            <a href="{{ route('hr.designations.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
