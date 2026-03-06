<?php
// File: app/Models/EmployeeDependent.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeDependent extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','name','relationship','birthdate','civil_status','is_beneficiary','contact_number','address'];
    protected $casts = ['birthdate' => 'date', 'is_beneficiary' => 'boolean'];

    public function employee() { return $this->belongsTo(User::class, 'user_id'); }
}
