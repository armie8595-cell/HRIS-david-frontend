<?php
// File: app/Models/Employee201Document.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee201Document extends Model
{
    use HasFactory;
    protected $table = 'employee_201_documents';
    protected $fillable = ['user_id','document_type','document_name','file_path','date_submitted','expiry_date','status','remarks'];
    protected $casts = ['date_submitted' => 'date', 'expiry_date' => 'date'];

    public function employee() { return $this->belongsTo(User::class, 'user_id'); }
}
