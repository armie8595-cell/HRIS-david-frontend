<?php
namespace App\Models\Leave;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LeaveApplication extends Model
{
    use HasFactory;
    protected $table = 'leave_applications';
    protected $fillable = ['user_id','leave_type_id','date_from','date_to','days_applied','reason','status','approved_by','approved_at','remarks','attachment'];
    protected $casts = ['date_from'=>'date','date_to'=>'date','approved_at'=>'datetime'];

    public function employee()  { return $this->belongsTo(User::class, 'user_id'); }
    public function leaveType() { return $this->belongsTo(LeaveType::class); }
    public function approver()  { return $this->belongsTo(User::class, 'approved_by'); }
}
