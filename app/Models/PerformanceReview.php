<?php

// File: app/Models/PerformanceReview.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'reviewer_id', 'review_period', 'review_year',
        'criteria', 'total_score', 'rating_label', 'comments',
        'status', 'submitted_at',
        // Score columns added by migration
        'review_date', 'kpi_score', 'attitude_score', 'skills_score',
        'attendance_score', 'overall_rating', 'goals',
    ];

    protected $casts = [
        'criteria'         => 'array',
        'total_score'      => 'decimal:2',
        'submitted_at'     => 'datetime',
        'review_date'      => 'date',
        'kpi_score'        => 'decimal:2',
        'attitude_score'   => 'decimal:2',
        'skills_score'     => 'decimal:2',
        'attendance_score' => 'decimal:2',
        'overall_rating'   => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function promotionRequests()
    {
        return $this->hasMany(PromotionRequest::class);
    }

    public static function computeRatingLabel(float $score): string
    {
        if ($score >= 4.5) return 'Outstanding';
        if ($score >= 3.5) return 'Very Satisfactory';
        if ($score >= 2.5) return 'Satisfactory';
        return 'Unsatisfactory';
    }
}
