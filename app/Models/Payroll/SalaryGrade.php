<?php
namespace App\Models\Payroll;
use Illuminate\Database\Eloquent\Model;

class SalaryGrade extends Model
{
    protected $table = 'salary_grades';
    protected $fillable = ['grade','step','monthly_rate','daily_rate','hourly_rate','is_active'];
    protected $casts = ['is_active'=>'boolean'];
}
