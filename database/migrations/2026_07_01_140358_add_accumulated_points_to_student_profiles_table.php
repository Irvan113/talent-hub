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
            $table->integer('accumulated_points')->default(0)->after('points');
        });

        // Initialize accumulated_points with existing points to prevent 0 on existing data
        \Illuminate\Support\Facades\DB::statement('UPDATE student_profiles SET accumulated_points = points');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropColumn('accumulated_points');
        });
    }
};
