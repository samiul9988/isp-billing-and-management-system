@extends('layouts.app')

@section('title', 'Loans - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="loansIndex">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Employee Loans</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Manage employee loan records</p>
        </div>
        <a href="{{ route('hr.loans.create') }}" class="btn-primary">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Apply Loan
        </a>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Amount</th>
                        <th>Interest</th>
                        <th>Total Payable</th>
                        <th>Installments</th>
                        <th>Monthly</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans ?? [] as $loan)
                    <tr>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $loan->employee->full_name ?? 'N/A' }}</td>
                        <td class="font-mono text-sm">{{ number_format($loan->amount ?? 0, 2) }}</td>
                        <td class="text-sm">{{ $loan->interest_rate ?? 0 }}%</td>
                        <td class="font-mono text-sm">{{ number_format($loan->total_payable ?? 0, 2) }}</td>
                        <td class="text-sm">{{ $loan->paid_installments ?? 0 }} / {{ $loan->total_installments ?? 0 }}</td>
                        <td class="font-mono text-sm">{{ number_format($loan->monthly_installment ?? 0, 2) }}</td>
                        <td>
                            @if(($loan->status ?? '') === 'active')
                                <span class="badge-primary">Active</span>
                            @elseif(($loan->status ?? '') === 'completed')
                                <span class="badge-success">Completed</span>
                            @else
                                <span class="badge-slate">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('hr.loans.edit', $loan) }}" class="btn-icon btn-sm bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/40">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                </a>
                                <button @click="confirmDelete('{{ $loan->id }}', '{{ $loan->employee->full_name ?? '' }}')" class="btn-icon btn-sm bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                </button>
                                <form id="delete-form-{{ $loan->id }}" action="{{ route('hr.loans.destroy', $loan) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-12 text-slate-500">No loan records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($loans) && $loans->hasPages())
        <div class="card-footer">{{ $loans->links() }}</div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('loansIndex', () => ({
            confirmDelete(id, name) {
                Swal.fire({title: 'Are you sure?', text: `Delete loan record?`, icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc2626', cancelButtonColor: '#64748b', confirmButtonText: 'Yes, delete it!',
                }).then((result) => { if (result.isConfirmed) document.getElementById(`delete-form-${id}`).submit(); });
            }
        }));
    });
</script>
@endpush
