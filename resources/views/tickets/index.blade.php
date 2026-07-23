@extends('layouts.app')

@section('title', 'Tickets - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="ticketsIndex">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Tickets</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage customer support tickets</p>
        </div>
        <a href="{{ route('tickets.create') }}" class="btn-primary">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Create Ticket
        </a>
    </div>

    <div class="card">
        <div class="card-header p-0 border-0">
            <div class="flex overflow-x-auto border-b border-slate-200/60 dark:border-slate-700">
                @php
                    $tabs = ['all' => 'All', 'pending' => 'Pending', 'in_progress' => 'In Progress', 'completed' => 'Completed'];
                    $activeTab = request('status', 'all');
                @endphp
                @foreach($tabs as $key => $label)
                <a href="?status={{ $key }}" class="px-6 py-3 text-sm font-medium whitespace-nowrap border-b-2 transition-colors {{ $activeTab === $key ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-300' }}">
                    {{ $label }}
                    @if(isset($counts[$key]))
                        <span class="ml-2 px-2 py-0.5 rounded-full text-xs {{ $activeTab === $key ? 'bg-primary-100 text-primary-600 dark:bg-primary-900/30 dark:text-primary-400' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300' }}">{{ $counts[$key] }}</span>
                    @endif
                </a>
                @endforeach
            </div>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Priority</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>POP</th>
                        <th>Area</th>
                        <th>Issue</th>
                        <th>Assigned To</th>
                        <th>Progress</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets ?? [] as $ticket)
                    <tr>
                        <td class="text-xs font-mono">{{ $ticket->ticket_no }}</td>
                        <td>
                            @if($ticket->status === 'pending')
                                <span class="badge-warning">Pending</span>
                            @elseif($ticket->status === 'in_progress')
                                <span class="badge-primary">In Progress</span>
                            @elseif($ticket->status === 'completed')
                                <span class="badge-success">Completed</span>
                            @else
                                <span class="badge-slate">{{ ucfirst($ticket->status) }}</span>
                            @endif
                        </td>
                        <td class="text-xs">{{ $ticket->created_at->format('M d, Y') }}</td>
                        <td>
                            @if($ticket->priority === 'high')
                                <span class="badge-danger">High</span>
                            @elseif($ticket->priority === 'medium')
                                <span class="badge-warning">Medium</span>
                            @else
                                <span class="badge-slate">Low</span>
                            @endif
                        </td>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $ticket->customer->fullname ?? 'N/A' }}</td>
                        <td>{{ $ticket->customer->phone ?? 'N/A' }}</td>
                        <td>{{ $ticket->pop->name ?? 'N/A' }}</td>
                        <td>{{ $ticket->area->name ?? 'N/A' }}</td>
                        <td class="max-w-xs truncate" title="{{ $ticket->issues }}">{{ Str::limit($ticket->issues, 30) }}</td>
                        <td>{{ $ticket->assignedTo->name ?? 'Unassigned' }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-20 h-2 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all {{ $ticket->percentage >= 100 ? 'bg-success-500' : ($ticket->percentage >= 50 ? 'bg-primary-500' : 'bg-warning-500') }}" style="width: {{ $ticket->percentage }}%"></div>
                                </div>
                                <span class="text-xs text-slate-500">{{ $ticket->percentage }}%</span>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('tickets.show', $ticket) }}" class="btn-icon btn-sm bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400 dark:hover:bg-emerald-900/40" title="View">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center py-12 text-slate-500">No tickets found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($tickets) && $tickets->hasPages())
        <div class="card-footer">
            {{ $tickets->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
