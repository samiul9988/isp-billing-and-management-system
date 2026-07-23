@extends('layouts.app')

@section('title', 'Bulk SMS - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="smsBulk">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Bulk SMS</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Send SMS to multiple recipients at once</p>
        </div>
        <a href="{{ route('sms.reports') }}" class="btn-outline btn-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
            SMS Reports
        </a>
    </div>

    <form action="{{ route('sms.bulk.send') }}" method="POST" class="space-y-6">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Filter Recipients</h3>
            </div>
            <div class="card-body grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="label">POP / Branch</label>
                    <select name="pop_id" class="input">
                        <option value="">All POPs</option>
                        @foreach($pops ?? [] as $pop)
                            <option value="{{ $pop->id }}" {{ old('pop_id') == $pop->id ? 'selected' : '' }}>{{ $pop->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Area</label>
                    <select name="area_id" class="input">
                        <option value="">All Areas</option>
                        @foreach($areas ?? [] as $area)
                            <option value="{{ $area->id }}" {{ old('area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Package</label>
                    <select name="package_id" class="input">
                        <option value="">All Packages</option>
                        @foreach($packages ?? [] as $package)
                            <option value="{{ $package->id }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>{{ $package->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input">
                        <option value="">All Status</option>
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="online" {{ old('status') === 'online' ? 'selected' : '' }}>Online</option>
                        <option value="offline" {{ old('status') === 'offline' ? 'selected' : '' }}>Offline</option>
                        <option value="expired" {{ old('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <div class="lg:col-span-4">
                    <button type="button" @click="refreshEstimate" class="btn-secondary btn-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182"/></svg>
                        Refresh Count
                    </button>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Recipients</h3>
            </div>
            <div class="card-body">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                    @if(isset($recipients))
                    <div class="flex items-center gap-3">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" @click="toggleAll" x-ref="selectAll" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                        </label>
                        <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Select All</span>
                    </div>
                    @endif
                    <div class="flex items-center gap-2 p-3 bg-primary-50 dark:bg-primary-900/20 rounded-xl">
                        <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                        <div>
                            <p class="text-2xl font-bold text-primary-700 dark:text-primary-400" x-text="estimatedCount">{{ $estimatedCount ?? 0 }}</p>
                            <p class="text-xs text-primary-600/70 dark:text-primary-400/70">Estimated Recipients</p>
                        </div>
                    </div>
                </div>

                @if(isset($recipients) && count($recipients) > 0)
                <div class="table-container max-h-64 overflow-y-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="w-10">
                                    <input type="checkbox" @click="toggleAll" x-ref="selectAll" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                                </th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Package</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recipients as $recipient)
                            <tr>
                                <td>
                                    <input type="checkbox" name="recipients[]" value="{{ $recipient->id }}" class="recipient-checkbox rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                                </td>
                                <td class="font-medium text-slate-800 dark:text-slate-200">{{ $recipient->fullname }}</td>
                                <td>{{ $recipient->phone }}</td>
                                <td>{{ $recipient->package->name ?? 'N/A' }}</td>
                                <td>
                                    @if(in_array($recipient->status, ['active', 'online']))
                                        <span class="badge-success">Active</span>
                                    @elseif($recipient->status === 'expired')
                                        <span class="badge-danger">Expired</span>
                                    @else
                                        <span class="badge-slate">{{ ucfirst($recipient->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-sm text-slate-500 text-center py-8">Use the filters above to load recipients.</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Message</h3>
            </div>
            <div class="card-body space-y-4">
                <div>
                    <label class="label">Template</label>
                    <select name="template_id" x-model="templateId" @change="loadTemplate" class="input">
                        <option value="">Select a template (optional)</option>
                        @foreach($templates ?? [] as $template)
                            <option value="{{ $template->id }}" {{ old('template_id') == $template->id ? 'selected' : '' }}>{{ $template->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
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
                Send Bulk SMS
            </button>
            <a href="{{ route('dashboard') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('smsBulk', () => ({
            templateId: '{{ old('template_id') }}',
            message: '{{ old('message') }}',
            estimatedCount: {{ $estimatedCount ?? 0 }},
            templates: @json($templates ?? []),

            loadTemplate() {
                if (!this.templateId) return;
                const template = this.templates.find(t => t.id == this.templateId);
                if (template) {
                    this.message = template.content;
                }
            },

            toggleAll() {
                const selectAll = this.$refs.selectAll.checked;
                document.querySelectorAll('.recipient-checkbox').forEach(cb => {
                    cb.checked = selectAll;
                });
            },

            async refreshEstimate() {
                const formData = new FormData(document.querySelector('form'));
                const params = new URLSearchParams();
                for (const [k, v] of formData.entries()) {
                    if (v) params.append(k, v);
                }
                try {
                    const res = await fetch(`/api/sms/recipients-count?${params.toString()}`);
                    const data = await res.json();
                    this.estimatedCount = data.count;
                } catch (e) {}
            },

            init() {
                if (this.templateId) this.loadTemplate();
            }
        }));
    });
</script>
@endpush
