<?php

// File: database/migrations/2026_03_05_300002_fix_applicants_stage_enum.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Update any existing rows that use old enum values to the new equivalents
        DB::statement("UPDATE applicants SET stage = 'exam'      WHERE stage = 'assessment'");
        DB::statement("UPDATE applicants SET stage = 'job-offer' WHERE stage = 'offer'");
        DB::statement("UPDATE applicants SET stage = 'screening' WHERE stage = 'shortlisted'");

        // Alter column to the correct set of values used throughout the application
        DB::statement("ALTER TABLE applicants MODIFY stage ENUM(
            'applied',
            'screening',
            'exam',
            'interview',
            'job-offer',
            'hired',
            'rejected'
        ) NOT NULL DEFAULT 'applied'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE applicants MODIFY stage ENUM(
            'applied',
            'screening',
            'shortlisted',
            'interview',
            'assessment',
            'offer',
            'hired',
            'rejected'
        ) NOT NULL DEFAULT 'applied'");
    }
};
