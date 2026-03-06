<?php
namespace App\Models\Health;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class HmoEnrollment extends Model
{
    protected $table = 'hmo_enrollments';
    protected $fillable = ['user_id','hmo_provider','membership_number','effectivity_date','expiry_date','plan_type','mbl','status'];
    protected $casts = ['effectivity_date'=>'date','expiry_date'=>'date'];

    public function employee() { return $this->belongsTo(User::class, 'user_id'); }
}
