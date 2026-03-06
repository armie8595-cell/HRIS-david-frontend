<?php

// File: app/Models/ApplicantPds.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicantPds extends Model
{
    protected $table = 'applicant_pds';

    protected $fillable = [
        'applicant_account_id',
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

    // --------------------------
    // PDS COMPLETENESS CHECK
    // --------------------------

    /**
     * Required scalar fields (non-JSON) that must be filled before an applicant can submit a job application.
     * These mirror the information HR validates in the CS Form 212 (Philippine PDS).
     */
    public static array $requiredFields = [
        // I. Personal Information — Name
        'surname'           => 'Surname',
        'first_name_pds'    => 'First Name',
        // I. Personal Information — Basic Info
        'date_of_birth'     => 'Date of Birth',
        'place_of_birth'    => 'Place of Birth',
        'sex'               => 'Sex',
        'civil_status'      => 'Civil Status',
        'citizenship'       => 'Citizenship',
        // I. Personal Information — Body Measurements
        'height'            => 'Height (m)',
        'weight'            => 'Weight (kg)',
        'blood_type'        => 'Blood Type',
        // I. Personal Information — Residential Address
        'res_barangay'      => 'Barangay (Residential)',
        'res_city'          => 'City/Municipality (Residential)',
        'res_province'      => 'Province (Residential)',
        'res_zip'           => 'ZIP Code (Residential)',
        // I. Personal Information — Contact
        'mobile_no'         => 'Mobile Number',
        'email_pds'         => 'Email Address (PDS)',
    ];

    /**
     * Required JSON/array sections. Each entry is checked that the array is non-empty
     * and contains at least one row with the specified key filled.
     */
    public static array $requiredArrayFields = [
        // III. Educational Background — at least one completed row
        'education' => [
            'label'    => 'Educational Background (at least one entry)',
            'required_key' => 'school',
        ],
        // II. Family Background — father surname
        'father' => [
            'label'    => 'Father\'s Surname',
            'required_key' => 'surname',
        ],
        // II. Family Background — mother maiden surname (portal form uses 'surname' key)
        'mother' => [
            'label'    => 'Mother\'s Maiden Surname',
            'required_key' => 'surname',
        ],
    ];

    /**
     * Return array of label names for fields that are still empty.
     */
    public function missingRequiredFields(): array
    {
        $missing = [];

        // Check scalar fields
        foreach (self::$requiredFields as $field => $label) {
            if (empty($this->$field)) {
                $missing[] = $label;
            }
        }

        // Check Government IDs — at least one must be present
        $govtIds = ['gsis_id_no', 'pagibig_id_no', 'philhealth_no', 'sss_no', 'tin_no'];
        $hasAnyId = false;
        foreach ($govtIds as $id) {
            if (!empty($this->$id)) {
                $hasAnyId = true;
                break;
            }
        }
        if (!$hasAnyId) {
            $missing[] = 'At least one Government ID (GSIS / Pag-IBIG / PhilHealth / SSS / TIN)';
        }

        // Check array/JSON fields
        foreach (self::$requiredArrayFields as $field => $config) {
            $data = $this->$field;
            $filled = false;
            if (is_array($data) && count($data) > 0) {
                $key = $config['required_key'];
                // For education (indexed array of rows), check at least one has the key filled
                if (isset($data[0]) && is_array($data[0])) {
                    foreach ($data as $row) {
                        if (!empty($row[$key])) {
                            $filled = true;
                            break;
                        }
                    }
                } elseif (!empty($data[$key])) {
                    // For flat arrays like father/mother
                    $filled = true;
                }
            }
            if (!$filled) {
                $missing[] = $config['label'];
            }
        }

        // Check work experience — portal form uses key 'position'; legacy data may use 'position_title'
        $workExp = $this->work_experience;
        $hasWork = false;
        if (is_array($workExp)) {
            foreach ($workExp as $row) {
                if (!empty($row['position']) || !empty($row['position_title'])) {
                    $hasWork = true;
                    break;
                }
            }
        }
        if (!$hasWork) {
            $missing[] = 'Work Experience (at least one entry with position title, or N/A if fresh graduate)';
        }

        // Check references — at least one reference with surname
        $refs = $this->references;
        $hasRef = false;
        if (is_array($refs)) {
            foreach ($refs as $ref) {
                if (!empty($ref['surname'])) {
                    $hasRef = true;
                    break;
                }
            }
        }
        if (!$hasRef) {
            $missing[] = 'References (at least one character reference)';
        }

        return $missing;
    }

    /**
     * True when all required PDS fields are filled.
     */
    public function isComplete(): bool
    {
        return empty($this->missingRequiredFields());
    }

    // --------------------------
    // RELATIONSHIPS
    // --------------------------

    public function applicantAccount()
    {
        return $this->belongsTo(ApplicantAccount::class, 'applicant_account_id');
    }
}
