@extends('layouts.app')

@section('title', $employee->full_name . ' - Employee Details')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-user me-3"></i>
        Employee Details
    </h1>
    <p class="page-subtitle">Comprehensive information for {{ $employee->full_name }}</p>
</div>

<div class="row">
    <!-- Employee Profile Card -->
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-id-card me-2"></i>
                    Profile
                </h3>
            </div>
            <div class="card-body">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px; font-size: 2.5rem; font-weight: bold;">
                    {{ strtoupper(substr($employee->first_name, 0, 1) . substr($employee->last_name, 0, 1)) }}
                </div>
                <h4 class="mb-1">{{ $employee->full_name }}</h4>
                <p class="text-muted mb-3">{{ $employee->position }}</p>
                
                @if($employee->status === 'active')
                    <span class="badge bg-success mb-3">
                        <i class="fas fa-check-circle me-1"></i>
                        Active Employee
                    </span>
                @else
                    <span class="badge bg-danger mb-3">
                        <i class="fas fa-times-circle me-1"></i>
                        Inactive Employee
                    </span>
                @endif

                <div class="d-grid gap-2">
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>
                        Edit Employee
                    </a>
                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this employee?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-trash me-2"></i>
                            Delete Employee
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Employee Information -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-info-circle me-2"></i>
                    Employee Information
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-user me-2"></i>
                            First Name
                        </h6>
                        <p class="h5">{{ $employee->first_name }}</p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-user me-2"></i>
                            Last Name
                        </h6>
                        <p class="h5">{{ $employee->last_name }}</p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            Email Address
                        </h6>
                        <p class="h5">
                            <a href="mailto:{{ $employee->email }}" class="text-decoration-none">
                                {{ $employee->email }}
                            </a>
                        </p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-phone me-2"></i>
                            Phone Number
                        </h6>
                        <p class="h5">
                            @if($employee->phone)
                                <a href="tel:{{ $employee->phone }}" class="text-decoration-none">
                                    {{ $employee->phone }}
                                </a>
                            @else
                                <span class="text-muted">Not provided</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-briefcase me-2"></i>
                            Position
                        </h6>
                        <p class="h5">
                            <span class="badge bg-primary">{{ $employee->position }}</span>
                        </p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-building me-2"></i>
                            Department
                        </h6>
                        <p class="h5">
                            <span class="badge bg-secondary">{{ $employee->department }}</span>
                        </p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-money-bill me-2"></i>
                            Monthly Salary
                        </h6>
                        <p class="h5 text-success">
                            <strong>KSh {{ number_format($employee->salary, 2) }}</strong>
                        </p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-calendar me-2"></i>
                            Hire Date
                        </h6>
                        <p class="h5">{{ $employee->hire_date->format('F d, Y') }}</p>
                        <small class="text-muted">
                            {{ $employee->hire_date->diffForHumans() }}
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payroll History -->
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">
                    <i class="fas fa-money-check-alt me-2"></i>
                    Payroll History
                </h3>
                <a href="{{ route('payrolls.create') }}?employee={{ $employee->id }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus me-2"></i>
                    Generate Payroll
                </a>
            </div>
            <div class="card-body">
                @if($employee->payrolls->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Gross Salary</th>
                                    <th>SHIF</th>
                                    <th>Housing Levy</th>
                                    <th>PAYE (30%)</th>
                                    <th>Net Salary</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($employee->payrolls->take(5) as $payroll)
                                <tr>
                                    <td>{{ $payroll->payroll_date->format('M d, Y') }}</td>
                                    <td class="text-success"><strong>KSh {{ number_format($payroll->gross_salary, 2) }}</strong></td>
                                    <td class="text-danger">-KSh {{ number_format($payroll->shif_deduction, 2) }}</td>
                                    <td class="text-danger">-KSh {{ number_format($payroll->housing_levy, 2) }}</td>
                                    <td class="text-danger">-KSh {{ number_format($payroll->paye_deduction, 2) }}</td>
                                    <td class="text-primary"><strong>KSh {{ number_format($payroll->net_salary, 2) }}</strong></td>
                                    <td>
                                        <a href="{{ route('payrolls.show', $payroll) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($employee->payrolls->count() > 5)
                        <div class="text-center mt-3">
                            <a href="{{ route('payrolls.index') }}?employee={{ $employee->id }}" class="btn btn-outline-primary">
                                <i class="fas fa-list me-2"></i>
                                View All Payroll Records
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-4">
                        <div class="mb-3">
                            <i class="fas fa-money-check-alt" style="font-size: 3rem; color: #dee2e6;"></i>
                        </div>
                        <h5 class="text-muted">No Payroll Records</h5>
                        <p class="text-muted">This employee doesn't have any payroll records yet.</p>
                        <a href="{{ route('payrolls.create') }}?employee={{ $employee->id }}" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i>
                            Generate First Payroll
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12 d-flex justify-content-center">
        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Back to Employee List
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animate cards
        const cards = document.querySelectorAll('.card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 150);
        });

        // Add hover effects to action buttons
        const buttons = document.querySelectorAll('.btn');
        buttons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>
@endsection