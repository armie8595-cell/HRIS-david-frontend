<?php

// File: database/migrations/2026_03_05_300003_add_description_requirements_to_positions.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('positions', function (Blueprint $table) {
            $table->text('description')->nullable()->after('level');
            $table->text('requirements')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('positions', function (Blueprint $table) {
            $table->dropColumn(['description', 'requirements']);
        });
    }
};
