<?php

// Find badge table migration
$files = glob('database/migrations/*_create_badges_table.php');
if (!empty($files)) {
    $file = $files[0];
    $content = file_get_contents($file);
    $upMethod = <<<UP
    public function up(): void
    {
        Schema::create('badges', function (Blueprint \$table) {
            \$table->id();
            \$table->string('name');
            \$table->string('icon'); // emoji or icon class
            \$table->string('description');
            \$table->string('trigger_type')->nullable(); // e.g., 'points', 'skills', 'submissions'
            \$table->integer('trigger_value')->nullable(); // e.g., 500 points, 3 skills
            \$table->timestamps();
        });
    }
UP;
    $content = preg_replace('/public function up\(\): void\s*\{.*?\}/s', $upMethod, $content, 1);
    file_put_contents($file, $content);
}

// Find student_badges table migration
$files = glob('database/migrations/*_create_student_badges_table.php');
if (!empty($files)) {
    $file = $files[0];
    $content = file_get_contents($file);
    $upMethod = <<<UP
    public function up(): void
    {
        Schema::create('student_badges', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('student_profile_id')->constrained()->onDelete('cascade');
            \$table->foreignId('badge_id')->constrained()->onDelete('cascade');
            \$table->timestamps();
            
            \$table->unique(['student_profile_id', 'badge_id'], 'student_badge_unique');
        });
    }
UP;
    $content = preg_replace('/public function up\(\): void\s*\{.*?\}/s', $upMethod, $content, 1);
    file_put_contents($file, $content);
}

echo "Badge migrations updated";
