@extends('layouts.app')

@section('title', 'Import Hotspot Users - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('hotspot.users.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Import Hotspot Users</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Upload CSV file to import user accounts</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">CSV Column Mapping</h3>
        </div>
        <div class="card-body">
            <div class="p-4 bg-amber-50 dark:bg-amber-900/20 rounded-xl mb-4">
                <p class="text-sm text-amber-700 dark:text-amber-400 font-medium mb-2">CSV Format Requirements:</p>
                <ul class="text-sm text-amber-600 dark:text-amber-400 list-disc list-inside space-y-1">
                    <li>First row must be the header row</li>
                    <li>File format: CSV (comma-separated values)</li>
                    <li>Maximum 1000 records per import</li>
                </ul>
            </div>

            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th>CSV Column</th>
                            <th>Field</th>
                            <th>Required</th>
                            <th>Example</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="font-mono text-xs">username</td>
                            <td>Username</td>
                            <td><span class="badge-danger text-xs">Yes</span></td>
                            <td class="text-xs font-mono">john_doe</td>
                        </tr>
                        <tr>
                            <td class="font-mono text-xs">password</td>
                            <td>Password</td>
                            <td><span class="badge-danger text-xs">Yes</span></td>
                            <td class="text-xs font-mono">********</td>
                        </tr>
                        <tr>
                            <td class="font-mono text-xs">profile_id</td>
                            <td>Profile ID</td>
                            <td><span class="badge-danger text-xs">Yes</span></td>
                            <td class="text-xs font-mono">1</td>
                        </tr>
                        <tr>
                            <td class="font-mono text-xs">phone</td>
                            <td>Phone Number</td>
                            <td><span class="badge-slate text-xs">No</span></td>
                            <td class="text-xs font-mono">+88017XXXXXXXX</td>
                        </tr>
                        <tr>
                            <td class="font-mono text-xs">email</td>
                            <td>Email</td>
                            <td><span class="badge-slate text-xs">No</span></td>
                            <td class="text-xs font-mono">user@example.com</td>
                        </tr>
                        <tr>
                            <td class="font-mono text-xs">mac_address</td>
                            <td>MAC Address</td>
                            <td><span class="badge-slate text-xs">No</span></td>
                            <td class="text-xs font-mono">00:11:22:33:44:55</td>
                        </tr>
                        <tr>
                            <td class="font-mono text-xs">ip_address</td>
                            <td>IP Address</td>
                            <td><span class="badge-slate text-xs">No</span></td>
                            <td class="text-xs font-mono">192.168.1.100</td>
                        </tr>
                        <tr>
                            <td class="font-mono text-xs">expires_at</td>
                            <td>Expiry Date</td>
                            <td><span class="badge-slate text-xs">No</span></td>
                            <td class="text-xs font-mono">2026-12-31</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <form action="{{ route('hotspot.users.import') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Upload CSV File</h3>
            </div>
            <div class="card-body">
                <div class="max-w-xl">
                    <div class="border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl p-8 text-center hover:border-primary-400 dark:hover:border-primary-500 transition-colors">
                        <svg class="w-10 h-10 mx-auto text-slate-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                        <p class="text-sm font-medium text-slate-600 dark:text-slate-400 mb-2">Drag and drop your CSV file here, or click to browse</p>
                        <p class="text-xs text-slate-500 dark:text-slate-500">CSV only (max 5MB)</p>
                        <input type="file" name="csv_file" accept=".csv" class="mt-4 input @error('csv_file') input-error @enderror" required>
                        @error('csv_file')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Import Users</button>
            <a href="{{ route('hotspot.users.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
