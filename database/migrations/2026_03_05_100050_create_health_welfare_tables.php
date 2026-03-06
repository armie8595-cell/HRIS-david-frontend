<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('record_date');
            $table->string('type');           // annual_pe, pre_employment, consultation, dental, etc.
            $table->string('provider')->nullable();
            $table->text('findings')->nullable();
            $table->text('recommendations')->nullable();
            $table->string('fit_to_work')->default('fit'); // fit, fit_with_restriction, unfit
            $table->string('attachment')->nullable();
            $table->timestamps();
        });

        Schema::create('hmo_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('hmo_provider');
            $table->string('membership_number')->nullable();
            $table->date('effectivity_date');
            $table->date('expiry_date')->nullable();
            $table->string('plan_type')->nullable();        // basic, enhanced, premium
            $table->decimal('mbl', 12, 2)->nullable();     // maximum benefit limit
            $table->string('status')->default('active');   // active, expired, cancelled
            $table->timestamps();
        });

        Schema::create('health_incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('incident_date');
            $table->string('incident_type');              // accident, illness, near_miss
            $table->string('location')->nullable();
            $table->text('description');
            $table->text('immediate_action')->nullable();
            $table->string('severity')->default('minor'); // minor, moderate, serious, fatal
            $table->boolean('reported_to_dole')->default(false);
            $table->string('status')->default('open');    // open, under_investigation, closed
            $table->timestamps();
        });

        Schema::create('wellness_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('program_name');
            $table->date('activity_date');
            $table->string('activity_type')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wellness_records');
        Schema::dropIfExists('health_incidents');
        Schema::dropIfExists('hmo_enrollments');
        Schema::dropIfExists('medical_records');
    }
};
