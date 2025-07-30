@extends('layouts.app')

@section('title', 'Generate Payroll')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-calculator me-3"></i>
        Generate Payroll
    </h1>
    <p class="page-subtitle">Calculate salary with automatic statutory deductions</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-money-check-alt me-2"></i>
                    Payroll Generation
                </h3>
            </div>
            <div class="card-body">
                <form action="{{ route('payrolls.store') }}" method="POST" id="payrollForm">
                    @csrf
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="employee_id" class="form-label">
                                <i class="fas fa-user me-2"></i>
                                Select Employee *
                            </label>
                            <select class="form-select @error('employee_id') is-invalid @enderror" 
                                    id="employee_id" name="employee_id" required onchange="updateSalaryInfo()">
                                <option value="">Choose Employee</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" 
                                            data-salary="{{ $employee->salary }}"
                                            data-name="{{ $employee->full_name }}"
                                            data-position="{{ $employee->position }}"
                                            {{ old('employee_id', request('employee')) == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->full_name }} - {{ $employee->position }}
                                    </option>
                                @endforeach
                            </select>
                            @error('employee_id')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="payroll_date" class="form-label">
                                <i class="fas fa-calendar me-2"></i>
                                Payroll Date *
                            </label>
                            <input type="date" class="form-control @error('payroll_date') is-invalid @enderror" 
                                   id="payroll_date" name="payroll_date" value="{{ old('payroll_date', date('Y-m-d')) }}" required>
                            @error('payroll_date')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Employee Info Display -->
                    <div class="row mb-4" id="employeeInfo" style="display: none;">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <div class="row">
                                    <div class="col-md-4">
                                        <h6 class="mb-1">
                                            <i class="fas fa-user me-2"></i>
                                            Employee Name
                                        </h6>
                                        <p class="mb-0" id="employeeName">-</p>
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-1">
                                            <i class="fas fa-briefcase me-2"></i>
                                            Position
                                        </h6>
                                        <p class="mb-0" id="employeePosition">-</p>
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-1">
                                            <i class="fas fa-money-bill me-2"></i>
                                            Basic Salary
                                        </h6>
                                        <p class="mb-0 text-success" id="employeeSalary">-</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Salary Calculation Preview -->
                    <div class="row mb-4" id="salaryCalculation" style="display: none;">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-calculator me-2"></i>
                                        Salary Calculation Preview
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-3">
                                            <div class="border-end pe-3">
                                                <h6 class="text-muted mb-2">Gross Salary</h6>
                                                <h4 class="text-success mb-0" id="grossSalary">KSh 0</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border-end pe-3">
                                                <h6 class="text-muted mb-2">SHIF Deduction</h6>
                                                <h4 class="text-danger mb-0">-KSh 500</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border-end pe-3">
                                                <h6 class="text-muted mb-2">Housing Levy</h6>
                                                <h4 class="text-danger mb-0">-KSh 500</h4>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <h6 class="text-muted mb-2">PAYE (30%)</h6>
                                            <h4 class="text-danger mb-0" id="payeDeduction">-KSh 0</h4>
                                        </div>
                                    </div>
                                    
                                    <hr class="my-3">
                                    
                                    <div class="text-center">
                                        <h5 class="text-muted mb-2">Net Salary</h5>
                                        <h2 class="text-primary mb-0" id="netSalary">KSh 0</h2>
                                        <small class="text-muted" id="deductionPercentage">0% deducted from gross</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Deduction Details -->
                    <div class="row mb-4" id="deductionDetails" style="display: none;">
                        <div class="col-12">
                            <div class="card border-warning">
                                <div class="card-header bg-warning text-dark">
                                    <h6 class="card-title mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Statutory Deduction Information
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="fas fa-shield-alt text-primary" style="font-size: 1.5rem;"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 class="mb-1">SHIF (Social Health Insurance Fund)</h6>
                                                    <p class="mb-0 text-muted">Fixed deduction: KSh 500</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="fas fa-home text-success" style="font-size: 1.5rem;"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 class="mb-1">Housing Levy</h6>
                                                    <p class="mb-0 text-muted">Fixed deduction: KSh 500</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="fas fa-percentage text-warning" style="font-size: 1.5rem;"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 class="mb-1">PAYE (Pay As You Earn)</h6>
                                                    <p class="mb-0 text-muted">30% of gross salary</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('payrolls.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Back to Payroll List
                                </a>
                                <button type="submit" class="btn btn-success" id="generateBtn" disabled>
                                    <i class="fas fa-calculator me-2"></i>
                                    Generate Payroll
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updateSalaryInfo() {
        const employeeSelect = document.getElementById('employee_id');
        const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
        
        if (selectedOption.value) {
            const salary = parseFloat(selectedOption.dataset.salary);
            const name = selectedOption.dataset.name;
            const position = selectedOption.dataset.position;
            
            // Update employee info
            document.getElementById('employeeName').textContent = name;
            document.getElementById('employeePosition').textContent = position;
            document.getElementById('employeeSalary').textContent = 'KSh ' + new Intl.NumberFormat().format(salary);
            
            // Calculate deductions
            const shifDeduction = 500;
            const housingLevy = 500;
            const payeDeduction = salary * 0.30;
            const netSalary = salary - shifDeduction - housingLevy - payeDeduction;
            const deductionPercentage = ((shifDeduction + housingLevy + payeDeduction) / salary * 100).toFixed(1);
            
            // Update calculation preview
            document.getElementById('grossSalary').textContent = 'KSh ' + new Intl.NumberFormat().format(salary);
            document.getElementById('payeDeduction').textContent = '-KSh ' + new Intl.NumberFormat().format(payeDeduction);
            document.getElementById('netSalary').textContent = 'KSh ' + new Intl.NumberFormat().format(netSalary);
            document.getElementById('deductionPercentage').textContent = deductionPercentage + '% deducted from gross';
            
            // Show sections
            document.getElementById('employeeInfo').style.display = 'block';
            document.getElementById('salaryCalculation').style.display = 'block';
            document.getElementById('deductionDetails').style.display = 'block';
            
            // Enable submit button
            document.getElementById('generateBtn').disabled = false;
            
            // Animate the calculation card
            const calcCard = document.getElementById('salaryCalculation');
            calcCard.style.opacity = '0';
            calcCard.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                calcCard.style.transition = 'all 0.6s ease';
                calcCard.style.opacity = '1';
                calcCard.style.transform = 'translateY(0)';
            }, 100);
            
        } else {
            // Hide sections
            document.getElementById('employeeInfo').style.display = 'none';
            document.getElementById('salaryCalculation').style.display = 'none';
            document.getElementById('deductionDetails').style.display = 'none';
            
            // Disable submit button
            document.getElementById('generateBtn').disabled = true;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize if employee is pre-selected
        updateSalaryInfo();
        
        // Form animation
        const form = document.querySelector('form');
        form.style.opacity = '0';
        form.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            form.style.transition = 'all 0.6s ease';
            form.style.opacity = '1';
            form.style.transform = 'translateY(0)';
        }, 200);

        // Add submit confirmation
        document.getElementById('payrollForm').addEventListener('submit', function(e) {
            const employeeSelect = document.getElementById('employee_id');
            const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
            const employeeName = selectedOption.dataset.name;
            
            if (!confirm(`Are you sure you want to generate payroll for ${employeeName}?`)) {
                e.preventDefault();
            }
        });
    });
</script>
@endsection