<?php

namespace App\Http\Controllers;

use App\Models\EmployeeAdvanceSalary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeAdvanceSalaryController extends Controller
{
    public function index(Request $request): View
    {
        $advances = EmployeeAdvanceSalary::with('employee:id,name,department_id')
            ->when($request->search, fn ($q, $s) => $q->whereHas('employee', fn ($eq) => $eq->where('name', 'like', "%{$s}%")))
            ->latest()
            ->paginate(15);

        return view('hr.advance-salaries.index', compact('advances'));
    }

    public function create(): View
    {
        $employees = \App\Models\Employee::where('status', 'active')->orderBy('name')->get();
        return view('hr.advance-salaries.create', compact('employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'date' => ['required', 'date'],
            'reason' => ['nullable', 'string', 'max:500'],
            'installments' => ['nullable', 'integer', 'min:1'],
            'monthly_deduction' => ['nullable', 'numeric', 'min:0'],
        ]);

        $validated['remaining_amount'] = $validated['amount'];

        EmployeeAdvanceSalary::create($validated);

        return redirect()->route('hr.advance-salaries.index')->with('success', 'Advance salary recorded successfully.');
    }

    public function show(EmployeeAdvanceSalary $advanceSalary): View
    {
        $advanceSalary->load('employee:id,name,department_id');
        return view('hr.advance-salaries.show', compact('advanceSalary'));
    }

    public function edit(EmployeeAdvanceSalary $advanceSalary): View
    {
        $employees = \App\Models\Employee::where('status', 'active')->orderBy('name')->get();
        return view('hr.advance-salaries.edit', compact('advanceSalary', 'employees'));
    }

    public function update(Request $request, EmployeeAdvanceSalary $advanceSalary): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'date' => ['required', 'date'],
            'reason' => ['nullable', 'string', 'max:500'],
            'installments' => ['nullable', 'integer', 'min:1'],
            'monthly_deduction' => ['nullable', 'numeric', 'min:0'],
            'remaining_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $advanceSalary->update($validated);

        return redirect()->route('hr.advance-salaries.index')->with('success', 'Advance salary updated successfully.');
    }

    public function destroy(EmployeeAdvanceSalary $advanceSalary): RedirectResponse
    {
        $advanceSalary->delete();

        return redirect()->route('hr.advance-salaries.index')->with('success', 'Advance salary deleted successfully.');
    }

    public function report(Request $request): View
    {
        $employeeId = $request->get('employee_id');
        $employees = \App\Models\Employee::orderBy('name')->get();

        $report = EmployeeAdvanceSalary::with('employee:id,name')
            ->when($employeeId, fn ($q, $id) => $q->where('employee_id', $id))
            ->latest()
            ->paginate(25);

        return view('hr.advance-salaries.report', compact('report', 'employees', 'employeeId'));
    }
}
