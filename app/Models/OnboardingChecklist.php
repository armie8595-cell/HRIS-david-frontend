<?php

// File: app/Models/OnboardingChecklist.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OnboardingChecklist extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'items', 'department_id'];

    protected $casts = [
        'items' => 'array',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function newHires()
    {
        return $this->hasMany(NewHire::class);
    }

    public function scopeActive($query)
    {
        // All checklists are considered active unless soft-deleted
        return $query;
    }
}
