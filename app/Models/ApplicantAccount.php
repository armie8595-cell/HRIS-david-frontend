<?php

// File: app/Models/ApplicantAccount.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class ApplicantAccount extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'applicant_accounts';

    /**
     * The guard used for this model.
     */
    protected $guard = 'applicant';

    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone',
        'password', 'profile_photo', 'email_verified',
        'email_verification_token', 'status',
    ];

    protected $hidden = [
        'password', 'remember_token', 'email_verification_token',
    ];

    protected $casts = [
        'email_verified'  => 'boolean',
    ];

    // --------------------------
    // ACCESSORS
    // --------------------------

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    // --------------------------
    // RELATIONSHIPS
    // --------------------------

    /** All applications submitted by this portal account */
    public function applicants()
    {
        return $this->hasMany(Applicant::class, 'applicant_account_id');
    }

    /** PDS data for this portal account */
    public function pds()
    {
        return $this->hasOne(ApplicantPds::class, 'applicant_account_id');
    }
}
