<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::with('employee')->latest()->get();
        return view('payrolls.index', compact('payrolls'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'active')->get();
        return view('payrolls.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'payroll_date' => 'required|date',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $grossSalary = $employee->salary;

        // Calculate deductions
        $shifDeduction = 500;
        $housingLevy = 500;
        $payeDeduction = $grossSalary * 0.30; // 30% PAYE

        $netSalary = $grossSalary - $shifDeduction - $housingLevy - $payeDeduction;

        Payroll::create([
            'employee_id' => $request->employee_id,
            'gross_salary' => $grossSalary,
            'shif_deduction' => $shifDeduction,
            'housing_levy' => $housingLevy,
            'paye_deduction' => $payeDeduction,
            'net_salary' => $netSalary,
            'payroll_date' => $request->payroll_date,
        ]);

        return redirect()->route('payrolls.index')->with('success', 'Payroll generated successfully!');
    }

    public function show(Payroll $payroll)
    {
        return view('payrolls.show', compact('payroll'));
    }
}