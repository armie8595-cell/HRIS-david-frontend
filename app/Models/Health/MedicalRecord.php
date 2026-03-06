<?php
namespace App\Models\Health;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    protected $table = 'medical_records';
    protected $fillable = ['user_id','record_date','type','provider','findings','recommendations','fit_to_work','attachment'];
    protected $casts = ['record_date'=>'date'];

    public function employee() { return $this->belongsTo(User::class, 'user_id'); }
}
