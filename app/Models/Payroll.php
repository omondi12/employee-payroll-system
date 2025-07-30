<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'gross_salary',
        'shif_deduction',
        'housing_levy', 
        'paye_deduction',
        'net_salary',
        'payroll_date'
    ];

    protected $casts = [
        'payroll_date' => 'date',
        'gross_salary' => 'decimal:2',
        'shif_deduction' => 'decimal:2',
        'housing_levy' => 'decimal:2',
        'paye_deduction' => 'decimal:2',
        'net_salary' => 'decimal:2'
    ];

    // Relationship with employee
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}