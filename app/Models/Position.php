<?php

// File: app/Models/Position.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'code',
        'department_id',
        'level',
        'description',
        'requirements',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->code)) {
                $last = static::max('id') ?? 0;
                $model->code = 'POS-' . str_pad($last + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function employees()
    {
        return $this->hasMany(User::class, 'position_id');
    }

    public function getLevelBadgeAttribute(): string
    {
        $colors = [
            'entry'       => 'secondary',
            'mid'         => 'info',
            'senior'      => 'primary',
            'managerial'  => 'warning',
            'executive'   => 'danger',
        ];
        return $colors[$this->level] ?? 'secondary';
    }
}
