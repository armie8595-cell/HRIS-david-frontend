<?php

// File: app/Models/JobPosting.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobPosting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'code', 'department_id', 'position_id', 'employment_type',
        'level', 'slots', 'salary_min', 'salary_max', 'show_salary',
        'description', 'requirements', 'status', 'posted_by', 'deadline',
    ];

    protected $casts = [
        'show_salary' => 'boolean',
        'deadline' => 'date',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
    ];

    // --------------------------
    // BOOT — auto-generate code
    // --------------------------

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->code)) {
                $year = now()->year;
                $count = self::whereYear('created_at', $year)->count() + 1;
                $model->code = 'JOB-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    // --------------------------
    // ACCESSORS
    // --------------------------

    public function getSlotsRemainingAttribute(): int
    {
        $hired = $this->applicants()->whereIn('stage', ['hired'])->count();
        return max(0, $this->slots - $hired);
    }

    // --------------------------
    // SCOPES
    // --------------------------

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    // --------------------------
    // RELATIONSHIPS
    // --------------------------

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function applicants()
    {
        return $this->hasMany(Applicant::class);
    }
}
