<?php

namespace App\Http\Controllers;

use App\Models\EmployeeLoan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeLoanController extends Controller
{
    public function index(Request $request): View
    {
        $loans = EmployeeLoan::with('employee:id,name,department_id')
            ->when($request->search, fn ($q, $s) => $q->whereHas('employee', fn ($eq) => $eq->where('name', 'like', "%{$s}%")))
            ->latest()
            ->paginate(15);

        return view('hr.loans.index', compact('loans'));
    }

    public function create(): View
    {
        $employees = \App\Models\Employee::where('status', 'active')->orderBy('name')->get();
        return view('hr.loans.create', compact('employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'interest_rate' => ['nullable', 'numeric', 'min:0'],
            'installments' => ['required', 'integer', 'min:1'],
            'monthly_deduction' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'reason' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:pending,approved,rejected,paid'],
        ]);

        $validated['remaining_amount'] = $validated['amount'];

        EmployeeLoan::create($validated);

        return redirect()->route('hr.loans.index')->with('success', 'Loan created successfully.');
    }

    public function show(EmployeeLoan $loan): View
    {
        $loan->load('employee:id,name,department_id');
        return view('hr.loans.show', compact('loan'));
    }

    public function edit(EmployeeLoan $loan): View
    {
        $employees = \App\Models\Employee::where('status', 'active')->orderBy('name')->get();
        return view('hr.loans.edit', compact('loan', 'employees'));
    }

    public function update(Request $request, EmployeeLoan $loan): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'interest_rate' => ['nullable', 'numeric', 'min:0'],
            'installments' => ['required', 'integer', 'min:1'],
            'monthly_deduction' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'reason' => ['nullable', 'string', 'max:500'],
            'remaining_amount' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:pending,approved,rejected,paid'],
        ]);

        $loan->update($validated);

        return redirect()->route('hr.loans.index')->with('success', 'Loan updated successfully.');
    }

    public function destroy(EmployeeLoan $loan): RedirectResponse
    {
        $loan->delete();

        return redirect()->route('hr.loans.index')->with('success', 'Loan deleted successfully.');
    }
}
