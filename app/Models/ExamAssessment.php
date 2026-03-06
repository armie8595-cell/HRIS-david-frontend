<?php

// File: app/Models/ExamAssessment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamAssessment extends Model
{
    protected $fillable = [
        'applicant_id', 'title', 'exam_date', 'score',
        'max_score', 'result', 'administered_by', 'notes',
    ];

    protected $casts = [
        'exam_date' => 'date',
        'score'     => 'float',
        'max_score' => 'float',
    ];

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }

    public function getPercentageAttribute(): ?float
    {
        if ($this->max_score > 0 && $this->score !== null) {
            return round(($this->score / $this->max_score) * 100, 1);
        }
        return null;
    }
}
