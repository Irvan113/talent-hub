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
        // 1. Student Profiles
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nim')->nullable();
            $table->string('department')->nullable();
            $table->text('bio')->nullable();
            $table->string('avatar')->nullable();
            $table->integer('points')->default(0);
            $table->timestamps();
        });

        // 2. Skills (Master Data)
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        // 3. Student Skills (Pivot / Claimed Skills)
        Schema::create('student_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained()->onDelete('cascade');
            $table->foreignId('skill_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->timestamps();
        });

        // 4. Submissions (Certificates / Portfolios for Points)
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained()->onDelete('cascade');
            $table->string('type'); // sertifikat_lokal, sertifikat_regional, sertifikat_nasional, sertifikat_internasional, portofolio_personal, portofolio_freelance, portofolio_industri, juara_kompetisi
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('proof_file_path')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->integer('points_awarded')->default(0);
            $table->timestamps();
        });

        // 5. Rewards (Catalog)
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('points_required');
            $table->integer('stock')->default(0);
            $table->string('image_path')->nullable();
            $table->timestamps();
        });

        // 6. Reward Claims
        Schema::create('reward_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained()->onDelete('cascade');
            $table->foreignId('reward_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('pending'); // pending, claimed
            $table->timestamps();
        });

        // 7. Opportunities (Jobs/Projects from Admin)
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->text('requirements_skills')->nullable(); // JSON or comma-separated list of skills
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opportunities');
        Schema::dropIfExists('reward_claims');
        Schema::dropIfExists('rewards');
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('student_skills');
        Schema::dropIfExists('skills');
        Schema::dropIfExists('student_profiles');
    }
};
