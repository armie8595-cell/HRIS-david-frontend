<?php
namespace App\Models\Training;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TrainingProgram extends Model
{
    use HasFactory;
    protected $table = 'training_programs';
    protected $fillable = ['title','category','description','provider','duration_hours','start_date','end_date','venue','max_participants','cost','status'];
    protected $casts = ['start_date'=>'date','end_date'=>'date'];

    public function participants() { return $this->hasMany(TrainingParticipant::class); }
}
