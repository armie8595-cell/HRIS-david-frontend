<?php

// File: database/migrations/2026_03_04_140022_create_new_hire_documents_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('new_hire_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('new_hire_id')->constrained('new_hires')->cascadeOnDelete();
            $table->string('document_type'); // NBI Clearance, SSS, PhilHealth, BIR, Contract, etc.
            $table->string('file_path')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->enum('status', ['pending', 'submitted', 'verified', 'rejected'])->default('pending');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('new_hire_documents');
    }
};
