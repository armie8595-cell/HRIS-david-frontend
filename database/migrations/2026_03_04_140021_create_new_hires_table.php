<?php

// File: database/migrations/2026_03_04_140021_create_new_hires_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('new_hires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->nullable()->constrained('applicants')->nullOnDelete();
            $table->foreignId('employee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('position_id')->nullable()->constrained('positions')->nullOnDelete();
            $table->date('start_date')->nullable();
            $table->date('end_of_probation')->nullable();
            $table->foreignId('direct_supervisor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('onboarding_checklist_id')->nullable()->constrained('onboarding_checklists')->nullOnDelete();
            $table->json('checklist_progress')->nullable();
            $table->enum('status', ['pre-boarding', 'onboarding', 'probationary', 'regularized'])->default('pre-boarding');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('new_hires');
    }
};
