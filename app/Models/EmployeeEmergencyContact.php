<?php
// File: app/Models/EmployeeEmergencyContact.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeEmergencyContact extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','name','relationship','phone','phone_alt','address'];

    public function employee() { return $this->belongsTo(User::class, 'user_id'); }
}
