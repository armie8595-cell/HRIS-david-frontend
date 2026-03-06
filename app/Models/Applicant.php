<?php

// File: app/Models/Applicant.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_account_id', 'job_posting_id', 'first_name', 'last_name', 'email', 'phone',
        'address', 'date_of_birth', 'gender', 'civil_status',
        'highest_education', 'years_of_experience', 'resume_path',
        'cover_letter_path', 'source', 'referred_by', 'stage',
        'rejection_reason', 'notes', 'applied_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'applied_at' => 'datetime',
    ];

    // --------------------------
    // ACCESSORS
    // --------------------------

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getStageColorAttribute(): string
    {
        return match ($this->stage) {
            'applied'     => 'secondary',
            'screening'   => 'info',
            'exam'        => 'primary',
            'interview'   => 'warning',
            'job-offer'   => 'purple',
            'hired'       => 'success',
            'rejected'    => 'danger',
            default       => 'secondary',
        };
    }

    // --------------------------
    // SCOPES
    // --------------------------

    public function scopeByStage($query, string $stage)
    {
        return $query->where('stage', $stage);
    }

    public function scopeByJobPosting($query, int $jobPostingId)
    {
        return $query->where('job_posting_id', $jobPostingId);
    }

    // --------------------------
    // RELATIONSHIPS
    // --------------------------

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function interviews()
    {
        return $this->hasMany(Interview::class);
    }

    public function offerLetters()
    {
        return $this->hasMany(OfferLetter::class);
    }

    public function examAssessments()
    {
        return $this->hasMany(ExamAssessment::class);
    }

    /** Portal account that submitted this application */
    public function portalAccount()
    {
        return $this->belongsTo(ApplicantAccount::class, 'applicant_account_id');
    }
}
