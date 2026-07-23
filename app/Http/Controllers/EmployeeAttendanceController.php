<?php

namespace App\Http\Controllers;

use App\Models\EmployeeAttendance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeAttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $attendances = EmployeeAttendance::with('employee:id,name,department_id')
            ->when($request->search, fn ($q, $s) => $q->whereHas('employee', fn ($eq) => $eq->where('name', 'like', "%{$s}%")))
            ->when($request->date, fn ($q, $d) => $q->whereDate('date', $d))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15);

        return view('hr.attendances.index', compact('attendances'));
    }

    public function create(): View
    {
        $employees = \App\Models\Employee::where('status', 'active')->orderBy('name')->get();
        return view('hr.attendances.create', compact('employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'check_in' => ['nullable', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i'],
            'status' => ['required', 'string', 'in:present,absent,late,half_day,leave'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        EmployeeAttendance::create($validated);

        return redirect()->route('hr.attendances.index')->with('success', 'Attendance recorded successfully.');
    }

    public function show(EmployeeAttendance $attendance): View
    {
        $attendance->load('employee:id,name,department_id');
        return view('hr.attendances.show', compact('attendance'));
    }

    public function edit(EmployeeAttendance $attendance): View
    {
        $employees = \App\Models\Employee::where('status', 'active')->orderBy('name')->get();
        return view('hr.attendances.edit', compact('attendance', 'employees'));
    }

    public function update(Request $request, EmployeeAttendance $attendance): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'check_in' => ['nullable', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i'],
            'status' => ['required', 'string', 'in:present,absent,late,half_day,leave'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $attendance->update($validated);

        return redirect()->route('hr.attendances.index')->with('success', 'Attendance updated successfully.');
    }

    public function destroy(EmployeeAttendance $attendance): RedirectResponse
    {
        $attendance->delete();

        return redirect()->route('hr.attendances.index')->with('success', 'Attendance deleted successfully.');
    }

    public function report(Request $request): View
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $report = EmployeeAttendance::with('employee:id,name')
            ->whereBetween('date', [$startDate, $endDate])
            ->selectRaw('employee_id, status, COUNT(*) as count')
            ->groupBy('employee_id', 'status')
            ->get()
            ->groupBy('employee_id');

        return view('hr.attendances.report', compact('report', 'startDate', 'endDate'));
    }
}
