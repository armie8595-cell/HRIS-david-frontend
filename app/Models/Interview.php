<?php

// File: app/Models/Interview.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property \Carbon\Carbon $scheduled_date
 */
class Interview extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_id', 'job_posting_id', 'interview_type', 'interview_mode',
        'scheduled_date', 'scheduled_time', 'duration_minutes',
        'location_or_link', 'interviewer_ids', 'notes', 'status', 'result',
        'interviewer_notes', 'rating',
    ];

    protected $casts = [
        'interviewer_ids' => 'array',
        'scheduled_date' => 'date',
    ];

    // ---- Backward-compat accessors (for views that reference old names) ----

    public function getTypeAttribute(): string
    {
        return $this->interview_type ?? '';
    }

    public function getInterviewDateAttribute(): ?\Carbon\Carbon
    {
        if (!$this->scheduled_date) {
            return null;
        }
        $time = $this->scheduled_time ?? '00:00';
        return \Carbon\Carbon::parse($this->getRawOriginal('scheduled_date') . ' ' . $time);
    }

    public function getLocationAttribute(): ?string
    {
        return $this->location_or_link;
    }

    public function getFeedbackAttribute(): ?string
    {
        return $this->interviewer_notes;
    }

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function interviewers()
    {
        return User::whereIn('id', $this->interviewer_ids ?? [])->get();
    }
}
