<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('training_programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->nullable();  // technical, soft-skills, compliance, leadership
            $table->text('description')->nullable();
            $table->string('provider')->nullable();
            $table->integer('duration_hours')->default(0);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('venue')->nullable();
            $table->integer('max_participants')->nullable();
            $table->decimal('cost', 10, 2)->default(0);
            $table->string('status')->default('upcoming'); // upcoming, ongoing, completed, cancelled
            $table->timestamps();
        });

        Schema::create('training_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_program_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('enrolled'); // enrolled, attended, passed, failed, absent
            $table->decimal('score', 5, 2)->nullable();
            $table->boolean('certificate_issued')->default(false);
            $table->date('certificate_date')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->unique(['training_program_id', 'user_id']);
        });

        Schema::create('employee_certifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('certification_name');
            $table->string('issuing_body')->nullable();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('certificate_number')->nullable();
            $table->string('file_path')->nullable();
            $table->string('status')->default('valid'); // valid, expired, revoked
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_certifications');
        Schema::dropIfExists('training_participants');
        Schema::dropIfExists('training_programs');
    }
};
