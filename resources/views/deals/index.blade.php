@extends('layouts.app')

@section('title', 'Deals - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="dealsIndex">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Deals</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage and track your sales deals</p>
        </div>
        <div class="flex items-center gap-2">
            <button @click="viewMode = 'table'" :class="viewMode === 'table' ? 'btn-primary btn-sm' : 'btn-outline btn-sm'">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zm0 9.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zm0 9.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                Table
            </button>
            <button @click="viewMode = 'kanban'" :class="viewMode === 'kanban' ? 'btn-primary btn-sm' : 'btn-outline btn-sm'">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 4.5v15m6-15v15m-10.875 0h15.75c.621 0 1.125-.504 1.125-1.125V5.625c0-.621-.504-1.125-1.125-1.125H4.125C3.504 4.5 3 5.004 3 5.625v12.75c0 .621.504 1.125 1.125 1.125z"/></svg>
                Kanban
            </button>
            <a href="{{ route('crm.deals.create') }}" class="btn-primary">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Add Deal
            </a>
        </div>
    </div>

    <div x-show="viewMode === 'table'">
        <div class="card">
            <div class="card-header">
                <div class="flex items-center gap-3 w-full">
                    <div class="relative flex-1 max-w-sm">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                        <input type="search" placeholder="Search deals..." class="input pl-10 text-sm">
                    </div>
                    <select class="input text-sm w-36">
                        <option value="">All Stages</option>
                        @foreach($dealStages ?? [] as $stage)
                            <option value="{{ $stage->id }}">{{ $stage->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Lead / Customer</th>
                            <th>Stage</th>
                            <th>Value</th>
                            <th>Expected Close</th>
                            <th>Assigned To</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($deals ?? [] as $deal)
                        <tr>
                            <td class="font-medium text-slate-800 dark:text-slate-200">{{ $deal->title }}</td>
                            <td>
                                @if($deal->lead)
                                    <span class="badge-slate">Lead: {{ $deal->lead->full_name }}</span>
                                @elseif($deal->customer)
                                    <span class="badge-primary">Cust: {{ $deal->customer->name }}</span>
                                @else
                                    <span class="text-slate-400">N/A</span>
                                @endif
                            </td>
                            <td>
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-full text-xs font-medium" style="background-color: {{ $deal->dealStage->color ?? '#6366f1' }}20; color: {{ $deal->dealStage->color ?? '#6366f1' }}">
                                    <span class="w-2 h-2 rounded-full" style="background-color: {{ $deal->dealStage->color ?? '#6366f1' }}"></span>
                                    {{ $deal->dealStage->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td><span class="font-semibold text-slate-800 dark:text-slate-200">${{ number_format($deal->value, 2) }}</span></td>
                            <td class="text-xs">{{ $deal->expected_close_date?->format('M d, Y') ?? 'N/A' }}</td>
                            <td>{{ $deal->assignedTo->name ?? 'Unassigned' }}</td>
                            <td>
                                @if($deal->status === 'open')
                                    <span class="badge-success">Open</span>
                                @elseif($deal->status === 'won')
                                    <span class="badge-success">Won</span>
                                @elseif($deal->status === 'lost')
                                    <span class="badge-danger">Lost</span>
                                @else
                                    <span class="badge-slate">{{ ucfirst($deal->status) }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('crm.deals.show', $deal) }}" class="btn-icon btn-sm bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400 dark:hover:bg-emerald-900/40" title="View">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </a>
                                    <a href="{{ route('crm.deals.edit', $deal) }}" class="btn-icon btn-sm bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/40" title="Edit">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                    </a>
                                    <button @click="confirmDelete('{{ $deal->id }}', '{{ addslashes($deal->title) }}')" class="btn-icon btn-sm bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40" title="Delete">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    </button>
                                    <form id="delete-form-{{ $deal->id }}" action="{{ route('crm.deals.destroy', $deal) }}" method="POST" class="hidden">
                                        @csrf @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-12 text-slate-500">No deals found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if(isset($deals) && $deals->hasPages())
            <div class="card-footer">
                {{ $deals->links() }}
            </div>
            @endif
        </div>
    </div>

    <div x-show="viewMode === 'kanban'">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 overflow-x-auto pb-4" x-data="{ draggedDeal: null }">
            @foreach($dealStages ?? [] as $stage)
            <div class="flex-shrink-0 w-full min-w-[280px]">
                <div class="card h-full">
                    <div class="card-header" style="border-left: 4px solid {{ $stage->color ?? '#6366f1' }}">
                        <div class="flex items-center justify-between w-full">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $stage->name }}</h3>
                            <span class="badge-slate text-xs">{{ $stage->deals->count() ?? 0 }}</span>
                        </div>
                    </div>
                    <div class="card-body space-y-3 min-h-[200px]"
                        @dragover.prevent
                        @drop.prevent="handleDrop($event, '{{ $stage->id }}')">
                        @forelse($stage->deals ?? [] as $deal)
                        <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 cursor-pointer hover:shadow-md transition-shadow"
                            draggable="true"
                            @dragstart="draggedDeal = '{{ $deal->id }}'">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <h4 class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ $deal->title }}</h4>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold text-primary-600">${{ number_format($deal->value, 2) }}</span>
                                <span class="text-xs text-slate-500">{{ $deal->expected_close_date?->format('M d') ?? 'N/A' }}</span>
                            </div>
                            <div class="flex items-center gap-2 mt-2">
                                <div class="w-6 h-6 rounded-full bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr($deal->assignedTo->name ?? 'U', 0, 1)) }}
                                </div>
                                <span class="text-xs text-slate-500">{{ $deal->assignedTo->name ?? 'Unassigned' }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="flex items-center justify-center h-32 text-xs text-slate-400 border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl">
                            Drop deals here
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dealsIndex', () => ({
            viewMode: 'table',
            draggedDeal: null,

            confirmDelete(id, title) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: `Delete deal "${title}"?`,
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
            },

            handleDrop(event, stageId) {
                Swal.fire({
                    title: 'Move Deal',
                    text: 'Move deal to this stage?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Move',
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/deals/${this.draggedDeal}/move-stage`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ deal_stage_id: stageId }),
                        }).then(() => window.location.reload());
                    }
                });
            }
        }));
    });
</script>
@endpush
