<?php
namespace App\Models\Discipline;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DisciplinaryCase extends Model
{
    use HasFactory;
    protected $table = 'disciplinary_cases';
    protected $fillable = ['case_number','employee_id','filed_by','incident_date','offense_category','offense_description','severity','status','resolution','resolved_date'];
    protected $casts = ['incident_date'=>'date','resolved_date'=>'date'];

    public function employee() { return $this->belongsTo(User::class, 'employee_id'); }
    public function filer()    { return $this->belongsTo(User::class, 'filed_by'); }
    public function notices()  { return $this->hasMany(DisciplinaryNotice::class); }
}
