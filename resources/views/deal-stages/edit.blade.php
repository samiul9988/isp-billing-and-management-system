@extends('layouts.app')

@section('title', 'Edit Deal Stage - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="dealStageForm">
    <div class="flex items-center gap-4">
        <a href="{{ route('crm.deal-stages.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Stage</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $dealStage->name }}</p>
        </div>
    </div>

    <form action="{{ route('crm.deal-stages.update', $dealStage) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Stage Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="label">Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $dealStage->name) }}" class="input @error('name') input-error @enderror" required>
                    @error('name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Order <span class="text-danger-500">*</span></label>
                    <input type="number" name="order" value="{{ old('order', $dealStage->order) }}" min="1" class="input @error('order') input-error @enderror" required>
                    @error('order')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Color</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="color" value="{{ old('color', $dealStage->color ?? '#6366f1') }}" class="w-12 h-10 rounded-lg border border-slate-300 dark:border-slate-600 cursor-pointer p-1 bg-white dark:bg-slate-800 @error('color') border-danger-500 @enderror">
                        <input type="text" x-ref="colorHex" value="{{ old('color', $dealStage->color ?? '#6366f1') }}" class="input flex-1 text-sm uppercase" readonly>
                    </div>
                    @error('color')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-3">
                    <label class="label">Description</label>
                    <textarea name="description" rows="3" class="input @error('description') input-error @enderror" placeholder="Optional stage description...">{{ old('description', $dealStage->description) }}</textarea>
                    @error('description')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Stage Preview</h3>
            </div>
            <div class="card-body">
                <div class="flex items-center gap-3 p-4 rounded-xl border border-slate-200 dark:border-slate-700">
                    <span class="w-4 h-4 rounded-full flex-shrink-0" x-ref="colorPreview" style="background-color: {{ old('color', $dealStage->color ?? '#6366f1') }}"></span>
                    <span class="text-sm font-medium text-slate-800 dark:text-slate-200">{{ old('name', $dealStage->name) }}</span>
                    <span class="ml-auto text-xs text-slate-500">Order: {{ old('order', $dealStage->order) }}</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Stage</button>
            <a href="{{ route('crm.deal-stages.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dealStageForm', () => ({
            init() {
                this.$watch('$refs.colorHex.value', val => {
                    if (this.$refs.colorPreview) this.$refs.colorPreview.style.backgroundColor = val;
                });
            }
        }));
    });
</script>
@endpush
