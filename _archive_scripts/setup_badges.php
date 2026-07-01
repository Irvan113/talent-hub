<?php

$file = 'app/Models/Badge.php';
$content = file_get_contents($file);
$modelContent = <<<MODEL
class Badge extends Model
{
    protected \$fillable = ['name', 'icon', 'description', 'trigger_type', 'trigger_value'];

    public function students()
    {
        return \$this->belongsToMany(StudentProfile::class, 'student_badges');
    }
}
MODEL;
$content = preg_replace('/class Badge extends Model\s*\{.*?\}/s', $modelContent, $content, 1);
file_put_contents($file, $content);


$file = 'app/Models/StudentProfile.php';
$content = file_get_contents($file);
if (!str_contains($content, 'public function badges()')) {
    $content = preg_replace('/}\s*$/', "\n    public function badges()\n    {\n        return \$this->belongsToMany(Badge::class, 'student_badges');\n    }\n}\n", $content);
    file_put_contents($file, $content);
}

echo "Badge models updated\n";

