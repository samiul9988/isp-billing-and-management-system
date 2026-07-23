@extends('layouts.app')

@section('title', 'Edit Employee - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="employeeForm">
    <div class="flex items-center gap-4">
        <a href="{{ route('hr.employees.index') }}" class="btn-icon bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit Employee</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update employee: {{ $employee->full_name }} ({{ $employee->employee_id }})</p>
        </div>
    </div>

    <form action="{{ route('hr.employees.update', $employee) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Personal Information</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Employee ID</label>
                    <input type="text" name="employee_id" value="{{ old('employee_id', $employee->employee_id) }}" class="input @error('employee_id') input-error @enderror">
                    @error('employee_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Full Name <span class="text-danger-500">*</span></label>
                    <input type="text" name="full_name" value="{{ old('full_name', $employee->full_name) }}" class="input @error('full_name') input-error @enderror" required>
                    @error('full_name')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="input @error('email') input-error @enderror">
                    @error('email')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Phone <span class="text-danger-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" class="input @error('phone') input-error @enderror" required>
                    @error('phone')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">NID</label>
                    <input type="text" name="nid" value="{{ old('nid', $employee->nid) }}" class="input @error('nid') input-error @enderror">
                    @error('nid')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Photo</label>
                    <input type="file" name="photo" accept="image/*" class="input @error('photo') input-error @enderror" @change="previewPhoto($el)">
                    @error('photo')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                    @if($employee->photo)
                        <p class="text-xs text-slate-500 mt-1">Current photo:</p>
                        <img src="{{ asset('storage/' . $employee->photo) }}" class="mt-1 w-20 h-20 rounded-xl object-cover border">
                    @endif
                    <template x-if="photoPreview">
                        <img :src="photoPreview" class="mt-2 w-20 h-20 rounded-xl object-cover border">
                    </template>
                </div>
                <div class="md:col-span-2">
                    <label class="label">Address</label>
                    <textarea name="address" rows="2" class="input @error('address') input-error @enderror">{{ old('address', $employee->address) }}</textarea>
                    @error('address')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Employment Details</h3>
            </div>
            <div class="card-body grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="label">Department</label>
                    <select name="department_id" class="input @error('department_id') input-error @enderror">
                        <option value="">Select Department</option>
                        @foreach($departments ?? [] as $department)
                            <option value="{{ $department->id }}" {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Designation</label>
                    <select name="designation_id" class="input @error('designation_id') input-error @enderror">
                        <option value="">Select Designation</option>
                        @foreach($designations ?? [] as $designation)
                            <option value="{{ $designation->id }}" {{ old('designation_id', $employee->designation_id) == $designation->id ? 'selected' : '' }}>{{ $designation->name }}</option>
                        @endforeach
                    </select>
                    @error('designation_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Shift</label>
                    <select name="shift_id" class="input @error('shift_id') input-error @enderror">
                        <option value="">Select Shift</option>
                        @foreach($shifts ?? [] as $shift)
                            <option value="{{ $shift->id }}" {{ old('shift_id', $employee->shift_id) == $shift->id ? 'selected' : '' }}>{{ $shift->name }}</option>
                        @endforeach
                    </select>
                    @error('shift_id')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Salary</label>
                    <input type="number" name="salary" value="{{ old('salary', $employee->salary) }}" step="0.01" min="0" class="input @error('salary') input-error @enderror">
                    @error('salary')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Hire Date</label>
                    <input type="date" name="hire_date" value="{{ old('hire_date', $employee->hire_date?->format('Y-m-d')) }}" class="input @error('hire_date') input-error @enderror">
                    @error('hire_date')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input @error('status') input-error @enderror">
                        <option value="active" {{ old('status', $employee->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $employee->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')<p class="text-xs text-danger-500 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Update Employee</button>
            <a href="{{ route('hr.employees.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('employeeForm', () => ({
            photoPreview: null,
            previewPhoto(el) {
                const file = el.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => this.photoPreview = e.target.result;
                    reader.readAsDataURL(file);
                }
            }
        }));
    });
</script>
@endpush
