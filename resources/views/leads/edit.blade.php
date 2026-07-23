@extends('layouts.app')

@section('title', 'Edit Lead - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('crm.leads.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Lead</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $lead->full_name }}</p>
        </div>
    </div>

    <form action="{{ route('crm.leads.update', $lead) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Lead Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Full Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="full_name" value="{{ old('full_name', $lead->full_name) }}" class="input @error('full_name') input-error @enderror" required>
                    @error('full_name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Phone <span class="text-danger-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $lead->phone) }}" class="input @error('phone') input-error @enderror" required>
                    @error('phone')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $lead->email) }}" class="input @error('email') input-error @enderror">
                    @error('email')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Address</label>
                    <textarea name="address" rows="2" class="input">{{ old('address', $lead->address) }}</textarea>
                    @error('address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Service Interest</label>
                    <select name="service_interest" class="input">
                        <option value="">Select Service</option>
                        @foreach(['Broadband Internet', 'Dedicated Internet', 'Bandwidth', 'IPTV', 'IP Telephony'] as $svc)
                            <option value="{{ $svc }}" {{ old('service_interest', $lead->service_interest) === $svc ? 'selected' : '' }}>{{ $svc }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Source</label>
                    <select name="source" class="input">
                        <option value="">Select Source</option>
                        @foreach(['Website', 'Facebook', 'Referral', 'Walk-in', 'Phone Call', 'Campaign', 'Other'] as $src)
                            <option value="{{ $src }}" {{ old('source', $lead->source) === $src ? 'selected' : '' }}>{{ $src }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Campaign Source</label>
                    <input type="text" name="campaign_source" value="{{ old('campaign_source', $lead->campaign_source) }}" class="input">
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Lead Status & Assignment</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input">
                        @foreach(['new', 'contacted', 'qualified', 'won', 'lost'] as $st)
                            <option value="{{ $st }}" {{ old('status', $lead->status) === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Priority</label>
                    <select name="priority" class="input">
                        @foreach(['low', 'medium', 'high'] as $pr)
                            <option value="{{ $pr }}" {{ old('priority', $lead->priority) === $pr ? 'selected' : '' }}>{{ ucfirst($pr) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Interest Level</label>
                    <select name="interest_level" class="input">
                        <option value="">Select Level</option>
                        @foreach(['cold', 'warm', 'hot'] as $il)
                            <option value="{{ $il }}" {{ old('interest_level', $lead->interest_level) === $il ? 'selected' : '' }}>{{ ucfirst($il) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Lead Score</label>
                    <input type="number" name="lead_score" value="{{ old('lead_score', $lead->lead_score) }}" class="input" min="0" max="100">
                </div>
                <div>
                    <label class="label">Estimated Close Date</label>
                    <input type="date" name="estimated_close_date" value="{{ old('estimated_close_date', $lead->estimated_close_date?->format('Y-m-d')) }}" class="input">
                </div>
                <div>
                    <label class="label">Assign To</label>
                    <select name="assigned_to" class="input">
                        <option value="">Unassigned</option>
                        @foreach($users ?? [] as $user)
                            <option value="{{ $user->id }}" {{ old('assigned_to', $lead->assigned_to) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-3 pt-5">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="follow_up_required" value="1" {{ old('follow_up_required', $lead->follow_up_required) ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-primary-500/20 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-primary-600"></div>
                    </label>
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Follow Up Required</span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Notes</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">Feedback</label>
                    <textarea name="feedback" rows="3" class="input" placeholder="Customer feedback...">{{ old('feedback', $lead->feedback) }}</textarea>
                </div>
                <div>
                    <label class="label">Internal Notes</label>
                    <textarea name="internal_notes" rows="3" class="input" placeholder="Internal team notes...">{{ old('internal_notes', $lead->internal_notes) }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Lead</button>
            <a href="{{ route('crm.leads.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
