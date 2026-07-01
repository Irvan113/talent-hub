<?php

$file = 'app/Livewire/DashboardManager.php';
$content = file_get_contents($file);

if (!str_contains($content, 'use App\Models\Badge;')) {
    $content = str_replace('use App\Models\OpportunityApplication;', "use App\Models\OpportunityApplication;\nuse App\Models\Badge;", $content);
}

$badgeLogic = <<<LOGIC
    private function checkAndAwardBadges(\$profile)
    {
        \$badges = Badge::all();
        
        foreach (\$badges as \$badge) {
            if (\$profile->badges->contains(\$badge->id)) continue;
            
            \$awarded = false;
            
            if (\$badge->trigger_type === 'points' && \$profile->points >= \$badge->trigger_value) {
                \$awarded = true;
            } else if (\$badge->trigger_type === 'skills') {
                \$approvedSkillsCount = \$profile->skills()->wherePivot('status', 'approved')->count();
                if (\$approvedSkillsCount >= \$badge->trigger_value) {
                    \$awarded = true;
                }
            } else if (\$badge->trigger_type === 'submissions') {
                \$approvedSubmissionsCount = \$profile->submissions()->where('status', 'approved')->count();
                if (\$approvedSubmissionsCount >= \$badge->trigger_value) {
                    \$awarded = true;
                }
            }
            
            if (\$awarded) {
                \$profile->badges()->attach(\$badge->id);
                // We could dispatch an event here for a toast notification!
            }
        }
    }
LOGIC;

if (!str_contains($content, 'private function checkAndAwardBadges')) {
    $content = preg_replace('/}\s*$/', "\n" . $badgeLogic . "\n}\n", $content);
}

// Inject into approveSkill
$content = str_replace(
    "\$this->dispatch('swal', ['title' => 'Skill disetujui!', 'icon' => 'success']);",
    "\$this->checkAndAwardBadges(\$profile);\n        \$this->dispatch('swal', ['title' => 'Skill disetujui!', 'icon' => 'success']);",
    $content
);

// Inject into approveSubmission
$content = str_replace(
    "\$this->dispatch('swal', ['title' => 'Pengajuan disetujui, poin ditambahkan!', 'icon' => 'success']);",
    "\$this->checkAndAwardBadges(\$profile);\n        \$this->dispatch('swal', ['title' => 'Pengajuan disetujui, poin ditambahkan!', 'icon' => 'success']);",
    $content
);


file_put_contents($file, $content);
echo "Backend badges logic added\n";
