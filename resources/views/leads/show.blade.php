@extends('layouts.app')

@section('title', 'Lead Detail - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('crm.leads.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $lead->full_name }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Lead #{{ $lead->id }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('crm.leads.edit', $lead) }}" class="btn-primary btn-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                Edit
            </a>
            @if($lead->status !== 'won')
            <a href="{{ route('crm.leads.convert', $lead) }}" class="btn-success btn-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Convert to Customer
            </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Lead Information</h3>
                </div>
                <div class="card-body grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Full Name</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $lead->full_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Phone</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $lead->phone }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Email</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $lead->email ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Service Interest</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $lead->service_interest ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Source</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $lead->source ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Campaign</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $lead->campaign_source ?? 'N/A' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs text-slate-500 dark:text-slate-400">Address</p>
                        <p class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $lead->address ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            @if($lead->feedback || $lead->internal_notes)
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Notes</h3>
                </div>
                <div class="card-body space-y-4">
                    @if($lead->feedback)
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">Feedback</p>
                        <p class="text-sm text-slate-700 dark:text-slate-300 bg-slate-50 dark:bg-slate-700/30 p-3 rounded-xl">{{ $lead->feedback }}</p>
                    </div>
                    @endif
                    @if($lead->internal_notes)
                    <div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mb-1">Internal Notes</p>
                        <p class="text-sm text-slate-700 dark:text-slate-300 bg-slate-50 dark:bg-slate-700/30 p-3 rounded-xl">{{ $lead->internal_notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Lead Status</h3>
                </div>
                <div class="card-body space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Status</span>
                        @if($lead->status === 'new')
                            <span class="badge-primary">New</span>
                        @elseif($lead->status === 'contacted')
                            <span class="badge-warning">Contacted</span>
                        @elseif($lead->status === 'qualified')
                            <span class="badge-success">Qualified</span>
                        @elseif($lead->status === 'won')
                            <span class="badge-success">Won</span>
                        @elseif($lead->status === 'lost')
                            <span class="badge-danger">Lost</span>
                        @else
                            <span class="badge-slate">{{ ucfirst($lead->status) }}</span>
                        @endif
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Priority</span>
                        @if($lead->priority === 'high')
                            <span class="badge-danger">High</span>
                        @elseif($lead->priority === 'medium')
                            <span class="badge-warning">Medium</span>
                        @else
                            <span class="badge-slate">Low</span>
                        @endif
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Interest Level</span>
                        <span class="badge-slate">{{ $lead->interest_level ? ucfirst($lead->interest_level) : 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Lead Score</span>
                        <span class="text-lg font-bold text-primary-600">{{ $lead->lead_score }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Assigned To</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">{{ $lead->assignedTo->name ?? 'Unassigned' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Estimated Close</span>
                        <span class="text-sm">{{ $lead->estimated_close_date?->format('M d, Y') ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">First Contacted</span>
                        <span class="text-sm">{{ $lead->first_contacted_at?->format('M d, Y') ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Last Contacted</span>
                        <span class="text-sm">{{ $lead->last_contacted_at?->format('M d, Y') ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Follow Up Count</span>
                        <span class="font-bold">{{ $lead->follow_up_count }}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body text-center text-sm text-slate-500">
                    Created {{ $lead->created_at->diffForHumans() }}<br>
                    Updated {{ $lead->updated_at->diffForHumans() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
