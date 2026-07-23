@extends('layouts.app')

@section('title', 'Send SMS - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="smsSend">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Send SMS</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Send an SMS message to a recipient</p>
        </div>
        <a href="{{ route('sms.reports') }}" class="btn-outline btn-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
            SMS Reports
        </a>
    </div>

    <form action="{{ route('sms.send') }}" method="POST" class="space-y-6">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Message Details</h3>
            </div>
            <div class="card-body grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div>
                    <label class="label">Recipient Type</label>
                    <select name="recipient_type" x-model="recipientType" class="input @error('recipient_type') input-error @enderror">
                        <option value="customer">Customer</option>
                        <option value="manual">Manual Number</option>
                    </select>
                    @error('recipient_type')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div x-show="recipientType === 'customer'">
                    <label class="label">Select Customer</label>
                    <select name="customer_id" class="input @error('customer_id') input-error @enderror">
                        <option value="">Select a customer...</option>
                        @foreach($customers ?? [] as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->fullname }} - {{ $customer->phone }}</option>
                        @endforeach
                    </select>
                    @error('customer_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div x-show="recipientType === 'manual'">
                    <label class="label">Phone Number <span class="text-danger-500">*</span></label>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" placeholder="01XXXXXXXXX" class="input @error('phone_number') input-error @enderror">
                    @error('phone_number')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="lg:col-span-2">
                    <label class="label">Template</label>
                    <select name="template_id" x-model="templateId" @change="loadTemplate" class="input">
                        <option value="">Select a template (optional)</option>
                        @foreach($templates ?? [] as $template)
                            <option value="{{ $template->id }}" {{ old('template_id') == $template->id ? 'selected' : '' }}>{{ $template->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="label">Message <span class="text-danger-500">*</span></label>
                    <textarea name="message" x-model="message" rows="5" maxlength="480" class="input @error('message') input-error @enderror" placeholder="Type your message here..." required>{{ old('message') }}</textarea>
                    <div class="flex items-center justify-between mt-1">
                        @error('message')<p class="text-xs text-danger-500">{{ $message }}</p>@enderror
                        <p class="text-xs text-slate-500 ml-auto">
                            <span x-text="message.length">0</span>/480
                            <span x-show="message.length > 160" class="ml-1">
                                (Messages: <span x-text="Math.ceil(message.length / 160)"></span>)
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                Send SMS
            </button>
            <a href="{{ route('dashboard') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('smsSend', () => ({
            recipientType: '{{ old('recipient_type', 'customer') }}',
            templateId: '{{ old('template_id') }}',
            message: '{{ old('message') }}',
            templates: @json($templates ?? []),

            loadTemplate() {
                if (!this.templateId) return;
                const template = this.templates.find(t => t.id == this.templateId);
                if (template) {
                    this.message = template.content;
                }
            },

            init() {
                if (this.templateId) this.loadTemplate();
            }
        }));
    });
</script>
@endpush
