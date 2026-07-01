<?php

$file = 'app/Models/Opportunity.php';
$content = file_get_contents($file);
if (!str_contains($content, 'public function applications()')) {
    $content = preg_replace('/}\s*$/', "\n    public function applications()\n    {\n        return \$this->hasMany(OpportunityApplication::class);\n    }\n}\n", $content);
    file_put_contents($file, $content);
}

$file = 'app/Models/StudentProfile.php';
$content = file_get_contents($file);
if (!str_contains($content, 'public function opportunityApplications()')) {
    $content = preg_replace('/}\s*$/', "\n    public function opportunityApplications()\n    {\n        return \$this->hasMany(OpportunityApplication::class);\n    }\n}\n", $content);
    file_put_contents($file, $content);
}

echo "Models updated";
