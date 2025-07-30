@extends('layouts.app')

@section('title', 'Dashboard - Employee Analytics')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-chart-line me-3"></i>
        Employee Analytics Dashboard
    </h1>
    <p class="page-subtitle">Comprehensive insights into your workforce and payroll data</p>
</div>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card" data-aos="fade-up" data-aos-delay="100">
            <span class="stats-number">{{ $totalEmployees }}</span>
            <div class="stats-label">
                <i class="fas fa-users me-2"></i>
                Total Employees
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: var(--success-gradient);" data-aos="fade-up" data-aos-delay="200">
            <span class="stats-number">{{ $activeEmployees }}</span>
            <div class="stats-label">
                <i class="fas fa-user-check me-2"></i>
                Active Employees
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: var(--secondary-gradient);" data-aos="fade-up" data-aos-delay="300">
            <span class="stats-number">KSh {{ number_format($totalPayroll, 0) }}</span>
            <div class="stats-label">
                <i class="fas fa-money-bill-wave me-2"></i>
                Monthly Payroll
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: var(--dark-gradient);" data-aos="fade-up" data-aos-delay="400">
            <span class="stats-number">KSh {{ number_format($avgSalary, 0) }}</span>
            <div class="stats-label">
                <i class="fas fa-calculator me-2"></i>
                Average Salary
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 1 -->
<div class="row mb-4">
    <!-- Department Distribution -->
    <div class="col-lg-6">
        <div class="card" data-aos="fade-right">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-building me-2"></i>
                    Employee Distribution by Department
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height: 300px;">
                    <canvas id="departmentChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Salary Range Distribution -->
    <div class="col-lg-6">
        <div class="card" data-aos="fade-left">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-money-bill me-2"></i>
                    Salary Range Distribution
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height: 300px;">
                    <canvas id="salaryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 2 -->
<div class="row mb-4">
    <!-- Payroll Trends -->
    <div class="col-lg-8">
        <div class="card" data-aos="fade-up">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-chart-line me-2"></i>
                    Payroll Trends (Last 6 Months)
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height: 350px;">
                    <canvas id="payrollTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Employee Status -->
    <div class="col-lg-4">
        <div class="card" data-aos="fade-up" data-aos-delay="200">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-circle me-2"></i>
                    Employee Status
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height: 350px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities -->
<div class="row">
    <div class="col-12">
        <div class="card" data-aos="fade-up">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title">
                    <i class="fas fa-clock me-2"></i>
                    Recent Activities
                </h5>
                <a href="{{ route('employees.index') }}" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @foreach($recentEmployees as $employee)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">New Employee Added</h6>
                            <p class="mb-1">{{ $employee->full_name }} joined as {{ $employee->position }}</p>
                            <small class="text-muted">{{ $employee->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    @endforeach
                    
                    @foreach($recentPayrolls as $payroll)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">Payroll Generated</h6>
                            <p class="mb-1">{{ $payroll->employee->full_name }} - KSh {{ number_format($payroll->net_salary, 0) }}</p>
                            <small class="text-muted">{{ $payroll->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize AOS
    AOS.init({
        duration: 1000,
        once: true
    });

    // Chart colors
    const colors = {
        primary: 'rgba(102, 126, 234, 0.8)',
        success: 'rgba(79, 172, 254, 0.8)',
        warning: 'rgba(255, 193, 7, 0.8)',
        danger: 'rgba(220, 53, 69, 0.8)',
        info: 'rgba(23, 162, 184, 0.8)',
        secondary: 'rgba(108, 117, 125, 0.8)'
    };

    // Department Distribution Chart
    const departmentCtx = document.getElementById('departmentChart').getContext('2d');
    new Chart(departmentCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($departmentData->keys()) !!},
            datasets: [{
                data: {!! json_encode($departmentData->values()) !!},
                backgroundColor: [
                    colors.primary,
                    colors.success,
                    colors.warning,
                    colors.danger,
                    colors.info,
                    colors.secondary
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });

    // Salary Range Chart
    const salaryCtx = document.getElementById('salaryChart').getContext('2d');
    new Chart(salaryCtx, {
        type: 'bar',
        data: {
            labels: ['0-30K', '30K-50K', '50K-80K', '80K-120K', '120K+'],
            datasets: [{
                label: 'Employees',
                data: {!! json_encode(array_values($salaryRanges)) !!},
                backgroundColor: [
                    colors.danger,
                    colors.warning,
                    colors.primary,
                    colors.success,
                    colors.info
                ],
                borderRadius: 8,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Payroll Trend Chart
    const payrollCtx = document.getElementById('payrollTrendChart').getContext('2d');
    new Chart(payrollCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($payrollTrendLabels) !!},
            datasets: [{
                label: 'Total Payroll (KSh)',
                data: {!! json_encode($payrollTrendData) !!},
                borderColor: colors.primary,
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: colors.primary,
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'KSh ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Employee Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'pie',
        data: {
            labels: ['Active', 'Inactive'],
            datasets: [{
                data: [{{ $activeEmployees }}, {{ $totalEmployees - $activeEmployees }}],
                backgroundColor: [colors.success, colors.danger],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });
});
</script>

<style>
.timeline {
    position: relative;
    padding: 0;
}

.timeline-item {
    position: relative;
    padding-left: 3rem;
    padding-bottom: 2rem;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 0.75rem;
    top: 2rem;
    height: calc(100% - 1rem);
    width: 2px;
    background: #dee2e6;
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 0.5rem;
    width: 1.5rem;
    height: 1.5rem;
    border-radius: 50%;
    border: 3px solid #fff;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.timeline-content {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 0.5rem;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

@media (max-width: 768px) {
    .chart-container {
        height: 250px !important;
    }
}
</style>
@endsection