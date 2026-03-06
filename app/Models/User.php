<?php

// File: app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'employee_id',
        'first_name',
        'last_name',
        'email',
        'password',
        'role',
        'department_id',
        'position_id',
        'status',
        'profile_photo',
        'phone',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'last_login_at'     => 'datetime',
    ];

    // --------------------------
    // ACCESSORS
    // --------------------------

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->profile_photo) {
            return asset('storage/' . $this->profile_photo);
        }
        return "https://ui-avatars.com/api/?name=" . urlencode($this->full_name) . "&background=1565C0&color=fff";
    }

    // --------------------------
    // SCOPES
    // --------------------------

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // --------------------------
    // RELATIONSHIPS
    // --------------------------

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function dependents()
    {
        return $this->hasMany(EmployeeDependent::class, 'user_id');
    }

    public function emergencyContacts()
    {
        return $this->hasMany(EmployeeEmergencyContact::class, 'user_id');
    }

    public function contracts()
    {
        return $this->hasMany(EmployeeContract::class, 'user_id');
    }

    public function documents201()
    {
        return $this->hasMany(Employee201Document::class, 'user_id');
    }

    public function pds()
    {
        return $this->hasOne(EmployeePds::class, 'user_id');
    }

    // Leave / Attendance / Training (added as modules are built)
    public function leaveApplications()
    {
        return $this->hasMany(\App\Models\Leave\LeaveApplication::class, 'user_id');
    }
}

