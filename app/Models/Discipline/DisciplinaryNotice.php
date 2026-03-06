<?php
namespace App\Models\Discipline;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class DisciplinaryNotice extends Model
{
    protected $table = 'disciplinary_notices';
    protected $fillable = ['disciplinary_case_id','employee_id','notice_type','date_issued','response_deadline','content','employee_response','response_date','status','attachment'];
    protected $casts = ['date_issued'=>'date','response_deadline'=>'date','response_date'=>'date'];

    public function case()     { return $this->belongsTo(DisciplinaryCase::class, 'disciplinary_case_id'); }
    public function employee() { return $this->belongsTo(User::class, 'employee_id'); }
}
