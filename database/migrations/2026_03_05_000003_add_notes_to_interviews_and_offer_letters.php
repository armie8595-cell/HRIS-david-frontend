<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('interviews', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('interviewer_ids');
        });

        Schema::table('offer_letters', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('benefits');
        });
    }

    public function down(): void
    {
        Schema::table('interviews', function (Blueprint $table) {
            $table->dropColumn('notes');
        });
        Schema::table('offer_letters', function (Blueprint $table) {
            $table->dropColumn('notes');
        });
    }
};
