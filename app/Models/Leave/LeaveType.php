<?php
namespace App\Models\Leave;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LeaveType extends Model
{
    use HasFactory;
    protected $table = 'leave_types';
    protected $fillable = ['name','code','days_allowed','is_paid','with_pay','requires_approval','is_active','description'];
    protected $casts = ['is_paid'=>'boolean','with_pay'=>'boolean','requires_approval'=>'boolean','is_active'=>'boolean'];

    public function applications() { return $this->hasMany(LeaveApplication::class); }
    public function balances()     { return $this->hasMany(LeaveBalance::class); }
}
