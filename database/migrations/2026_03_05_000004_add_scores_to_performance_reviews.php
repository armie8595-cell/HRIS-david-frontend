<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_reviews', function (Blueprint $table) {
            $table->date('review_date')->nullable()->after('review_year');
            $table->decimal('kpi_score', 4, 2)->nullable()->after('criteria');
            $table->decimal('attitude_score', 4, 2)->nullable()->after('kpi_score');
            $table->decimal('skills_score', 4, 2)->nullable()->after('attitude_score');
            $table->decimal('attendance_score', 4, 2)->nullable()->after('skills_score');
            $table->decimal('overall_rating', 4, 2)->nullable()->after('attendance_score');
            $table->text('goals')->nullable()->after('comments');
        });
    }

    public function down(): void
    {
        Schema::table('performance_reviews', function (Blueprint $table) {
            $table->dropColumn([
                'review_date', 'kpi_score', 'attitude_score',
                'skills_score', 'attendance_score', 'overall_rating', 'goals',
            ]);
        });
    }
};
