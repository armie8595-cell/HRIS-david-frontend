<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('disciplinary_cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_number')->unique();
            $table->foreignId('employee_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('filed_by')->constrained('users');
            $table->date('incident_date');
            $table->string('offense_category');  // attendance, conduct, performance, policy_violation
            $table->text('offense_description');
            $table->string('severity')->default('minor'); // minor, major, serious
            $table->string('status')->default('open');    // open, under_investigation, for_hearing, resolved, closed
            $table->text('resolution')->nullable();
            $table->date('resolved_date')->nullable();
            $table->timestamps();
        });

        Schema::create('disciplinary_notices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('disciplinary_case_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained('users')->onDelete('cascade');
            $table->string('notice_type');              // NTE, NOD, suspension_notice, termination_notice
            $table->date('date_issued');
            $table->date('response_deadline')->nullable();
            $table->text('content');
            $table->text('employee_response')->nullable();
            $table->date('response_date')->nullable();
            $table->string('status')->default('pending'); // pending, responded, no_response
            $table->string('attachment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disciplinary_notices');
        Schema::dropIfExists('disciplinary_cases');
    }
};
