<?php
namespace App\Models\Health;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class HealthIncident extends Model
{
    protected $table = 'health_incidents';
    protected $fillable = ['user_id','incident_date','incident_type','location','description','immediate_action','severity','reported_to_dole','status'];
    protected $casts = ['incident_date'=>'date','reported_to_dole'=>'boolean'];

    public function employee() { return $this->belongsTo(User::class, 'user_id'); }
}
