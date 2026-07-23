@extends('layouts.app')

@section('title', 'Edit SMS Template - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('sms.templates.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit SMS Template</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update template: {{ $template->name }}</p>
        </div>
    </div>

    <form action="{{ route('sms.templates.update', $template) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Template Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div>
                    <label class="label">Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $template->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Type <span class="text-danger-500">*</span></label>
                    <select name="type" class="input @error('type') input-error @enderror" required>
                        <option value="">Select Type</option>
                        <option value="billing" {{ old('type', $template->type) === 'billing' ? 'selected' : '' }}>Billing</option>
                        <option value="promotion" {{ old('type', $template->type) === 'promotion' ? 'selected' : '' }}>Promotion</option>
                        <option value="notification" {{ old('type', $template->type) === 'notification' ? 'selected' : '' }}>Notification</option>
                        <option value="reminder" {{ old('type', $template->type) === 'reminder' ? 'selected' : '' }}>Reminder</option>
                    </select>
                    @error('type')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', $template->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $template->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <label class="label">Content <span class="text-danger-500">*</span></label>
                    <textarea name="content" rows="6" maxlength="480" class="input @error('content') input-error @enderror" required>{{ old('content', $template->content) }}</textarea>
                    <p class="text-xs text-slate-500 mt-1">
                        Placeholders: <code class="text-xs bg-slate-100 dark:bg-slate-700 px-1 py-0.5 rounded">{fullname}</code> <code class="text-xs bg-slate-100 dark:bg-slate-700 px-1 py-0.5 rounded">{phone}</code> <code class="text-xs bg-slate-100 dark:bg-slate-700 px-1 py-0.5 rounded">{package}</code> <code class="text-xs bg-slate-100 dark:bg-slate-700 px-1 py-0.5 rounded">{amount}</code> <code class="text-xs bg-slate-100 dark:bg-slate-700 px-1 py-0.5 rounded">{due_date}</code>
                    </p>
                    @error('content')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Template</button>
            <a href="{{ route('sms.templates.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
