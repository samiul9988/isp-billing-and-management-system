@extends('layouts.app')

@section('title', 'Leads - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="leadsIndex">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Leads</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage sales leads and prospects</p>
        </div>
        <a href="{{ route('crm.leads.create') }}" class="btn-primary">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Add Lead
        </a>
    </div>

    <div class="card">
        <div class="card-header p-0 border-0">
            <div class="flex overflow-x-auto border-b border-slate-200/60 dark:border-slate-700">
                @php
                    $tabs = ['all' => 'All', 'new' => 'New', 'contacted' => 'Contacted', 'qualified' => 'Qualified', 'won' => 'Won', 'lost' => 'Lost'];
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
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Source</th>
                        <th>Service Interest</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Score</th>
                        <th>Assigned To</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads ?? [] as $lead)
                    <tr>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $lead->full_name }}</td>
                        <td>{{ $lead->phone }}</td>
                        <td><span class="badge-slate">{{ $lead->source ?? 'N/A' }}</span></td>
                        <td>{{ $lead->service_interest ?? 'N/A' }}</td>
                        <td>
                            @if($lead->priority === 'high')
                                <span class="badge-danger">High</span>
                            @elseif($lead->priority === 'medium')
                                <span class="badge-warning">Medium</span>
                            @else
                                <span class="badge-slate">Low</span>
                            @endif
                        </td>
                        <td>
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
                        </td>
                        <td>
                            @if($lead->lead_score >= 80)
                                <span class="badge-success">{{ $lead->lead_score }}</span>
                            @elseif($lead->lead_score >= 50)
                                <span class="badge-warning">{{ $lead->lead_score }}</span>
                            @else
                                <span class="badge-slate">{{ $lead->lead_score }}</span>
                            @endif
                        </td>
                        <td>{{ $lead->assignedTo->name ?? 'Unassigned' }}</td>
                        <td>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('crm.leads.show', $lead) }}" class="btn-icon btn-sm bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400 dark:hover:bg-emerald-900/40" title="View">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </a>
                                <a href="{{ route('crm.leads.edit', $lead) }}" class="btn-icon btn-sm bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/40" title="Edit">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                </a>
                                <button @click="confirmDelete('{{ $lead->id }}', '{{ addslashes($lead->full_name) }}')" class="btn-icon btn-sm bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40" title="Delete">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                                <form id="delete-form-{{ $lead->id }}" action="{{ route('crm.leads.destroy', $lead) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-12 text-slate-500">No leads found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($leads) && $leads->hasPages())
        <div class="card-footer">
            {{ $leads->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('leadsIndex', () => ({
            confirmDelete(id, name) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: `Delete lead "${name}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, delete it!',
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(`delete-form-${id}`).submit();
                    }
                });
            }
        }));
    });
</script>
@endpush
