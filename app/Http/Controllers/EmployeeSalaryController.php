<?php

namespace App\Http\Controllers;

use App\Models\EmployeeSalary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeSalaryController extends Controller
{
    public function index(Request $request): View
    {
        $salaries = EmployeeSalary::with('employee:id,name,department_id')
            ->when($request->search, fn ($q, $s) => $q->whereHas('employee', fn ($eq) => $eq->where('name', 'like', "%{$s}%")))
            ->latest()
            ->paginate(15);

        return view('hr.salaries.index', compact('salaries'));
    }

    public function create(): View
    {
        $employees = \App\Models\Employee::where('status', 'active')->orderBy('name')->get();
        return view('hr.salaries.create', compact('employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'month' => ['required', 'string', 'max:20'],
            'basic_salary' => ['required', 'numeric', 'min:0'],
            'allowances' => ['nullable', 'numeric', 'min:0'],
            'deductions' => ['nullable', 'numeric', 'min:0'],
            'bonus' => ['nullable', 'numeric', 'min:0'],
            'net_salary' => ['required', 'numeric', 'min:0'],
            'payment_date' => ['nullable', 'date'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        EmployeeSalary::create($validated);

        return redirect()->route('hr.salaries.index')->with('success', 'Salary record created successfully.');
    }

    public function show(EmployeeSalary $salary): View
    {
        $salary->load('employee:id,name,department_id');
        return view('hr.salaries.show', compact('salary'));
    }

    public function edit(EmployeeSalary $salary): View
    {
        $employees = \App\Models\Employee::where('status', 'active')->orderBy('name')->get();
        return view('hr.salaries.edit', compact('salary', 'employees'));
    }

    public function update(Request $request, EmployeeSalary $salary): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'month' => ['required', 'string', 'max:20'],
            'basic_salary' => ['required', 'numeric', 'min:0'],
            'allowances' => ['nullable', 'numeric', 'min:0'],
            'deductions' => ['nullable', 'numeric', 'min:0'],
            'bonus' => ['nullable', 'numeric', 'min:0'],
            'net_salary' => ['required', 'numeric', 'min:0'],
            'payment_date' => ['nullable', 'date'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $salary->update($validated);

        return redirect()->route('hr.salaries.index')->with('success', 'Salary updated successfully.');
    }

    public function destroy(EmployeeSalary $salary): RedirectResponse
    {
        $salary->delete();

        return redirect()->route('hr.salaries.index')->with('success', 'Salary record deleted successfully.');
    }
}
