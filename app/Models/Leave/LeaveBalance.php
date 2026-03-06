<?php
namespace App\Models\Leave;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class LeaveBalance extends Model
{
    protected $table = 'leave_balances';
    protected $fillable = ['user_id','leave_type_id','year','entitled','used','balance'];

    public function employee()  { return $this->belongsTo(User::class, 'user_id'); }
    public function leaveType() { return $this->belongsTo(LeaveType::class); }
}
