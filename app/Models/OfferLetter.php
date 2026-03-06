<?php

// File: app/Models/OfferLetter.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfferLetter extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_id', 'job_posting_id', 'position_id', 'department_id',
        'offered_salary', 'salary_type', 'start_date', 'probationary_period_months',
        'benefits', 'notes', 'offer_date', 'expiry_date', 'status',
        'accepted_at', 'declined_at', 'decline_reason', 'generated_by',
    ];

    protected $casts = [
        'benefits'       => 'array',
        'offer_date'     => 'date',
        'expiry_date'    => 'date',
        'start_date'     => 'date',
        'accepted_at'    => 'datetime',
        'declined_at'    => 'datetime',
        'offered_salary' => 'decimal:2',
    ];

    // ---- Backward-compat accessors ----

    public function getSalaryOfferedAttribute(): ?string
    {
        return $this->offered_salary;
    }

    public function getResponseDeadlineAttribute(): ?\Carbon\Carbon
    {
        return $this->expiry_date;
    }

    public function getIssuedAtAttribute(): ?\Carbon\Carbon
    {
        return $this->offer_date ? \Carbon\Carbon::parse($this->offer_date) : $this->created_at;
    }

    /** Alias so views can call $offerLetter->issuedBy */
    public function issuedBy()
    {
        return $this->generatedBy();
    }

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function generatedBy()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
