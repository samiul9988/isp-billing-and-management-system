<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $employees = Employee::with(['department:id,name', 'designation:id,name'])
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")
                ->orWhere('phone', 'like', "%{$s}%"))
            ->when($request->department_id, fn ($q, $id) => $q->where('department_id', $id))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15);

        $departments = \App\Models\Department::orderBy('name')->get();

        return view('hr.employees.index', compact('employees', 'departments'));
    }

    public function create(): View
    {
        $departments = \App\Models\Department::orderBy('name')->get();
        $designations = \App\Models\Designation::orderBy('name')->get();
        $shifts = \App\Models\Shift::orderBy('name')->get();

        return view('hr.employees.create', compact('departments', 'designations', 'shifts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:employees,email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'department_id' => ['required', 'exists:departments,id'],
            'designation_id' => ['required', 'exists:designations,id'],
            'shift_id' => ['nullable', 'exists:shifts,id'],
            'nid' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'joining_date' => ['required', 'date'],
            'salary' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        Employee::create($validated);

        return redirect()->route('hr.employees.index')->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee): View
    {
        $employee->load([
            'department:id,name',
            'designation:id,name',
            'shift:id,name',
            'attendances' => fn ($q) => $q->latest()->take(10),
            'leaves' => fn ($q) => $q->latest()->take(5),
        ]);

        return view('hr.employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        $departments = \App\Models\Department::orderBy('name')->get();
        $designations = \App\Models\Designation::orderBy('name')->get();
        $shifts = \App\Models\Shift::orderBy('name')->get();

        return view('hr.employees.edit', compact('employee', 'departments', 'designations', 'shifts'));
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:employees,email,'.$employee->id],
            'phone' => ['nullable', 'string', 'max:50'],
            'department_id' => ['required', 'exists:departments,id'],
            'designation_id' => ['required', 'exists:designations,id'],
            'shift_id' => ['nullable', 'exists:shifts,id'],
            'nid' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'joining_date' => ['required', 'date'],
            'salary' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $employee->update($validated);

        return redirect()->route('hr.employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()->route('hr.employees.index')->with('success', 'Employee deleted successfully.');
    }
}
