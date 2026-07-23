@extends('layouts.app')

@section('title', 'Backup & Restore - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="backupRestore">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Backup & Restore</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Export, import, and restore customer data</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Export Customers</h3>
            </div>
            <div class="card-body text-center space-y-4">
                <svg class="w-12 h-12 mx-auto text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                <p class="text-sm text-slate-500">Download all customer data as a backup file.</p>
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('customers.export', ['format' => 'csv']) }}" class="btn-primary btn-sm">Export CSV</a>
                    <a href="{{ route('customers.export', ['format' => 'excel']) }}" class="btn-outline btn-sm">Export Excel</a>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Import Backup</h3>
            </div>
            <div class="card-body text-center space-y-4">
                <svg class="w-12 h-12 mx-auto text-warning-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                <p class="text-sm text-slate-500">Restore customers from a previously exported backup file.</p>
                <form action="{{ route('customers.import-backup') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="btn-primary btn-sm cursor-pointer">
                        Choose Backup File
                        <input type="file" name="backup_file" accept=".csv,.xlsx,.xls" class="hidden" required>
                    </label>
                    <button type="submit" class="btn-outline btn-sm mt-2 block w-full">Upload & Import</button>
                    @error('backup_file')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Restore Deleted Customers</h3>
            </div>
            <div class="card-body text-center space-y-4">
                <svg class="w-12 h-12 mx-auto text-success-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182"/></svg>
                <p class="text-sm text-slate-500">View and restore recently deleted customers from trash.</p>
                <a href="{{ route('customers.trash') }}" class="btn-outline btn-sm">View Trash</a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Deleted Customers (Trash)</h3>
            <span class="text-xs text-slate-500">Items stay in trash for 30 days before permanent deletion</span>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Phone</th>
                        <th>Deleted At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trashedCustomers ?? [] as $customer)
                    <tr>
                        <td class="font-medium text-slate-800 dark:text-slate-200">{{ $customer->fullname }}</td>
                        <td>{{ $customer->username }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td class="text-xs text-slate-500">{{ $customer->deleted_at?->format('M d, Y h:i A') }}</td>
                        <td>
                            <div class="flex items-center gap-1">
                                <form action="{{ route('customers.restore', $customer->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="btn-icon btn-sm bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-900/20 dark:text-emerald-400 dark:hover:bg-emerald-900/40" title="Restore">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182"/></svg>
                                    </button>
                                </form>
                                <form action="{{ route('customers.force-delete', $customer->id) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this customer? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-icon btn-sm bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40" title="Delete Permanently">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-slate-500">No deleted customers in trash.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($trashedCustomers) && $trashedCustomers->hasPages())
        <div class="card-footer">
            {{ $trashedCustomers->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
