@extends('layouts.app')

@section('title', 'Employee Management')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-users me-3"></i>
        Employee Management
    </h1>
    <p class="page-subtitle">Manage your workforce with ease and efficiency</p>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <span class="stats-number">{{ $employees->count() }}</span>
            <div class="stats-label">
                <i class="fas fa-users me-2"></i>
                Total Employees
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: var(--success-gradient);">
            <span class="stats-number">{{ $employees->where('status', 'active')->count() }}</span>
            <div class="stats-label">
                <i class="fas fa-user-check me-2"></i>
                Active Employees
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: var(--secondary-gradient);">
            <span class="stats-number">{{ $employees->unique('department')->count() }}</span>
            <div class="stats-label">
                <i class="fas fa-building me-2"></i>
                Departments
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="background: var(--dark-gradient);">
            <span class="stats-number">KSh {{ number_format($employees->sum('salary'), 0) }}</span>
            <div class="stats-label">
                <i class="fas fa-money-bill-wave me-2"></i>
                Total Payroll
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">
            <i class="fas fa-list me-2"></i>
            Employee Directory
        </h3>
        <a href="{{ route('employees.create') }}" class="btn btn-light">
            <i class="fas fa-plus me-2"></i>
            Add New Employee
        </a>
    </div>
    <div class="card-body">
        @if($employees->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag me-2"></i>ID</th>
                            <th><i class="fas fa-user me-2"></i>Full Name</th>
                            <th><i class="fas fa-envelope me-2"></i>Email</th>
                            <th><i class="fas fa-phone me-2"></i>Phone</th>
                            <th><i class="fas fa-briefcase me-2"></i>Position</th>
                            <th><i class="fas fa-building me-2"></i>Department</th>
                            <th><i class="fas fa-money-bill me-2"></i>Salary</th>
                            <th><i class="fas fa-calendar me-2"></i>Hire Date</th>
                            <th><i class="fas fa-circle me-2"></i>Status</th>
                            <th><i class="fas fa-cogs me-2"></i>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $employee)
                        <tr>
                            <td><strong>#{{ $employee->id }}</strong></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">
                                        {{ strtoupper(substr($employee->first_name, 0, 1) . substr($employee->last_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $employee->full_name }}</strong>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <i class="fas fa-envelope text-muted me-2"></i>
                                {{ $employee->email }}
                            </td>
                            <td>
                                <i class="fas fa-phone text-muted me-2"></i>
                                {{ $employee->phone ?: 'N/A' }}
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $employee->position }}</span>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $employee->department }}</span>
                            </td>
                            <td>
                                <strong class="text-success">
                                    <i class="fas fa-dollar-sign me-1"></i>
                                    {{ number_format($employee->salary, 0) }}
                                </strong>
                            </td>
                            <td>
                                <i class="fas fa-calendar text-muted me-2"></i>
                                {{ $employee->hire_date->format('M d, Y') }}
                            </td>
                            <td>
                                @if($employee->status === 'active')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Active
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle me-1"></i>
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-warning" title="Edit Employee">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this employee?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete Employee">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-users" style="font-size: 4rem; color: #dee2e6;"></i>
                </div>
                <h4 class="text-muted">No Employees Found</h4>
                <p class="text-muted">Get started by adding your first employee to the system.</p>
                <a href="{{ route('employees.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>
                    Add First Employee
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Floating Action Button -->
<a href="{{ route('employees.create') }}" class="btn btn-primary floating-action-btn" title="Add New Employee">
    <i class="fas fa-plus"></i>
</a>
@endsection

@section('scripts')
<script>
    // Add smooth hover effects
    document.addEventListener('DOMContentLoaded', function() {
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.02)';
                this.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = 'none';
            });
        });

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
    });
</script>
@endsection