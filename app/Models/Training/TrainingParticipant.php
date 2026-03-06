<?php
namespace App\Models\Training;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class TrainingParticipant extends Model
{
    protected $table = 'training_participants';
    protected $fillable = ['training_program_id','user_id','status','score','certificate_issued','certificate_date','remarks'];
    protected $casts = ['certificate_issued'=>'boolean','certificate_date'=>'date'];

    public function program()  { return $this->belongsTo(TrainingProgram::class, 'training_program_id'); }
    public function employee() { return $this->belongsTo(User::class, 'user_id'); }
}
