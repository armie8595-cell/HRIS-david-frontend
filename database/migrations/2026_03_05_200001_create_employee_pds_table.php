<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employee_pds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');

            // I. Personal Information
            $table->string('surname')->nullable();
            $table->string('first_name_pds')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('name_extension')->nullable();   // Jr., Sr., III
            $table->date('date_of_birth')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->string('sex')->nullable();              // Male / Female
            $table->string('civil_status')->nullable();     // Single / Married / Widowed / Separated / Others
            $table->string('civil_status_other')->nullable();
            $table->string('height')->nullable();           // in meters
            $table->string('weight')->nullable();           // in kg
            $table->string('blood_type')->nullable();
            $table->string('gsis_id_no')->nullable();
            $table->string('pagibig_id_no')->nullable();
            $table->string('philhealth_no')->nullable();
            $table->string('sss_no')->nullable();
            $table->string('tin_no')->nullable();
            $table->string('agency_employee_no')->nullable();
            $table->string('citizenship')->nullable();      // Filipino / Dual Citizenship
            $table->string('dual_citizenship_type')->nullable(); // by birth / by naturalization
            $table->string('dual_citizenship_country')->nullable();

            // Residential Address
            $table->string('res_house_no')->nullable();
            $table->string('res_street')->nullable();
            $table->string('res_subdivision')->nullable();
            $table->string('res_barangay')->nullable();
            $table->string('res_city')->nullable();
            $table->string('res_province')->nullable();
            $table->string('res_zip')->nullable();

            // Permanent Address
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

            // II. Family Background — spouse, parents, children (JSON)
            $table->json('spouse')->nullable();        // {surname,first_name,middle_name,name_ext,occupation,employer,business_address,telephone}
            $table->json('father')->nullable();        // {surname,first_name,middle_name,name_ext}
            $table->json('mother')->nullable();        // {maiden_surname,first_name,middle_name}
            $table->json('children')->nullable();      // [{name,date_of_birth}]

            // III. Educational Background (JSON array)
            $table->json('education')->nullable();     // [{level,school,degree,period_from,period_to,highest_grade,year_graduated,scholarship}]

            // IV. Civil Service Eligibility (JSON array)
            $table->json('eligibility')->nullable();   // [{name,rating,date_exam,place_exam,license_no,date_validity}]

            // V. Work Experience (JSON array)
            $table->json('work_experience')->nullable(); // [{date_from,date_to,position_title,company,monthly_salary,salary_grade_step,status,govt_service}]

            // VI. Voluntary Work (JSON array)
            $table->json('voluntary_work')->nullable(); // [{org_name,address,date_from,date_to,hours,position_nature}]

            // VII. L&D Interventions (JSON array)
            $table->json('learning_development')->nullable(); // [{title,date_from,date_to,hours,type,conducted_by}]

            // VIII. Other Information
            $table->json('special_skills')->nullable();     // ["skill1","skill2"]
            $table->json('distinctions')->nullable();       // ["dist1","dist2"]
            $table->json('associations')->nullable();       // ["assoc1","assoc2"]

            // Yes/No Answers (Questions 34-40)
            $table->json('yes_no_answers')->nullable();

            // References
            $table->json('references')->nullable();   // [{surname,first_name,middle_name,address,telephone}]

            $table->boolean('is_submitted')->default(false);
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_pds');
    }
};
