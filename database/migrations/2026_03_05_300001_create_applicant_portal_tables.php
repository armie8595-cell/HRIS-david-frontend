<?php

// File: database/migrations/2026_03_05_300001_create_applicant_portal_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ----------------------------------------------------------
        // 1. Applicant Portal Accounts (separate from HR users)
        // ----------------------------------------------------------
        Schema::create('applicant_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('password');
            $table->string('profile_photo')->nullable();
            $table->boolean('email_verified')->default(false);
            $table->string('email_verification_token')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->rememberToken();
            $table->timestamps();
        });

        // ----------------------------------------------------------
        // 2. Applicant PDS  (mirrors employee_pds but uses applicant_account_id)
        // ----------------------------------------------------------
        Schema::create('applicant_pds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_account_id')
                  ->constrained('applicant_accounts')
                  ->cascadeOnDelete();

            // Personal
            $table->string('surname')->nullable();
            $table->string('first_name_pds')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('name_extension')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->enum('sex', ['male', 'female'])->nullable();
            $table->string('civil_status')->nullable();
            $table->string('civil_status_other')->nullable();
            $table->string('height')->nullable();
            $table->string('weight')->nullable();
            $table->string('blood_type')->nullable();
            $table->string('gsis_id_no')->nullable();
            $table->string('pagibig_id_no')->nullable();
            $table->string('philhealth_no')->nullable();
            $table->string('sss_no')->nullable();
            $table->string('tin_no')->nullable();
            $table->string('agency_employee_no')->nullable();
            $table->string('citizenship')->nullable();
            $table->string('dual_citizenship_type')->nullable();
            $table->string('dual_citizenship_country')->nullable();

            // Residential address
            $table->string('res_house_no')->nullable();
            $table->string('res_street')->nullable();
            $table->string('res_subdivision')->nullable();
            $table->string('res_barangay')->nullable();
            $table->string('res_city')->nullable();
            $table->string('res_province')->nullable();
            $table->string('res_zip')->nullable();

            // Permanent address
            $table->boolean('perm_same_as_residential')->default(false);
            $table->string('perm_house_no')->nullable();
            $table->string('perm_street')->nullable();
            $table->string('perm_subdivision')->nullable();
            $table->string('perm_barangay')->nullable();
            $table->string('perm_city')->nullable();
            $table->string('perm_province')->nullable();
            $table->string('perm_zip')->nullable();

            $table->string('telephone_no')->nullable();
            $table->string('mobile_no')->nullable();
            $table->string('email_pds')->nullable();

            // JSON sections
            $table->json('spouse')->nullable();
            $table->json('father')->nullable();
            $table->json('mother')->nullable();
            $table->json('children')->nullable();
            $table->json('education')->nullable();
            $table->json('eligibility')->nullable();
            $table->json('work_experience')->nullable();
            $table->json('voluntary_work')->nullable();
            $table->json('learning_development')->nullable();
            $table->json('special_skills')->nullable();
            $table->json('distinctions')->nullable();
            $table->json('associations')->nullable();
            $table->json('yes_no_answers')->nullable();
            $table->json('references')->nullable();

            $table->boolean('is_submitted')->default(false);
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });

        // ----------------------------------------------------------
        // 3. Link applicants table back to portal account
        // ----------------------------------------------------------
        Schema::table('applicants', function (Blueprint $table) {
            $table->foreignId('applicant_account_id')
                  ->nullable()
                  ->after('id')
                  ->constrained('applicant_accounts')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('applicants', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\ApplicantAccount::class);
            $table->dropColumn('applicant_account_id');
        });

        Schema::dropIfExists('applicant_pds');
        Schema::dropIfExists('applicant_accounts');
    }
};
