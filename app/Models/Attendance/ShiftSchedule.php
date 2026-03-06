<?php
namespace App\Models\Attendance;
use Illuminate\Database\Eloquent\Model;

class ShiftSchedule extends Model
{
    protected $table = 'shift_schedules';
    protected $fillable = ['name','time_in','time_out','break_minutes','work_days','is_active'];
    protected $casts = ['work_days'=>'array','is_active'=>'boolean'];
}
