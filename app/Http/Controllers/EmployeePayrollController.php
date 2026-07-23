<?php

namespace App\Http\Controllers;

use App\Models\EmployeePayroll;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeePayrollController extends Controller
{
    public function index(Request $request): View
    {
        $payrolls = EmployeePayroll::with('employee:id,name,department_id')
            ->when($request->search, fn ($q, $s) => $q->whereHas('employee', fn ($eq) => $eq->where('name', 'like', "%{$s}%")))
            ->when($request->month, fn ($q, $m) => $q->where('month', $m))
            ->latest()
            ->paginate(15);

        return view('hr.payrolls.index', compact('payrolls'));
    }

    public function create(): View
    {
        $employees = \App\Models\Employee::where('status', 'active')->orderBy('name')->get();
        return view('hr.payrolls.create', compact('employees'));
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
            'overtime_amount' => ['nullable', 'numeric', 'min:0'],
            'loan_deduction' => ['nullable', 'numeric', 'min:0'],
            'advance_deduction' => ['nullable', 'numeric', 'min:0'],
            'tax_deduction' => ['nullable', 'numeric', 'min:0'],
            'net_salary' => ['required', 'numeric', 'min:0'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['nullable', 'string', 'max:100'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        EmployeePayroll::create($validated);

        return redirect()->route('hr.payrolls.index')->with('success', 'Payroll created successfully.');
    }

    public function show(EmployeePayroll $payroll): View
    {
        $payroll->load('employee:id,name,department_id,designation_id');
        return view('hr.payrolls.show', compact('payroll'));
    }

    public function edit(EmployeePayroll $payroll): View
    {
        $employees = \App\Models\Employee::where('status', 'active')->orderBy('name')->get();
        return view('hr.payrolls.edit', compact('payroll', 'employees'));
    }

    public function update(Request $request, EmployeePayroll $payroll): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'month' => ['required', 'string', 'max:20'],
            'basic_salary' => ['required', 'numeric', 'min:0'],
            'allowances' => ['nullable', 'numeric', 'min:0'],
            'deductions' => ['nullable', 'numeric', 'min:0'],
            'bonus' => ['nullable', 'numeric', 'min:0'],
            'overtime_amount' => ['nullable', 'numeric', 'min:0'],
            'loan_deduction' => ['nullable', 'numeric', 'min:0'],
            'advance_deduction' => ['nullable', 'numeric', 'min:0'],
            'tax_deduction' => ['nullable', 'numeric', 'min:0'],
            'net_salary' => ['required', 'numeric', 'min:0'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['nullable', 'string', 'max:100'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $payroll->update($validated);

        return redirect()->route('hr.payrolls.index')->with('success', 'Payroll updated successfully.');
    }

    public function destroy(EmployeePayroll $payroll): RedirectResponse
    {
        $payroll->delete();

        return redirect()->route('hr.payrolls.index')->with('success', 'Payroll deleted successfully.');
    }
}
