@extends('layouts.app')

@section('title', 'Import Customers - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Import Customers</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Import customer data from CSV file</p>
        </div>
        <a href="{{ route('customers.download-sample') }}" class="btn-outline btn-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
            Download Sample CSV
        </a>
    </div>

    <form action="{{ route('customers.import') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Upload CSV File</h3>
            </div>
            <div class="card-body space-y-4">
                <div class="border-2 border-dashed border-slate-300 dark:border-slate-600 rounded-xl p-8 text-center">
                    <svg class="w-12 h-12 mx-auto text-slate-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                    <label class="btn-outline cursor-pointer">
                        Choose CSV File
                        <input type="file" name="csv_file" accept=".csv" class="hidden" required>
                    </label>
                    <p class="text-xs text-slate-400 mt-3">or drag and drop your CSV file here</p>
                    <p class="text-xs text-slate-400 mt-1">Max file size: 5MB</p>
                    @error('csv_file')<p class="text-xs text-danger-500 mt-2">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="skip_header" id="skip_header" value="1" class="rounded border-slate-300" checked>
                    <label for="skip_header" class="text-sm text-slate-600 dark:text-slate-400">Skip first row (header)</label>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Column Mapping Instructions</h3>
            </div>
            <div class="card-body">
                <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">Your CSV file should contain the following columns in order:</p>
                <div class="overflow-x-auto">
                    <table class="table text-sm">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Column Name</th>
                                <th>Required</th>
                                <th>Description</th>
                                <th>Example</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td class="font-medium">fullname</td>
                                <td><span class="badge-danger text-xs">Required</span></td>
                                <td>Customer full name</td>
                                <td class="font-mono text-xs">John Doe</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td class="font-medium">username</td>
                                <td><span class="badge-danger text-xs">Required</span></td>
                                <td>Unique username for login</td>
                                <td class="font-mono text-xs">johndoe123</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td class="font-medium">phone</td>
                                <td><span class="badge-danger text-xs">Required</span></td>
                                <td>Phone number</td>
                                <td class="font-mono text-xs">01712345678</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td class="font-medium">email</td>
                                <td><span class="badge-slate text-xs">Optional</span></td>
                                <td>Email address</td>
                                <td class="font-mono text-xs">john@example.com</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td class="font-medium">address</td>
                                <td><span class="badge-slate text-xs">Optional</span></td>
                                <td>Physical address</td>
                                <td class="font-mono text-xs">123 Main Street, Dhaka</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td class="font-medium">package_id</td>
                                <td><span class="badge-slate text-xs">Optional</span></td>
                                <td>Package ID to assign</td>
                                <td class="font-mono text-xs">5</td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td class="font-medium">pop_id</td>
                                <td><span class="badge-slate text-xs">Optional</span></td>
                                <td>Point of Presence ID</td>
                                <td class="font-mono text-xs">2</td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td class="font-medium">connection_date</td>
                                <td><span class="badge-slate text-xs">Optional</span></td>
                                <td>Connection date (Y-m-d)</td>
                                <td class="font-mono text-xs">2026-01-15</td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td class="font-medium">ip_address</td>
                                <td><span class="badge-slate text-xs">Optional</span></td>
                                <td>IP address</td>
                                <td class="font-mono text-xs">192.168.1.100</td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td class="font-medium">mac_address</td>
                                <td><span class="badge-slate text-xs">Optional</span></td>
                                <td>MAC address</td>
                                <td class="font-mono text-xs">AA:BB:CC:DD:EE:FF</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Import Customers</button>
            <a href="{{ route('customers.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
