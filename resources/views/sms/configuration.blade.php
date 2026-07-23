@extends('layouts.app')

@section('title', 'SMS Configuration - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">SMS Configuration</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Configure your SMS gateway settings</p>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 rounded-xl">
        <p class="text-sm text-emerald-700 dark:text-emerald-400">{{ session('success') }}</p>
    </div>
    @endif

    <form action="{{ route('sms.configuration.update') }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Gateway Settings</h3>
            </div>
            <div class="card-body grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div>
                    <label class="label">Gateway <span class="text-danger-500">*</span></label>
                    <select name="gateway" class="input @error('gateway') input-error @enderror" required>
                        <option value="">Select Gateway</option>
                        <option value="twilio" {{ old('gateway', $config->gateway ?? '') === 'twilio' ? 'selected' : '' }}>Twilio</option>
                        <option value="nexmo" {{ old('gateway', $config->gateway ?? '') === 'nexmo' ? 'selected' : '' }}>Vonage (Nexmo)</option>
                        <option value="infobip" {{ old('gateway', $config->gateway ?? '') === 'infobip' ? 'selected' : '' }}>Infobip</option>
                        <option value="bulksmsbd" {{ old('gateway', $config->gateway ?? '') === 'bulksmsbd' ? 'selected' : '' }}>BulkSMS BD</option>
                        <option value="sslwireless" {{ old('gateway', $config->gateway ?? '') === 'sslwireless' ? 'selected' : '' }}>SSL Wireless</option>
                        <option value="custom" {{ old('gateway', $config->gateway ?? '') === 'custom' ? 'selected' : '' }}>Custom API</option>
                    </select>
                    @error('gateway')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Sender ID</label>
                    <input type="text" name="sender_id" value="{{ old('sender_id', $config->sender_id ?? '') }}" maxlength="11" placeholder="e.g. ISPBilling" class="input @error('sender_id') input-error @enderror">
                    @error('sender_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">API Key <span class="text-danger-500">*</span></label>
                    <input type="text" name="api_key" value="{{ old('api_key', $config->api_key ?? '') }}" class="input @error('api_key') input-error @enderror" required>
                    @error('api_key')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">API Secret</label>
                    <input type="password" name="api_secret" value="{{ old('api_secret', $config->api_secret ?? '') }}" class="input @error('api_secret') input-error @enderror">
                    @error('api_secret')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <label class="label">API URL</label>
                    <input type="url" name="api_url" value="{{ old('api_url', $config->api_url ?? '') }}" placeholder="https://api.example.com/sms/send" class="input @error('api_url') input-error @enderror">
                    @error('api_url')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-3 p-4 bg-slate-50 dark:bg-slate-700/30 rounded-xl">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $config->is_active ?? false) ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-primary-500/20 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-primary-600"></div>
                        </label>
                        <div>
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">SMS Gateway Active</span>
                            <p class="text-xs text-slate-500 mt-0.5">Enable or disable the SMS gateway</p>
                        </div>
                    </div>
                    @error('is_active')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Save Configuration</button>
            <button type="button" onclick="testConnection()" class="btn-outline">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                Test Connection
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    async function testConnection() {
        try {
            const res = await fetch('/api/sms/test-connection', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            const data = await res.json();
            if (data.success) {
                alert('Connection successful! ' + data.message);
            } else {
                alert('Connection failed: ' + data.message);
            }
        } catch (e) {
            alert('Connection test failed. Please check your settings.');
        }
    }
</script>
@endpush
