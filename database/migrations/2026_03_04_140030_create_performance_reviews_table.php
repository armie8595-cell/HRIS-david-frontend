<?php

// File: database/migrations/2026_03_04_140030_create_performance_reviews_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('review_period', ['Q1', 'Q2', 'Q3', 'Q4', 'Annual'])->default('Annual');
            $table->integer('review_year');
            $table->json('criteria')->nullable(); // scores: quality_of_work, teamwork, communication, initiative, attendance
            $table->decimal('total_score', 5, 2)->nullable();
            $table->string('rating_label')->nullable(); // Outstanding, Very Satisfactory, Satisfactory, Unsatisfactory
            $table->text('comments')->nullable();
            $table->enum('status', ['draft', 'submitted', 'acknowledged'])->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_reviews');
    }
};
