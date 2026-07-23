@extends('layouts.app')

@section('title', 'Ticket Detail - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="ticketShow">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('tickets.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Ticket {{ $ticket->ticket_no }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">Created {{ $ticket->created_at->diffForHumans() }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <button @click="showStatusModal = true" class="btn-primary btn-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182"/></svg>
                Update Status
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Issue Details</h3>
                </div>
                <div class="card-body">
                    <div class="prose prose-sm dark:prose-invert max-w-none">
                        <p>{{ $ticket->issues }}</p>
                    </div>
                </div>
            </div>

            @if($ticket->actual_work)
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Actual Work Done</h3>
                </div>
                <div class="card-body">
                    <p class="text-sm text-slate-700 dark:text-slate-300">{{ $ticket->actual_work }}</p>
                </div>
            </div>
            @endif

            @if($ticket->note)
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Internal Notes</h3>
                </div>
                <div class="card-body">
                    <p class="text-sm text-slate-700 dark:text-slate-300">{{ $ticket->note }}</p>
                </div>
            </div>
            @endif

            @if($ticket->attachments->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Attachments ({{ $ticket->attachments->count() }})</h3>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach($ticket->attachments as $attachment)
                        <a href="{{ Storage::url($attachment->file_path) }}" target="_blank" class="flex items-center gap-2 p-3 bg-slate-50 dark:bg-slate-700/30 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700 text-sm">
                            <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                            {{ $attachment->name ?? 'Attachment' }}
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Ticket Status</h3>
                </div>
                <div class="card-body space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Status</span>
                        @if($ticket->status === 'pending')
                            <span class="badge-warning">Pending</span>
                        @elseif($ticket->status === 'in_progress')
                            <span class="badge-primary">In Progress</span>
                        @elseif($ticket->status === 'completed')
                            <span class="badge-success">Completed</span>
                        @else
                            <span class="badge-slate">{{ ucfirst($ticket->status) }}</span>
                        @endif
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Priority</span>
                        @if($ticket->priority === 'high')
                            <span class="badge-danger">High</span>
                        @elseif($ticket->priority === 'medium')
                            <span class="badge-warning">Medium</span>
                        @else
                            <span class="badge-slate">Low</span>
                        @endif
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <span class="text-sm text-slate-500">Progress</span>
                            <span class="text-sm font-semibold">{{ $ticket->percentage }}%</span>
                        </div>
                        <div class="w-full h-2 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all {{ $ticket->percentage >= 100 ? 'bg-success-500' : ($ticket->percentage >= 50 ? 'bg-primary-500' : 'bg-warning-500') }}" style="width: {{ $ticket->percentage }}%"></div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Assigned To</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">{{ $ticket->assignedTo->name ?? 'Unassigned' }}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Customer Info</h3>
                </div>
                <div class="card-body space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Name</span>
                        <a href="{{ route('customers.show', $ticket->customer) }}" class="text-sm font-medium text-primary-600 hover:underline">{{ $ticket->customer->fullname ?? 'N/A' }}</a>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Phone</span>
                        <span class="text-sm">{{ $ticket->customer->phone ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">POP</span>
                        <span class="text-sm">{{ $ticket->pop->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Area</span>
                        <span class="text-sm">{{ $ticket->area->name ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-500">Complaint Type</span>
                        <span class="badge-slate">{{ $ticket->complainType->name ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body space-y-2 text-xs text-slate-500">
                    <div class="flex justify-between">
                        <span>Started</span>
                        <span>{{ $ticket->started_at?->format('M d, Y h:i A') ?? 'Not started' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Completed</span>
                        <span>{{ $ticket->completed_at?->format('M d, Y h:i A') ?? 'Not completed' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Created</span>
                        <span>{{ $ticket->created_at->format('M d, Y h:i A') }}</span>
                    </div>
                </div>
            </div>

            {{-- Status Update Form --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Update Progress</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('tickets.update', $ticket) }}" method="POST" class="space-y-3">
                        @csrf @method('PUT')
                        <div>
                            <label class="label text-xs">Status</label>
                            <select name="status" class="input">
                                <option value="pending" {{ $ticket->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ $ticket->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </div>
                        <div>
                            <label class="label text-xs">Progress (%)</label>
                            <input type="range" name="percentage" value="{{ $ticket->percentage }}" min="0" max="100" class="w-full accent-primary-600">
                            <div class="text-xs text-center text-slate-500">{{ $ticket->percentage }}%</div>
                        </div>
                        <div>
                            <label class="label text-xs">Actual Work</label>
                            <textarea name="actual_work" rows="2" class="input" placeholder="What was done...">{{ $ticket->actual_work }}</textarea>
                        </div>
                        <div>
                            <label class="label text-xs">Assigned To</label>
                            <select name="assigned_to" class="input">
                                <option value="">Unassigned</option>
                                @foreach($users ?? [] as $user)
                                    <option value="{{ $user->id }}" {{ $ticket->assigned_to == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn-primary btn-sm w-full">Update Ticket</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
