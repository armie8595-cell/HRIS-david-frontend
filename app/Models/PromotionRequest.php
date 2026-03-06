<?php

// File: app/Models/PromotionRequest.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromotionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'requested_by', 'current_position_id', 'proposed_position_id',
        'current_salary', 'proposed_salary', 'justification', 'performance_review_id',
        'supporting_documents_path', 'status', 'reviewed_by', 'review_date',
        'review_remarks', 'approved_by', 'approval_date', 'effective_date',
    ];

    protected $casts = [
        'current_salary'  => 'decimal:2',
        'proposed_salary' => 'decimal:2',
        'review_date'     => 'date',
        'approval_date'   => 'date',
        'effective_date'  => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function currentPosition()
    {
        return $this->belongsTo(Position::class, 'current_position_id');
    }

    public function proposedPosition()
    {
        return $this->belongsTo(Position::class, 'proposed_position_id');
    }

    public function performanceReview()
    {
        return $this->belongsTo(PerformanceReview::class);
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'draft'        => 'secondary',
            'for_review'   => 'warning',
            'approved'     => 'success',
            'disapproved'  => 'danger',
            'implemented'  => 'info',
            default        => 'secondary',
        };
    }

    // ── Backward-compat aliases for views ──

    /** Alias: proposedPosition() */
    public function newPosition()
    {
        return $this->proposedPosition();
    }

    /** Alias: requestedBy() */
    public function recommendedBy()
    {
        return $this->requestedBy();
    }

    public function getNewPositionIdAttribute(): ?int
    {
        return $this->proposed_position_id;
    }

    public function getNewSalaryAttribute(): mixed
    {
        return $this->proposed_salary;
    }

    public function getReasonAttribute(): ?string
    {
        return $this->justification;
    }

    public function getApprovedAtAttribute(): mixed
    {
        return $this->approval_date ? \Carbon\Carbon::parse($this->approval_date) : null;
    }

    public function getRemarksAttribute(): ?string
    {
        return $this->review_remarks;
    }
}
