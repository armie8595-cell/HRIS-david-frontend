<?php

// File: app/Models/Department.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'head_id',
        'manager_id',
        'description',
        'status',
    ];

    // Virtual accessor so forms using manager_id map to head_id
    public function getManagerIdAttribute(): mixed
    {
        return $this->head_id;
    }

    public function setManagerIdAttribute($value): void
    {
        $this->attributes['head_id'] = $value;
    }

    public function head()
    {
        return $this->belongsTo(User::class, 'head_id');
    }

    // Alias for head() so views can call $department->manager
    public function manager()
    {
        return $this->belongsTo(User::class, 'head_id');
    }

    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    public function employees()
    {
        return $this->hasMany(User::class, 'department_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
