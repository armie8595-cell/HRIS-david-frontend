<?php
namespace App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class OvertimeRequest extends Model
{
    protected $table = 'overtime_requests';
    protected $fillable = ['user_id','ot_date','ot_start','ot_end','requested_hours','reason','status','approved_by','approved_at','remarks'];
    protected $casts = ['ot_date'=>'date','approved_at'=>'datetime'];

    public function employee() { return $this->belongsTo(User::class, 'user_id'); }
    public function approver() { return $this->belongsTo(User::class, 'approved_by'); }
}
