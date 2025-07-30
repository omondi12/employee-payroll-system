# Employee Payroll Management System

> A modern Laravel application for comprehensive employee management and automated payroll generation with statutory deductions for Pulsewave Technologies.

 
## Features

### Employee Management
- **Complete CRUD Operations** - Create, Read, Update, Delete employees
- **Employee Profiles** - Detailed employee information with professional display
- **Department Management** - Organize employees by departments
- **Status Tracking** - Active/Inactive employee management

###Payroll System
- **Automated Calculations** - Intelligent payroll processing
- **Statutory Deductions**:
  - **SHIF** (Social Health Insurance Fund): KSh 500
  - **Housing Levy**: KSh 500  
  - **PAYE** (Pay As You Earn): 30% of gross salary
- **Professional Payslips** - Print-ready payslip generation
- **Payroll History** - Complete payroll tracking and records

### Analytics Dashboard
- **Interactive Charts** - Department distribution, salary analysis
- **Real-time Statistics** - Employee counts, payroll totals
- **Trend Analysis** - Payroll trends over time
- **Activity Timeline** - Recent employee and payroll activities

### Modern UI/UX
- **Responsive Design** - Works on desktop, tablet, and mobile
- **Dark/Light Mode** - Toggle between themes
- **Smooth Animations** - Professional hover effects and transitions
- **Modern Design** - Beautiful gradients and professional styling

## Tech Stack

- **Backend**: Laravel 12.x, PHP 8.1+
- **Frontend**: Bootstrap 5.3, Chart.js, Font Awesome
- **Database**: MySQL
- **Features**: Responsive Design, Dark Mode, Interactive Charts

##Requirements

- PHP 8.1 or higher
- Composer (PHP package manager)
- Node.js & NPM
- MySQL database
- XAMPP (recommended for local development)

##Installation

### 1. Clone Repository
```bash
git clone https://github.com/omondi12/employee-payroll-system.git
cd employee-payroll-system
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
npm install bootstrap @popperjs/core
npm install chart.js
npm run build
```

### 3. Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Configuration
Update your `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_payroll
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Database Setup
- Start XAMPP (Apache & MySQL)
- Create database `employee_payroll` in phpMyAdmin
- Run migrations:
```bash
php artisan migrate
```

### 6. Launch Application
```bash
php artisan serve
```

**Access at:** `http://127.0.0.1:8000`

##Business Logic

### Payroll Calculation
```
Gross Salary = Employee's Monthly Salary
SHIF Deduction = KSh 500 (Fixed)
Housing Levy = KSh 500 (Fixed)
PAYE Deduction = Gross Salary × 30%
Net Salary = Gross Salary - (SHIF + Housing Levy + PAYE)
```

### Key Workflows
1. **Employee Management** → Add, edit, view, delete employees
2. **Salary Assignment** → Set monthly compensation
3. **Payroll Generation** → Automatic calculation with deductions
4. **Payslip Printing** → Professional payslip generation

##Project Structure

```
employee-payroll-system/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── EmployeeController.php
│   │   └── PayrollController.php
│   └── Models/
│       ├── Employee.php
│       └── Payroll.php
├── database/migrations/
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── dashboard/index.blade.php
│   ├── employees/
│   └── payrolls/
├── routes/web.php
└── README.md
```

## Features Implemented

- [x] Employee CRUD Operations
- [x] Salary Assignment
- [x] Automated Payroll Generation
- [x] SHIF, Housing Levy, PAYE Deductions (as specified)
- [x] Laravel Framework Implementation
- [x] Modern Responsive UI
- [x] Dark/Light Mode Toggle
- [x] Interactive Dashboard with Charts
- [x] Print Functionality
- [x] Data Validation & Error Handling

##Usage

### Managing Employees
1. Navigate to **Dashboard** → **Employees**
2. Click **Add New Employee**
3. Fill employee details and save
4. View, edit, or delete from employee list

### Generating Payroll
1. Go to **Payroll** section
2. Click **Generate New Payroll**
3. Select employee and date
4. System calculates deductions automatically
5. Review and generate payslip

##Statutory Deductions (Kenya)

- **SHIF**: KSh 500 (Social Health Insurance Fund)
- **Housing Levy**: KSh 500 (Affordable Housing Levy)
- **PAYE**: 30% of gross salary (Pay As You Earn Tax)

##Development

Built following Laravel best practices:
- MVC Architecture
- Eloquent ORM Relationships
- Form Request Validation
- Database Migrations
- Blade Templating
- Responsive Design

 