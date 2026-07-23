@extends('layouts.app')

@section('title', 'Create Ticket - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="ticketForm">
    <div class="flex items-center gap-4">
        <a href="{{ route('tickets.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Create New Ticket</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Open a support ticket for a customer</p>
        </div>
    </div>

    <form action="{{ route('tickets.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Ticket Details</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">Customer <span class="text-danger-500">*</span></label>
                    <select name="customer_id" class="input @error('customer_id') input-error @enderror" required>
                        <option value="">Search and select customer</option>
                        @foreach($customers ?? [] as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->fullname }} ({{ $customer->username }}) - {{ $customer->phone }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Complaint Type</label>
                    <select name="complain_type_id" class="input @error('complain_type_id') input-error @enderror">
                        <option value="">Select Type</option>
                        @foreach($complaintTypes ?? [] as $type)
                            <option value="{{ $type->id }}" {{ old('complain_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                        @endforeach
                    </select>
                    @error('complain_type_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Priority</label>
                    <select name="priority" class="input @error('priority') input-error @enderror">
                        <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                    </select>
                    @error('priority')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">POP</label>
                    <select name="pop_id" class="input @error('pop_id') input-error @enderror">
                        <option value="">Select POP</option>
                        @foreach($pops ?? [] as $pop)
                            <option value="{{ $pop->id }}" {{ old('pop_id') == $pop->id ? 'selected' : '' }}>{{ $pop->name }}</option>
                        @endforeach
                    </select>
                    @error('pop_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Area</label>
                    <select name="area_id" class="input @error('area_id') input-error @enderror">
                        <option value="">Select Area</option>
                        @foreach($areas ?? [] as $area)
                            <option value="{{ $area->id }}" {{ old('area_id') == $area->id ? 'selected' : '' }}>{{ $area->name }}</option>
                        @endforeach
                    </select>
                    @error('area_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Ticket For</label>
                    <select name="ticket_for" class="input">
                        <option value="">Select</option>
                        <option value="customer" {{ old('ticket_for') === 'customer' ? 'selected' : '' }}>Customer</option>
                        <option value="internal" {{ old('ticket_for') === 'internal' ? 'selected' : '' }}>Internal</option>
                    </select>
                    @error('ticket_for')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Assign To</label>
                    <select name="assigned_to" class="input @error('assigned_to') input-error @enderror">
                        <option value="">Unassigned</option>
                        @foreach($users ?? [] as $user)
                            <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('assigned_to')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Issues / Description <span class="text-danger-500">*</span></label>
                    <textarea name="issues" rows="4" class="input @error('issues') input-error @enderror" placeholder="Describe the customer's issue in detail..." required>{{ old('issues') }}</textarea>
                    @error('issues')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="label">Note</label>
                    <textarea name="note" rows="2" class="input" placeholder="Internal notes...">{{ old('note') }}</textarea>
                    @error('note')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Create Ticket</button>
            <a href="{{ route('tickets.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
