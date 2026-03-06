<?php
namespace App\Models\Payroll;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PayrollPeriod extends Model
{
    use HasFactory;
    protected $table = 'payroll_periods';
    protected $fillable = ['name','period_start','period_end','pay_date','status','remarks'];
    protected $casts = ['period_start'=>'date','period_end'=>'date','pay_date'=>'date'];

    public function records() { return $this->hasMany(PayrollRecord::class); }
}
