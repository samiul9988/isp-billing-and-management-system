@extends('layouts.app')

@section('title', 'Edit Deal - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('crm.deals.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Deal</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $deal->title }}</p>
        </div>
    </div>

    <form action="{{ route('crm.deals.update', $deal) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Deal Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Title <span class="text-danger-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $deal->title) }}" class="input @error('title') input-error @enderror" required>
                    @error('title')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Lead</label>
                    <select name="lead_id" class="input @error('lead_id') input-error @enderror">
                        <option value="">Select Lead</option>
                        @foreach($leads ?? [] as $lead)
                            <option value="{{ $lead->id }}" {{ old('lead_id', $deal->lead_id) == $lead->id ? 'selected' : '' }}>{{ $lead->full_name }} - {{ $lead->phone }}</option>
                        @endforeach
                    </select>
                    @error('lead_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Customer</label>
                    <select name="customer_id" class="input @error('customer_id') input-error @enderror">
                        <option value="">Select Customer</option>
                        @foreach($customers ?? [] as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', $deal->customer_id) == $customer->id ? 'selected' : '' }}>{{ $customer->name }} - {{ $customer->phone }}</option>
                        @endforeach
                    </select>
                    @error('customer_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Deal Stage <span class="text-danger-500">*</span></label>
                    <select name="deal_stage_id" class="input @error('deal_stage_id') input-error @enderror" required>
                        <option value="">Select Stage</option>
                        @foreach($dealStages ?? [] as $stage)
                            <option value="{{ $stage->id }}" {{ old('deal_stage_id', $deal->deal_stage_id) == $stage->id ? 'selected' : '' }}>{{ $stage->name }}</option>
                        @endforeach
                    </select>
                    @error('deal_stage_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Value ($) <span class="text-danger-500">*</span></label>
                    <input type="number" name="value" value="{{ old('value', $deal->value) }}" step="0.01" min="0" class="input @error('value') input-error @enderror" required>
                    @error('value')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Expected Close Date</label>
                    <input type="date" name="expected_close_date" value="{{ old('expected_close_date', $deal->expected_close_date?->format('Y-m-d')) }}" class="input @error('expected_close_date') input-error @enderror">
                    @error('expected_close_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Assign To</label>
                    <select name="assigned_to" class="input @error('assigned_to') input-error @enderror">
                        <option value="">Unassigned</option>
                        @foreach($users ?? [] as $user)
                            <option value="{{ $user->id }}" {{ old('assigned_to', $deal->assigned_to) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('assigned_to')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="open" {{ old('status', $deal->status) === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="won" {{ old('status', $deal->status) === 'won' ? 'selected' : '' }}>Won</option>
                        <option value="lost" {{ old('status', $deal->status) === 'lost' ? 'selected' : '' }}>Lost</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2 lg:col-span-3">
                    <label class="label">Notes</label>
                    <textarea name="notes" rows="4" class="input @error('notes') input-error @enderror" placeholder="Deal details, requirements, next steps...">{{ old('notes', $deal->notes) }}</textarea>
                    @error('notes')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Deal</button>
            <a href="{{ route('crm.deals.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
