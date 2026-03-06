<?php

// File: database/migrations/2026_03_04_140012_create_interviews_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained('applicants')->cascadeOnDelete();
            $table->foreignId('job_posting_id')->nullable()->constrained('job_postings')->nullOnDelete();
            $table->enum('interview_type', ['initial', 'technical', 'final', 'panel'])->default('initial');
            $table->enum('interview_mode', ['face-to-face', 'online', 'phone'])->default('face-to-face');
            $table->date('scheduled_date');
            $table->time('scheduled_time');
            $table->integer('duration_minutes')->default(60);
            $table->string('location_or_link')->nullable();
            $table->json('interviewer_ids')->nullable();
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'no-show'])->default('scheduled');
            $table->enum('result', ['passed', 'failed', 'pending'])->default('pending');
            $table->text('interviewer_notes')->nullable();
            $table->tinyInteger('rating')->nullable()->comment('1 to 5');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
