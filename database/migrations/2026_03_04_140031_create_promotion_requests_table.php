<?php

// File: database/migrations/2026_03_04_140031_create_promotion_requests_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotion_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('current_position_id')->nullable()->constrained('positions')->nullOnDelete();
            $table->foreignId('proposed_position_id')->nullable()->constrained('positions')->nullOnDelete();
            $table->decimal('current_salary', 12, 2)->nullable();
            $table->decimal('proposed_salary', 12, 2)->nullable();
            $table->text('justification')->nullable();
            $table->foreignId('performance_review_id')->nullable()->constrained('performance_reviews')->nullOnDelete();
            $table->string('supporting_documents_path')->nullable();
            $table->enum('status', ['draft', 'for_review', 'approved', 'disapproved', 'implemented'])->default('draft');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('review_date')->nullable();
            $table->text('review_remarks')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('approval_date')->nullable();
            $table->date('effective_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotion_requests');
    }
};
