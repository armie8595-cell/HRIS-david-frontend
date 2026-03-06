<?php
namespace App\Models\Training;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class EmployeeCertification extends Model
{
    protected $table = 'employee_certifications';
    protected $fillable = ['user_id','certification_name','issuing_body','issue_date','expiry_date','certificate_number','file_path','status'];
    protected $casts = ['issue_date'=>'date','expiry_date'=>'date'];

    public function employee() { return $this->belongsTo(User::class, 'user_id'); }
}
