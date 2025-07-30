<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();
        $activeEmployees = Employee::where('status', 'active')->count();
        $totalPayroll = Employee::where('status', 'active')->sum('salary');
        $avgSalary = Employee::where('status', 'active')->avg('salary') ?? 0;

        // Department distribution
        $departmentData = Employee::selectRaw('department, COUNT(*) as count')
            ->groupBy('department')
            ->pluck('count', 'department');

        // Salary ranges
        $salaryRanges = [
            '0-30K' => Employee::whereBetween('salary', [0, 30000])->count(),
            '30K-50K' => Employee::whereBetween('salary', [30001, 50000])->count(),
            '50K-80K' => Employee::whereBetween('salary', [50001, 80000])->count(),
            '80K-120K' => Employee::whereBetween('salary', [80001, 120000])->count(),
            '120K+' => Employee::where('salary', '>', 120000)->count(),
        ];

        // Payroll trends (last 6 months)
        $payrollTrendData = [];
        $payrollTrendLabels = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthYear = $date->format('M Y');
            $totalForMonth = Payroll::whereYear('payroll_date', $date->year)
                ->whereMonth('payroll_date', $date->month)
                ->sum('gross_salary');
            
            $payrollTrendLabels[] = $monthYear;
            $payrollTrendData[] = $totalForMonth;
        }

        // Recent activities
        $recentEmployees = Employee::latest()->take(3)->get();
        $recentPayrolls = Payroll::with('employee')->latest()->take(3)->get();

        return view('dashboard.index', compact(
            'totalEmployees',
            'activeEmployees', 
            'totalPayroll',
            'avgSalary',
            'departmentData',
            'salaryRanges',
            'payrollTrendData',
            'payrollTrendLabels',
            'recentEmployees',
            'recentPayrolls'
        ));
    }
}