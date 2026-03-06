<?php
namespace App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AttendanceLog extends Model
{
    use HasFactory;
    protected $table = 'attendance_logs';
    protected $fillable = ['user_id','work_date','time_in','time_out','hours_worked','overtime_hours','late_minutes','undertime_minutes','status','remarks'];
    protected $casts = ['work_date'=>'date','time_in'=>'datetime','time_out'=>'datetime'];

    public function employee() { return $this->belongsTo(User::class, 'user_id'); }
}
