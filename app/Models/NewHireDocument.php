<?php

// File: app/Models/NewHireDocument.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewHireDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'new_hire_id', 'document_type', 'file_path',
        'submitted_at', 'verified_by', 'verified_at', 'status', 'remarks',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'verified_at'  => 'datetime',
    ];

    public function newHire()
    {
        return $this->belongsTo(NewHire::class);
    }

    public function verifiedByUser()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending'   => 'warning',
            'submitted' => 'info',
            'verified'  => 'success',
            'rejected'  => 'danger',
            default     => 'secondary',
        };
    }
}
