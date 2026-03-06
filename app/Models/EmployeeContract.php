<?php
// File: app/Models/EmployeeContract.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeContract extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','contract_type','start_date','end_date','terms','file_path','status'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function employee() { return $this->belongsTo(User::class, 'user_id'); }
}
