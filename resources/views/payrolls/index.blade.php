@extends('layouts.app')

@section('title', 'Payroll Management')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-money-check-alt me-3"></i>
        Payroll Management
    </h1>
    <p class="page-subtitle">Manage employee payroll and salary calculations</p>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <span class="stats-number">{{ $payrolls->count() }}</span>
            <div class="stats-label">
                <i class="fas fa-receipt me-2"></i>
                Total Payrolls
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: var(--success-gradient);">
            <span class="stats-number">KSh {{ number_format($payrolls->sum('gross_salary'), 0) }}</span>
            <div class="stats-label">
                <i class="fas fa-dollar-sign me-2"></i>
                Total Gross Pay
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: var(--secondary-gradient);">
            <span class="stats-number">KSh {{ number_format($payrolls->sum('paye_deduction') + $payrolls->sum('shif_deduction') + $payrolls->sum('housing_levy'), 0) }}</span>
            <div class="stats-label">
                <i class="fas fa-minus-circle me-2"></i>
                Total Deductions
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: var(--dark-gradient);">
            <span class="stats-number">KSh {{ number_format($payrolls->sum('net_salary'), 0) }}</span>
            <div class="stats-label">
                <i class="fas fa-hand-holding-usd me-2"></i>
                Total Net Pay
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">
            <i class="fas fa-list me-2"></i>
            Payroll Records
        </h3>
        <a href="{{ route('payrolls.create') }}" class="btn btn-light">
            <i class="fas fa-plus me-2"></i>
            Generate New Payroll
        </a>
    </div>
    <div class="card-body">
        @if($payrolls->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag me-2"></i>ID</th>
                            <th><i class="fas fa-user me-2"></i>Employee</th>
                            <th><i class="fas fa-calendar me-2"></i>Payroll Date</th>
                            <th><i class="fas fa-money-bill me-2"></i>Gross Salary</th>
                            <th><i class="fas fa-shield-alt me-2"></i>SHIF</th>
                            <th><i class="fas fa-home me-2"></i>Housing Levy</th>
                            <th><i class="fas fa-percentage me-2"></i>PAYE (30%)</th>
                            <th><i class="fas fa-wallet me-2"></i>Net Salary</th>
                            <th><i class="fas fa-cogs me-2"></i>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payrolls as $payroll)
                        <tr>
                            <td><strong>#{{ $payroll->id }}</strong></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px; font-size: 0.8rem; font-weight: bold;">
                                        {{ strtoupper(substr($payroll->employee->first_name, 0, 1) . substr($payroll->employee->last_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $payroll->employee->full_name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $payroll->employee->position }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <i class="fas fa-calendar text-muted me-2"></i>
                                {{ $payroll->payroll_date->format('M d, Y') }}
                                <br>
                                <small class="text-muted">{{ $payroll->payroll_date->diffForHumans() }}</small>
                            </td>
                            <td>
                                <strong class="text-success">
                                    KSh {{ number_format($payroll->gross_salary, 2) }}
                                </strong>
                            </td>
                            <td>
                                <span class="text-danger">
                                    -KSh {{ number_format($payroll->shif_deduction, 2) }}
                                </span>
                            </td>
                            <td>
                                <span class="text-danger">
                                    -KSh {{ number_format($payroll->housing_levy, 2) }}
                                </span>
                            </td>
                            <td>
                                <span class="text-danger">
                                    -KSh {{ number_format($payroll->paye_deduction, 2) }}
                                </span>
                            </td>
                            <td>
                                <strong class="text-primary">
                                    KSh {{ number_format($payroll->net_salary, 2) }}
                                </strong>
                                <br>
                                <small class="text-muted">
                                    {{ number_format(($payroll->net_salary / $payroll->gross_salary) * 100, 1) }}% of gross
                                </small>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('payrolls.show', $payroll) }}" class="btn btn-sm btn-outline-primary" title="View Payslip">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('employees.show', $payroll->employee) }}" class="btn btn-sm btn-outline-info" title="View Employee">
                                        <i class="fas fa-user"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Payroll Summary Section -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-chart-pie me-2"></i>
                                Payroll Summary
                            </h5>
                            <div class="row text-center">
                                <div class="col-md-3">
                                    <div class="border-end">
                                        <h6 class="text-muted mb-1">Average Gross Salary</h6>
                                        <h4 class="text-success">KSh {{ number_format($payrolls->avg('gross_salary'), 2) }}</h4>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border-end">
                                        <h6 class="text-muted mb-1">Average Net Salary</h6>
                                        <h4 class="text-primary">KSh {{ number_format($payrolls->avg('net_salary'), 2) }}</h4>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="border-end">
                                        <h6 class="text-muted mb-1">Total Tax Collected</h6>
                                        <h4 class="text-warning">KSh {{ number_format($payrolls->sum('paye_deduction'), 2) }}</h4>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="text-muted mb-1">Average Deduction Rate</h6>
                                    <h4 class="text-danger">
                                        {{ $payrolls->count() > 0 ? number_format((($payrolls->sum('paye_deduction') + $payrolls->sum('shif_deduction') + $payrolls->sum('housing_levy')) / $payrolls->sum('gross_salary')) * 100, 1) : 0 }}%
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-money-check-alt" style="font-size: 4rem; color: #dee2e6;"></i>
                </div>
                <h4 class="text-muted">No Payroll Records Found</h4>
                <p class="text-muted">Get started by generating payroll for your employees.</p>
                <a href="{{ route('payrolls.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>
                    Generate First Payroll
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Floating Action Button -->
<a href="{{ route('payrolls.create') }}" class="btn btn-success floating-action-btn" title="Generate New Payroll">
    <i class="fas fa-plus"></i>
</a>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animate stats cards
        const statsCards = document.querySelectorAll('.stats-card');
        statsCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });

        // Add hover effects to table rows
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.01)';
                this.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
                this.style.borderRadius = '10px';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = 'none';
                this.style.borderRadius = '';
            });
        });

        // Animate the main card
        const mainCard = document.querySelector('.card');
        mainCard.style.opacity = '0';
        mainCard.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            mainCard.style.transition = 'all 0.8s ease';
            mainCard.style.opacity = '1';
            mainCard.style.transform = 'translateY(0)';
        }, 400);
    });
</script>
@endsection