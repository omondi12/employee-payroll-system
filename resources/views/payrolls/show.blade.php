@extends('layouts.app')

@section('title', 'Payslip - ' . $payroll->employee->full_name)

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-receipt me-3"></i>
        Employee Payslip
    </h1>
    <p class="page-subtitle">Detailed salary breakdown for {{ $payroll->employee->full_name }}</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Payslip Card -->
        <div class="card" id="payslip">
            <div class="card-header text-center" style="background: var(--primary-gradient);">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <div class="rounded-circle bg-white text-primary d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px; font-size: 2rem; font-weight: bold;">
                            {{ strtoupper(substr($payroll->employee->first_name, 0, 1) . substr($payroll->employee->last_name, 0, 1)) }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h3 class="text-white mb-1">{{ $payroll->employee->full_name }}</h3>
                        <p class="text-white-50 mb-1">{{ $payroll->employee->position }}</p>
                        <p class="text-white-50 mb-0">{{ $payroll->employee->department }} Department</p>
                    </div>
                    <div class="col-md-3">
                        <div class="text-end">
                            <h6 class="text-white-50 mb-1">Payroll Date</h6>
                            <h5 class="text-white mb-0">{{ $payroll->payroll_date->format('M d, Y') }}</h5>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Company Header -->
                <div class="text-center mb-4">
                    <h4 class="text-primary mb-2">
                        <i class="fas fa-building me-2"></i>
                        Pulsewave Technologies Company Limited
                    </h4>
                    <p class="text-muted mb-0">Employee Payslip - {{ $payroll->payroll_date->format('F Y') }}</p>
                    <hr class="my-3">
                </div>

                <!-- Employee Details -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">
                            <i class="fas fa-user me-2"></i>
                            Employee Information
                        </h6>
                        <table class="table table-borderless">
                            <tr>
                                <td class="text-muted">Employee ID:</td>
                                <td><strong>#{{ $payroll->employee->id }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Full Name:</td>
                                <td><strong>{{ $payroll->employee->full_name }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Email:</td>
                                <td>{{ $payroll->employee->email }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Position:</td>
                                <td><span class="badge bg-primary">{{ $payroll->employee->position }}</span></td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-muted mb-3">
                            <i class="fas fa-calendar me-2"></i>
                            Payroll Information
                        </h6>
                        <table class="table table-borderless">
                            <tr>
                                <td class="text-muted">Payroll Date:</td>
                                <td><strong>{{ $payroll->payroll_date->format('F d, Y') }}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Department:</td>
                                <td><span class="badge bg-secondary">{{ $payroll->employee->department }}</span></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Hire Date:</td>
                                <td>{{ $payroll->employee->hire_date->format('M d, Y') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Status:</td>
                                <td>
                                    @if($payroll->employee->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Salary Breakdown -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-calculator me-2"></i>
                            Salary Breakdown
                        </h5>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead style="background: var(--primary-gradient); color: white;">
                                    <tr>
                                        <th>Description</th>
                                        <th class="text-end">Amount (KSh)</th>
                                        <th class="text-end">Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="table-success">
                                        <td>
                                            <strong>
                                                <i class="fas fa-money-bill me-2 text-success"></i>
                                                Gross Salary
                                            </strong>
                                        </td>
                                        <td class="text-end">
                                            <strong class="text-success">{{ number_format($payroll->gross_salary, 2) }}</strong>
                                        </td>
                                        <td class="text-end">
                                            <strong>100.0%</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3"><strong class="text-danger">Statutory Deductions</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4">
                                            <i class="fas fa-shield-alt me-2 text-primary"></i>
                                            SHIF (Social Health Insurance Fund)
                                        </td>
                                        <td class="text-end text-danger">-{{ number_format($payroll->shif_deduction, 2) }}</td>
                                        <td class="text-end">{{ number_format(($payroll->shif_deduction / $payroll->gross_salary) * 100, 1) }}%</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4">
                                            <i class="fas fa-home me-2 text-success"></i>
                                            Housing Levy
                                        </td>
                                        <td class="text-end text-danger">-{{ number_format($payroll->housing_levy, 2) }}</td>
                                        <td class="text-end">{{ number_format(($payroll->housing_levy / $payroll->gross_salary) * 100, 1) }}%</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4">
                                            <i class="fas fa-percentage me-2 text-warning"></i>
                                            PAYE (Pay As You Earn - 30%)
                                        </td>
                                        <td class="text-end text-danger">-{{ number_format($payroll->paye_deduction, 2) }}</td>
                                        <td class="text-end">{{ number_format(($payroll->paye_deduction / $payroll->gross_salary) * 100, 1) }}%</td>
                                    </tr>
                                    <tr class="table-warning">
                                        <td>
                                            <strong>
                                                <i class="fas fa-minus-circle me-2 text-danger"></i>
                                                Total Deductions
                                            </strong>
                                        </td>
                                        <td class="text-end">
                                            <strong class="text-danger">
                                                -{{ number_format($payroll->shif_deduction + $payroll->housing_levy + $payroll->paye_deduction, 2) }}
                                            </strong>
                                        </td>
                                        <td class="text-end">
                                            <strong>{{ number_format((($payroll->shif_deduction + $payroll->housing_levy + $payroll->paye_deduction) / $payroll->gross_salary) * 100, 1) }}%</strong>
                                        </td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td>
                                            <strong>
                                                <i class="fas fa-hand-holding-usd me-2 text-primary"></i>
                                                Net Salary (Take Home)
                                            </strong>
                                        </td>
                                        <td class="text-end">
                                            <strong class="text-primary h5">{{ number_format($payroll->net_salary, 2) }}</strong>
                                        </td>
                                        <td class="text-end">
                                            <strong>{{ number_format(($payroll->net_salary / $payroll->gross_salary) * 100, 1) }}%</strong>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-success text-white text-center">
                            <div class="card-body">
                                <i class="fas fa-money-bill-wave fa-2x mb-2"></i>
                                <h6>Gross Salary</h6>
                                <h4>KSh {{ number_format($payroll->gross_salary, 0) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-danger text-white text-center">
                            <div class="card-body">
                                <i class="fas fa-minus-circle fa-2x mb-2"></i>
                                <h6>Total Deductions</h6>
                                <h4>KSh {{ number_format($payroll->shif_deduction + $payroll->housing_levy + $payroll->paye_deduction, 0) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-primary text-white text-center">
                            <div class="card-body">
                                <i class="fas fa-wallet fa-2x mb-2"></i>
                                <h6>Net Salary</h6>
                                <h4>KSh {{ number_format($payroll->net_salary, 0) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="text-center text-muted">
                    <hr class="my-4">
                    <p class="mb-2">
                        <i class="fas fa-info-circle me-2"></i>
                        This payslip is computer generated and does not require a signature.
                    </p>
                    <p class="mb-0">
                        Generated on {{ now()->format('F d, Y \a\t H:i A') }} | 
                        Payroll ID: #{{ $payroll->id }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="row mt-4">
            <div class="col-12 d-flex justify-content-between">
                <a href="{{ route('payrolls.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Back to Payroll List
                </a>
                <div>
                    <a href="{{ route('employees.show', $payroll->employee) }}" class="btn btn-outline-info me-2">
                        <i class="fas fa-user me-2"></i>
                        View Employee
                    </a>
                    <button onclick="printPayslip()" class="btn btn-success">
                        <i class="fas fa-print me-2"></i>
                        Print Payslip
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function printPayslip() {
        // Create print-friendly version
        const payslip = document.getElementById('payslip').cloneNode(true);
        const printWindow = window.open('', '_blank');
        
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Payslip - {{ $payroll->employee->full_name }}</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
                <style>
                    body { font-family: Arial, sans-serif; }
                    .card { border: 1px solid #ddd; box-shadow: none; }
                    .card-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important; }
                    @media print {
                        .btn { display: none; }
                        body { print-color-adjust: exact; }
                    }
                </style>
            </head>
            <body class="p-3">
                ${payslip.outerHTML}
            </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.onload = function() {
            printWindow.print();
            printWindow.close();
        };
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Animate the payslip
        const payslip = document.getElementById('payslip');
        payslip.style.opacity = '0';
        payslip.style.transform = 'translateY(30px)';
        
        setTimeout(() => {
            payslip.style.transition = 'all 0.8s ease';
            payslip.style.opacity = '1';
            payslip.style.transform = 'translateY(0)';
        }, 200);

        // Animate summary cards
        const summaryCards = document.querySelectorAll('.row .card');
        summaryCards.forEach((card, index) => {
            if (card.classList.contains('bg-success') || card.classList.contains('bg-danger') || card.classList.contains('bg-primary')) {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 1000 + (index * 200));
            }
        });

        // Add hover effects to table rows
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                if (!this.classList.contains('table-success') && !this.classList.contains('table-warning') && !this.classList.contains('table-primary')) {
                    this.style.backgroundColor = 'rgba(102, 126, 234, 0.1)';
                }
            });
            
            row.addEventListener('mouseleave', function() {
                if (!this.classList.contains('table-success') && !this.classList.contains('table-warning') && !this.classList.contains('table-primary')) {
                    this.style.backgroundColor = '';
                }
            });
        });
    });
</script>
@endsection