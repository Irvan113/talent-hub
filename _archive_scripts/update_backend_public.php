<?php

$file = 'app/Livewire/DashboardManager.php';
$content = file_get_contents($file);

$publicVars = <<<VARS
    // Public Profile Modal State
    public \$showPublicProfileModal = false;
    public \$publicProfileData = null;
VARS;

if (!str_contains($content, '$showPublicProfileModal')) {
    $content = str_replace('// Level Up Modal State', $publicVars . "\n\n    // Level Up Modal State", $content);
}

$publicFunc = <<<FUNC
    public function viewPublicProfile(\$profileId)
    {
        \$profile = StudentProfile::with(['user', 'skills' => function(\$q) {
            \$q->where('student_skills.status', 'approved');
        }])->findOrFail(\$profileId);

        \$this->publicProfileData = \$profile;
        \$this->showPublicProfileModal = true;
    }

    public function closePublicProfile()
    {
        \$this->showPublicProfileModal = false;
        \$this->publicProfileData = null;
    }
FUNC;

if (!str_contains($content, 'function viewPublicProfile(')) {
    $content = str_replace('public function render()', $publicFunc . "\n\n    public function render()", $content);
}

file_put_contents($file, $content);
echo "Backend public updated";
