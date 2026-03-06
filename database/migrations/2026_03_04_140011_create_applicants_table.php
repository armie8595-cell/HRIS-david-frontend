<?php

// File: database/migrations/2026_03_04_140011_create_applicants_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_posting_id')->nullable()->constrained('job_postings')->nullOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->enum('civil_status', ['single', 'married', 'widowed', 'separated'])->nullable();
            $table->string('highest_education')->nullable();
            $table->integer('years_of_experience')->default(0);
            $table->string('resume_path')->nullable();
            $table->string('cover_letter_path')->nullable();
            $table->enum('source', ['walk-in', 'referral', 'job-portal', 'social-media', 'agency'])->default('job-portal');
            $table->string('referred_by')->nullable();
            $table->enum('stage', ['applied', 'screening', 'shortlisted', 'interview', 'assessment', 'offer', 'hired', 'rejected'])->default('applied');
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('applied_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
