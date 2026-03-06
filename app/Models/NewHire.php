<?php

// File: app/Models/NewHire.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewHire extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_id', 'employee_id', 'department_id', 'position_id',
        'start_date', 'end_of_probation', 'direct_supervisor_id',
        'onboarding_checklist_id', 'checklist_progress', 'status',
    ];

    protected $casts = [
        'checklist_progress' => 'array',
        'start_date'         => 'date',
        'end_of_probation'   => 'date',
    ];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    // Alias for employee() so views/controllers can use ->user
    public function user()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'direct_supervisor_id');
    }

    public function onboardingChecklist()
    {
        return $this->belongsTo(OnboardingChecklist::class);
    }

    public function documents()
    {
        return $this->hasMany(NewHireDocument::class);
    }

    public function getChecklistProgressPercentAttribute(): int
    {
        $items = $this->onboardingChecklist?->items ?? [];
        if (empty($items)) return 0;
        $progress = $this->checklist_progress ?? [];
        $done = count(array_filter($progress));
        return (int) round(($done / count($items)) * 100);
    }
}
