<?php
namespace App\Models\Payroll;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class PayrollRecord extends Model
{
    protected $table = 'payroll_records';
    protected $fillable = ['payroll_period_id','user_id','basic_pay','overtime_pay','allowances','thirteenth_month','gross_pay','sss','philhealth','pagibig','tax_withheld','other_deductions','total_deductions','net_pay','status'];

    public function period()   { return $this->belongsTo(PayrollPeriod::class, 'payroll_period_id'); }
    public function employee() { return $this->belongsTo(User::class, 'user_id'); }
}
