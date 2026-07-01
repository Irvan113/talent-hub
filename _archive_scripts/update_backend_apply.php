<?php

$file = 'app/Livewire/DashboardManager.php';
$content = file_get_contents($file);

// Ensure OpportunityApplication is imported
if (!str_contains($content, 'use App\Models\OpportunityApplication;')) {
    $content = str_replace('use App\Models\Opportunity;', "use App\Models\Opportunity;\nuse App\Models\OpportunityApplication;", $content);
}

// Add applyOpportunity function
$applyFunc = <<<FUNC
    public function applyOpportunity(\$oppId)
    {
        \$user = Auth::user();
        if (!\$user || !\$user->isStudent()) return;

        \$profile = \$user->profile;
        \$opp = Opportunity::findOrFail(\$oppId);

        // Check if already applied
        if (OpportunityApplication::where('opportunity_id', \$oppId)->where('student_profile_id', \$profile->id)->exists()) {
            \$this->dispatch('swal', ['title' => 'Anda sudah melamar posisi ini!', 'icon' => 'error']);
            return;
        }

        // Calculate match score
        \$myApprovedSkills = \$profile->skills()->wherePivot('status', 'approved')->pluck('name')->toArray();
        \$oppReq = \$opp->requirements_skills ?: [];
        \$matchRate = 100;
        
        if (count(\$oppReq) > 0) {
            \$matched = array_intersect(array_map('strtolower', \$myApprovedSkills), array_map('strtolower', \$oppReq));
            \$matchRate = round((count(\$matched) / count(\$oppReq)) * 100);
        }

        OpportunityApplication::create([
            'opportunity_id' => \$opp->id,
            'student_profile_id' => \$profile->id,
            'match_score' => \$matchRate,
            'status' => 'pending'
        ]);

        \$this->dispatch('swal', ['title' => 'Berhasil melamar peluang!', 'icon' => 'success']);
    }
FUNC;

if (!str_contains($content, 'function applyOpportunity(')) {
    $content = str_replace('public function quickLogin($role)', $applyFunc . "\n\n    public function quickLogin(\$role)", $content);
}

// Add admin accept/reject applicant functions
$adminFuncs = <<<FUNC
    public function acceptApplicant(\$appId)
    {
        if (!Auth::user()->isAdmin()) return;
        \$app = OpportunityApplication::findOrFail(\$appId);
        \$app->update(['status' => 'accepted']);
        \$this->dispatch('swal', ['title' => 'Pelamar diterima!', 'icon' => 'success']);
    }

    public function rejectApplicant(\$appId)
    {
        if (!Auth::user()->isAdmin()) return;
        \$app = OpportunityApplication::findOrFail(\$appId);
        \$app->update(['status' => 'rejected']);
        \$this->dispatch('swal', ['title' => 'Pelamar ditolak.', 'icon' => 'error']);
    }
FUNC;

if (!str_contains($content, 'function acceptApplicant(')) {
    $content = str_replace('public function saveReward()', $adminFuncs . "\n\n    // Reward CRUD (Admin)\n    public function saveReward()", $content);
}

// Update the opportunities query to include applications for Admin and Student
$content = str_replace("Opportunity::orderBy('created_at', 'desc')->paginate(10, ['*'], 'opportunitiesPage');", "Opportunity::with(['applications.studentProfile.user'])->orderBy('created_at', 'desc')->paginate(10, ['*'], 'opportunitiesPage');", $content);

file_put_contents($file, $content);
echo "Backend updated";
