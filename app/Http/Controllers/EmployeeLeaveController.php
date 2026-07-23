<?php

namespace App\Http\Controllers;

use App\Models\EmployeeLeave;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeLeaveController extends Controller
{
    public function index(Request $request): View
    {
        $leaves = EmployeeLeave::with('employee:id,name,department_id')
            ->when($request->search, fn ($q, $s) => $q->whereHas('employee', fn ($eq) => $eq->where('name', 'like', "%{$s}%")))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->type, fn ($q, $t) => $q->where('leave_type', $t))
            ->latest()
            ->paginate(15);

        return view('hr.leaves.index', compact('leaves'));
    }

    public function create(): View
    {
        $employees = \App\Models\Employee::where('status', 'active')->orderBy('name')->get();
        return view('hr.leaves.create', compact('employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'leave_type' => ['required', 'string', 'in:sick,casual,annual,unpaid,maternity,paternity'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $validated['status'] = 'pending';

        EmployeeLeave::create($validated);

        return redirect()->route('hr.leaves.index')->with('success', 'Leave application submitted successfully.');
    }

    public function show(EmployeeLeave $leave): View
    {
        $leave->load(['employee:id,name,department_id', 'approvedBy:id,name']);
        return view('hr.leaves.show', compact('leave'));
    }

    public function edit(EmployeeLeave $leave): View
    {
        $employees = \App\Models\Employee::where('status', 'active')->orderBy('name')->get();
        return view('hr.leaves.edit', compact('leave', 'employees'));
    }

    public function update(Request $request, EmployeeLeave $leave): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'leave_type' => ['required', 'string', 'in:sick,casual,annual,unpaid,maternity,paternity'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $leave->update($validated);

        return redirect()->route('hr.leaves.index')->with('success', 'Leave application updated successfully.');
    }

    public function destroy(EmployeeLeave $leave): RedirectResponse
    {
        $leave->delete();

        return redirect()->route('hr.leaves.index')->with('success', 'Leave application deleted successfully.');
    }

    public function approve(EmployeeLeave $leave): RedirectResponse
    {
        $leave->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('hr.leaves.index')->with('success', 'Leave approved successfully.');
    }

    public function reject(EmployeeLeave $leave): RedirectResponse
    {
        $leave->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('hr.leaves.index')->with('success', 'Leave rejected.');
    }
}
