<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->index('accumulated_points');
        });

        Schema::table('submissions', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('student_skills', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('reward_claims', function (Blueprint $table) {
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reward_claims', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('student_skills', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('submissions', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropIndex(['accumulated_points']);
        });
    }
};
