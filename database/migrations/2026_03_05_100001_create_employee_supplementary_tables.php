<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // ── Employee Dependents ───────────────────────────────────────
        Schema::create('employee_dependents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('relationship');          // spouse, child, parent
            $table->date('birthdate')->nullable();
            $table->string('civil_status')->nullable();
            $table->boolean('is_beneficiary')->default(false);
            $table->string('contact_number')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        // ── Emergency Contacts ────────────────────────────────────────
        Schema::create('employee_emergency_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('relationship');
            $table->string('phone');
            $table->string('phone_alt')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        // ── Employee Contracts ────────────────────────────────────────
        Schema::create('employee_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('contract_type');         // regular, probationary, contractual, project
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->text('terms')->nullable();
            $table->string('file_path')->nullable();
            $table->string('status')->default('active'); // active, expired, terminated
            $table->timestamps();
        });

        // ── Employee 201 Documents ────────────────────────────────────
        Schema::create('employee_201_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('document_type');         // sss, pagibig, philhealth, tin, nbi, etc.
            $table->string('document_name');
            $table->string('file_path')->nullable();
            $table->date('date_submitted')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('status')->default('submitted'); // submitted, verified, expired
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_201_documents');
        Schema::dropIfExists('employee_contracts');
        Schema::dropIfExists('employee_emergency_contacts');
        Schema::dropIfExists('employee_dependents');
    }
};
