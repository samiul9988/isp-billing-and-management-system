@extends('layouts.app')

@section('title', 'Deal Stages - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="dealStagesIndex">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Deal Stages</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage pipeline stages for deals</p>
        </div>
        <a href="{{ route('crm.deal-stages.create') }}" class="btn-primary">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Add Stage
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <p class="text-xs text-slate-500">Drag and drop to reorder stages</p>
        </div>
        <div class="table-container">
            <table class="table" x-data="{ draggedIndex: null }">
                <thead>
                    <tr>
                        <th class="w-10"></th>
                        <th>Name</th>
                        <th>Order</th>
                        <th>Color</th>
                        <th>Deals Count</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="sortable-stages">
                    @forelse($dealStages ?? [] as $stage)
                    <tr class="cursor-grab active:cursor-grabbing"
                        draggable="true"
                        @dragstart="draggedIndex = {{ $loop->index }}"
                        @dragover.prevent
                        @drop.prevent="handleReorder($event, {{ $stage->id }}, {{ $loop->index }})">
                        <td>
                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h16M4 16h16"/>
                            </svg>
                        </td>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $stage->name }}</td>
                        <td>{{ $stage->order }}</td>
                        <td>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-4 h-4 rounded-full flex-shrink-0" style="background-color: {{ $stage->color ?? '#6366f1' }}"></span>
                                <span class="text-xs text-slate-500">{{ $stage->color ?? 'N/A' }}</span>
                            </span>
                        </td>
                        <td><span class="badge-primary">{{ $stage->deals_count ?? 0 }}</span></td>
                        <td>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('crm.deal-stages.edit', $stage) }}" class="btn-icon btn-sm bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/40" title="Edit">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                </a>
                                <button @click="confirmDelete('{{ $stage->id }}', '{{ addslashes($stage->name) }}')" class="btn-icon btn-sm bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40" title="Delete">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                                <form id="delete-form-{{ $stage->id }}" action="{{ route('crm.deal-stages.destroy', $stage) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-12 text-slate-500">No deal stages defined yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dealStagesIndex', () => ({
            draggedIndex: null,

            handleReorder(event, stageId, toIndex) {
                const rows = Array.from(document.querySelectorAll('#sortable-stages tr'));
                const fromIndex = this.draggedIndex;
                if (fromIndex === toIndex) return;

                const orders = [];
                rows.forEach((row, i) => {
                    const id = row.getAttribute('data-stage-id') || stageId;
                    orders.push({ id: id, order: i + 1 });
                });

                fetch('{{ route("crm.deal-stages.index") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ orders }),
                }).then(() => window.location.reload());
            },

            confirmDelete(id, name) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: `Delete stage "${name}"?`,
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
