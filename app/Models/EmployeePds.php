<?php
// File: app/Models/EmployeePds.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePds extends Model
{
    protected $table = 'employee_pds';

    protected $fillable = [
        'user_id',
        // Personal
        'surname', 'first_name_pds', 'middle_name', 'name_extension',
        'date_of_birth', 'place_of_birth', 'sex', 'civil_status', 'civil_status_other',
        'height', 'weight', 'blood_type',
        'gsis_id_no', 'pagibig_id_no', 'philhealth_no', 'sss_no', 'tin_no', 'agency_employee_no',
        'citizenship', 'dual_citizenship_type', 'dual_citizenship_country',
        // Residential
        'res_house_no', 'res_street', 'res_subdivision', 'res_barangay', 'res_city', 'res_province', 'res_zip',
        // Permanent
        'perm_same_as_residential',
        'perm_house_no', 'perm_street', 'perm_subdivision', 'perm_barangay', 'perm_city', 'perm_province', 'perm_zip',
        'telephone_no', 'mobile_no', 'email_pds',
        // JSON sections
        'spouse', 'father', 'mother', 'children',
        'education', 'eligibility', 'work_experience',
        'voluntary_work', 'learning_development',
        'special_skills', 'distinctions', 'associations',
        'yes_no_answers', 'references',
        'is_submitted', 'submitted_at',
    ];

    protected $casts = [
        'date_of_birth'            => 'date',
        'perm_same_as_residential' => 'boolean',
        'is_submitted'             => 'boolean',
        'submitted_at'             => 'datetime',
        'spouse'                   => 'array',
        'father'                   => 'array',
        'mother'                   => 'array',
        'children'                 => 'array',
        'education'                => 'array',
        'eligibility'              => 'array',
        'work_experience'          => 'array',
        'voluntary_work'           => 'array',
        'learning_development'     => 'array',
        'special_skills'           => 'array',
        'distinctions'             => 'array',
        'associations'             => 'array',
        'yes_no_answers'           => 'array',
        'references'               => 'array',
    ];

    /** @return \Illuminate\Database\Eloquent\Relations\BelongsTo */
    public function employee()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
