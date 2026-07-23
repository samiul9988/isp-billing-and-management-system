@extends('layouts.app')

@section('title', 'Add Lead - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('crm.leads.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Add New Lead</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Create a new sales lead or prospect</p>
        </div>
    </div>

    <form action="{{ route('crm.leads.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Lead Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Full Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" class="input @error('full_name') input-error @enderror" required>
                    @error('full_name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Phone <span class="text-danger-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="input @error('phone') input-error @enderror" required>
                    @error('phone')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="input @error('email') input-error @enderror">
                    @error('email')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Address</label>
                    <textarea name="address" rows="2" class="input">{{ old('address') }}</textarea>
                    @error('address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Service Interest</label>
                    <select name="service_interest" class="input @error('service_interest') input-error @enderror">
                        <option value="">Select Service</option>
                        <option value="Broadband Internet" {{ old('service_interest') === 'Broadband Internet' ? 'selected' : '' }}>Broadband Internet</option>
                        <option value="Dedicated Internet" {{ old('service_interest') === 'Dedicated Internet' ? 'selected' : '' }}>Dedicated Internet</option>
                        <option value="Bandwidth" {{ old('service_interest') === 'Bandwidth' ? 'selected' : '' }}>Bandwidth</option>
                        <option value="IPTV" {{ old('service_interest') === 'IPTV' ? 'selected' : '' }}>IPTV</option>
                        <option value="IP Telephony" {{ old('service_interest') === 'IP Telephony' ? 'selected' : '' }}>IP Telephony</option>
                    </select>
                    @error('service_interest')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Source</label>
                    <select name="source" class="input @error('source') input-error @enderror">
                        <option value="">Select Source</option>
                        <option value="Website" {{ old('source') === 'Website' ? 'selected' : '' }}>Website</option>
                        <option value="Facebook" {{ old('source') === 'Facebook' ? 'selected' : '' }}>Facebook</option>
                        <option value="Referral" {{ old('source') === 'Referral' ? 'selected' : '' }}>Referral</option>
                        <option value="Walk-in" {{ old('source') === 'Walk-in' ? 'selected' : '' }}>Walk-in</option>
                        <option value="Phone Call" {{ old('source') === 'Phone Call' ? 'selected' : '' }}>Phone Call</option>
                        <option value="Campaign" {{ old('source') === 'Campaign' ? 'selected' : '' }}>Campaign</option>
                        <option value="Other" {{ old('source') === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('source')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Campaign Source</label>
                    <input type="text" name="campaign_source" value="{{ old('campaign_source') }}" class="input @error('campaign_source') input-error @enderror" placeholder="e.g. Summer Promo 2026">
                    @error('campaign_source')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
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
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="new" {{ old('status') === 'new' ? 'selected' : '' }}>New</option>
                        <option value="contacted" {{ old('status') === 'contacted' ? 'selected' : '' }}>Contacted</option>
                        <option value="qualified" {{ old('status') === 'qualified' ? 'selected' : '' }}>Qualified</option>
                        <option value="won" {{ old('status') === 'won' ? 'selected' : '' }}>Won</option>
                        <option value="lost" {{ old('status') === 'lost' ? 'selected' : '' }}>Lost</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Priority</label>
                    <select name="priority" class="input @error('priority') input-error @enderror">
                        <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                    </select>
                    @error('priority')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Interest Level</label>
                    <select name="interest_level" class="input @error('interest_level') input-error @enderror">
                        <option value="">Select Level</option>
                        <option value="cold" {{ old('interest_level') === 'cold' ? 'selected' : '' }}>Cold</option>
                        <option value="warm" {{ old('interest_level') === 'warm' ? 'selected' : '' }}>Warm</option>
                        <option value="hot" {{ old('interest_level') === 'hot' ? 'selected' : '' }}>Hot</option>
                    </select>
                    @error('interest_level')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Lead Score</label>
                    <input type="number" name="lead_score" value="{{ old('lead_score', 0) }}" class="input @error('lead_score') input-error @enderror" min="0" max="100">
                    @error('lead_score')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Estimated Close Date</label>
                    <input type="date" name="estimated_close_date" value="{{ old('estimated_close_date') }}" class="input @error('estimated_close_date') input-error @enderror">
                    @error('estimated_close_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Assign To</label>
                    <select name="assigned_to" class="input @error('assigned_to') input-error @enderror">
                        <option value="">Unassigned</option>
                        @foreach($users ?? [] as $user)
                            <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('assigned_to')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-center gap-3 pt-5">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="follow_up_required" value="1" {{ old('follow_up_required') ? 'checked' : '' }} class="sr-only peer">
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
                    <textarea name="feedback" rows="3" class="input" placeholder="Customer feedback...">{{ old('feedback') }}</textarea>
                    @error('feedback')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Internal Notes</label>
                    <textarea name="internal_notes" rows="3" class="input" placeholder="Internal team notes...">{{ old('internal_notes') }}</textarea>
                    @error('internal_notes')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Create Lead</button>
            <a href="{{ route('crm.leads.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
