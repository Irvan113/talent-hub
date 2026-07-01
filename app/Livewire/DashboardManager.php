<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Skill;
use App\Models\Reward;
use App\Models\Submission;
use App\Models\Opportunity;
use App\Models\OpportunityApplication;
use App\Models\Badge;
use App\Models\RewardClaim;
use App\Models\StudentSkill;
use App\Models\StudentProfile;
use App\Services\AiRecommendationService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DashboardManager extends Component
{
    use WithFileUploads;
    use WithPagination;

    #[Url(keep: true)]
    public $page = 'home';

        // Public Profile Modal State
    public $showPublicProfileModal = false;
    public $publicProfileData = null;

    // Level Up Modal State
    public $showLevelUpModal = false;
    public $levelUpData = [];

    // Search and filters
    public $searchStudent = '';
    public $filterSkill = '';

    // Forms state
    // Profile Edit
    public $name, $nim, $department, $bio;
    
    // Skill Management
    public $selectedSkills = []; // For student adding skills
    public $newSkillName = ''; // For admin creating skill

    // Submission Management
    public $subType = 'sertifikat_lokal';
    public $subTitle = '';
    public $subDescription = '';
    public $subProofFile;
    public $subSkillId = '';

    // Reward CRUD (Admin)
    public $rewardId, $rewardTitle, $rewardDescription, $rewardPointsRequired, $rewardStock;
    public $editingReward = false;

    // Opportunity CRUD (Admin)
    public $oppId, $oppTitle, $oppDescription, $oppSkills = [];
    public $editingOpp = false;

    // AI recommendation cache
    public $aiRecommendationText = '';
    public $loadingAi = false;

    protected $listeners = ['refreshComponent' => '$refresh'];

    public function mount()
    {
        $user = Auth::user();
        if ($user && $user->isStudent()) {
            $profile = $user->profile ?: StudentProfile::create(['user_id' => $user->id]);
            $this->name = $user->name;
            $this->nim = $profile->nim;
            $this->department = $profile->department;
            $this->bio = $profile->bio;

            // Check for level up notification from session
            $levelUp = session('student_level_up_' . $profile->id);
            if ($levelUp) {
                $this->levelUpData = $levelUp;
                $this->showLevelUpModal = true;
            }
        }
    }

    public function updatedPage()
    {
        $this->resetValidation();
    }

    // -------------------------------------------------------------
    // STUDENT ACTIONS
    // -------------------------------------------------------------
    
    public function updateProfile()
    {
        $user = Auth::user();
        if (!$user || !$user->isStudent()) return;

        // Update User Name
        if ($this->name) {
            $user->update(['name' => $this->name]);
        }

        $profile = $user->profile;
        $profile->update([
            'nim' => $this->nim,
            'department' => $this->department,
            'bio' => $this->bio,
        ]);

        $this->dispatch('swal', ['title' => 'Profil berhasil diperbarui!', 'icon' => 'success']);
    }

        public function applyOpportunity($oppId)
    {
        $user = Auth::user();
        if (!$user || !$user->isStudent()) return;

        $profile = $user->profile;
        $opp = Opportunity::findOrFail($oppId);

        // Check if already applied
        if (OpportunityApplication::where('opportunity_id', $oppId)->where('student_profile_id', $profile->id)->exists()) {
            $this->dispatch('swal', ['title' => 'Anda sudah melamar posisi ini!', 'icon' => 'error']);
            return;
        }

        // Calculate match score
        $myApprovedSkills = $profile->skills()->wherePivot('status', 'approved')->pluck('name')->toArray();
        $oppReq = $opp->requirements_skills ?: [];
        $matchRate = 100;
        
        if (count($oppReq) > 0) {
            $matched = array_intersect(array_map('strtolower', $myApprovedSkills), array_map('strtolower', $oppReq));
            $matchRate = round((count($matched) / count($oppReq)) * 100);
        }

        OpportunityApplication::create([
            'opportunity_id' => $opp->id,
            'student_profile_id' => $profile->id,
            'match_score' => $matchRate,
            'status' => 'pending'
        ]);

        $this->dispatch('swal', ['title' => 'Berhasil melamar peluang!', 'icon' => 'success']);
    }

    public function quickLogin($role)
    {
        if ($role === 'admin') {
            $user = User::where('role', 'admin')->first();
        } else {
            $user = User::where('email', 'budi@talent.com')->first();
        }

        if ($user) {
            Auth::login($user);
            return redirect()->route('dashboard', ['page' => $this->page]);
        }
    }

    public function quickAddPoints()
    {
        $user = Auth::user();
        if (!$user || !$user->isStudent()) return;

        $profile = $user->profile;
        $oldRankName = $profile->rank['name'];
        $oldRankEmoji = $profile->rank['emoji'];

        // Add 10 points
        $profile->increment('points', 10);
        $profile->increment('accumulated_points', 10);
        $profile->refresh();

        $newRankName = $profile->rank['name'];
        $newRankEmoji = $profile->rank['emoji'];

        // Check if level up occurred
        if ($oldRankName !== $newRankName) {
            $this->levelUpData = [
                'old_name' => $oldRankName,
                'old_emoji' => $oldRankEmoji,
                'new_name' => $newRankName,
                'new_emoji' => $newRankEmoji,
                'points' => $profile->accumulated_points,
            ];
            $this->showLevelUpModal = true;
        }

        $this->dispatch('swal', ['title' => 'Poin berhasil ditambah +10!', 'icon' => 'success']);
    }

    public function submitProof()
    {
        $user = Auth::user();
        if (!$user || !$user->isStudent()) return;

        $this->validate([
            'subTitle' => 'required|string|max:255',
            'subDescription' => 'nullable|string',
            'subProofFile' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // Max 5MB
        ]);

        $filePath = $this->subProofFile->store('proofs', 'public');

        Submission::create([
            'student_profile_id' => $user->profile->id,
            'type' => $this->subType,
            'title' => $this->subTitle,
            'description' => $this->subDescription,
            'proof_file_path' => $filePath,
            'status' => 'pending',
            'points_awarded' => 0
        ]);

        // Attaching the claimed skill
        if ($this->subSkillId) {
            $currentSkills = $user->profile->skills->pluck('id')->toArray();
            if (!in_array($this->subSkillId, $currentSkills)) {
                $user->profile->skills()->attach($this->subSkillId, ['status' => 'pending']);
            }
        }

        // Reset fields
        $this->subTitle = '';
        $this->subDescription = '';
        $this->subProofFile = null;
        $this->subSkillId = '';

        $this->dispatch('swal', ['title' => 'Pengajuan berhasil dikirim untuk verifikasi admin!', 'icon' => 'success']);
    }

    public function claimReward($rewardId)
    {
        $user = Auth::user();
        if (!$user || !$user->isStudent()) return;

        $reward = Reward::findOrFail($rewardId);
        $profile = $user->profile;

        if ($profile->points < $reward->points_required) {
            session()->flash('reward_error_' . $rewardId, 'Poin Anda tidak mencukupi untuk klaim hadiah ini.');
            return;
        }

        if ($reward->stock <= 0) {
            session()->flash('reward_error_' . $rewardId, 'Stok hadiah ini sudah habis.');
            return;
        }

        // Deduct points & stock
        $profile->decrement('points', $reward->points_required);
        $reward->decrement('stock', 1);

        RewardClaim::create([
            'student_profile_id' => $profile->id,
            'reward_id' => $reward->id,
            'status' => 'pending' // Admin will mark as claimed/given
        ]);

        session()->flash('reward_success_' . $rewardId, 'Hadiah berhasil diklaim! Silakan hubungi admin untuk pengambilan.');
    }

    public function generateAiRecommendation()
    {
        $user = Auth::user();
        if (!$user || !$user->isStudent()) return;

        $this->loadingAi = true;
        
        $profile = $user->profile;
        $skills = $profile->skills()->wherePivot('status', 'approved')->pluck('name')->toArray();
        $submissions = $profile->submissions()->where('status', 'approved')->get()->map(function($sub) {
            return $sub->title . " (" . Submission::getReadableType($sub->type) . ")";
        })->toArray();

        $opportunities = Opportunity::all()->map(function($opp) {
            return [
                'title' => $opp->title,
                'description' => $opp->description,
                'skills' => $opp->requirements_skills
            ];
        })->toArray();

        $service = new AiRecommendationService();
        $this->aiRecommendationText = $service->getRecommendations($skills, $submissions, $opportunities);
        $this->loadingAi = false;
    }

    // -------------------------------------------------------------
    // ADMINISTRATOR ACTIONS
    // -------------------------------------------------------------
    
    public function approveSubmission($submissionId)
    {
        if (!Auth::user()->isAdmin()) return;

        $submission = Submission::findOrFail($submissionId);
        if ($submission->status !== 'pending') return;

        $points = Submission::getPointsForType($submission->type);
        $profile = $submission->studentProfile;
        $oldRankName = $profile->rank['name'];
        $oldRankEmoji = $profile->rank['emoji'];

        $submission->update([
            'status' => 'approved',
            'points_awarded' => $points
        ]);

        // Award points to student profile
        $profile->increment('points', $points);
        $profile->increment('accumulated_points', $points);
        $profile->refresh();

        $newRankName = $profile->rank['name'];
        $newRankEmoji = $profile->rank['emoji'];

        // Flash level up if it changed
        if ($oldRankName !== $newRankName) {
            session()->flash('student_level_up_' . $profile->id, [
                'old_name' => $oldRankName,
                'old_emoji' => $oldRankEmoji,
                'new_name' => $newRankName,
                'new_emoji' => $newRankEmoji,
                'points' => $profile->accumulated_points,
            ]);
        }

        $this->dispatch('swal', ['title' => 'Pengajuan disetujui. Mahasiswa mendapatkan ' . $points . ' poin.', 'icon' => 'success']);
    }

    public function rejectSubmission($submissionId)
    {
        if (!Auth::user()->isAdmin()) return;

        $submission = Submission::findOrFail($submissionId);
        if ($submission->status !== 'pending') return;

        $submission->update([
            'status' => 'rejected',
            'points_awarded' => 0
        ]);

        $this->dispatch('swal', ['title' => 'Pengajuan telah ditolak.', 'icon' => 'error']);
    }

    public function approveSkill($studentProfileId, $skillId)
    {
        if (!Auth::user()->isAdmin()) return;

        StudentSkill::where('student_profile_id', $studentProfileId)
            ->where('skill_id', $skillId)
            ->update(['status' => 'approved']);

        $profile = \App\Models\StudentProfile::find($studentProfileId);
        if ($profile) {
            $this->checkAndAwardBadges($profile);
        }
        $this->dispatch('swal', ['title' => 'Skill disetujui!', 'icon' => 'success']);
    }

    public function rejectSkill($studentProfileId, $skillId)
    {
        if (!Auth::user()->isAdmin()) return;

        StudentSkill::where('student_profile_id', $studentProfileId)
            ->where('skill_id', $skillId)
            ->update(['status' => 'rejected']);

        $this->dispatch('swal', ['title' => 'Skill ditolak!', 'icon' => 'error']);
    }

    // Reward CRUD (Admin)
        public function acceptApplicant($appId)
    {
        if (!Auth::user()->isAdmin()) return;
        $app = OpportunityApplication::findOrFail($appId);
        $app->update(['status' => 'accepted']);
        $this->dispatch('swal', ['title' => 'Pelamar diterima!', 'icon' => 'success']);
    }

    public function rejectApplicant($appId)
    {
        if (!Auth::user()->isAdmin()) return;
        $app = OpportunityApplication::findOrFail($appId);
        $app->update(['status' => 'rejected']);
        $this->dispatch('swal', ['title' => 'Pelamar ditolak.', 'icon' => 'error']);
    }

    // Reward CRUD (Admin)
    public function saveReward()
    {
        if (!Auth::user()->isAdmin()) return;

        $this->validate([
            'rewardTitle' => 'required|string|max:255',
            'rewardDescription' => 'nullable|string',
            'rewardPointsRequired' => 'required|integer|min:0',
            'rewardStock' => 'required|integer|min:0',
        ]);

        if ($this->editingReward) {
            $reward = Reward::findOrFail($this->rewardId);
            $reward->update([
                'title' => $this->rewardTitle,
                'description' => $this->rewardDescription,
                'points_required' => $this->rewardPointsRequired,
                'stock' => $this->rewardStock,
            ]);
            $this->dispatch('swal', ['title' => 'Hadiah berhasil diperbarui!', 'icon' => 'success']);
        } else {
            Reward::create([
                'title' => $this->rewardTitle,
                'description' => $this->rewardDescription,
                'points_required' => $this->rewardPointsRequired,
                'stock' => $this->rewardStock,
            ]);
            $this->dispatch('swal', ['title' => 'Hadiah baru berhasil ditambahkan!', 'icon' => 'success']);
        }

        $this->resetRewardForm();
    }

    public function editReward($id)
    {
        $reward = Reward::findOrFail($id);
        $this->rewardId = $reward->id;
        $this->rewardTitle = $reward->title;
        $this->rewardDescription = $reward->description;
        $this->rewardPointsRequired = $reward->points_required;
        $this->rewardStock = $reward->stock;
        $this->editingReward = true;
    }

    public function deleteReward($id)
    {
        if (!Auth::user()->isAdmin()) return;
        Reward::findOrFail($id)->delete();
        $this->dispatch('swal', ['title' => 'Hadiah berhasil dihapus!', 'icon' => 'success']);
    }

    public function resetRewardForm()
    {
        $this->rewardId = null;
        $this->rewardTitle = '';
        $this->rewardDescription = '';
        $this->rewardPointsRequired = '';
        $this->rewardStock = '';
        $this->editingReward = false;
    }

    // Opportunity CRUD (Admin)
    public function saveOpp()
    {
        if (!Auth::user()->isAdmin()) return;

        $this->validate([
            'oppTitle' => 'required|string|max:255',
            'oppDescription' => 'required|string',
        ]);

        if ($this->editingOpp) {
            $opp = Opportunity::findOrFail($this->oppId);
            $opp->update([
                'title' => $this->oppTitle,
                'description' => $this->oppDescription,
                'requirements_skills' => $this->oppSkills,
            ]);
            $this->dispatch('swal', ['title' => 'Peluang berhasil diperbarui!', 'icon' => 'success']);
        } else {
            Opportunity::create([
                'title' => $this->oppTitle,
                'description' => $this->oppDescription,
                'requirements_skills' => $this->oppSkills,
            ]);
            $this->dispatch('swal', ['title' => 'Peluang baru berhasil ditambahkan!', 'icon' => 'success']);
        }

        $this->resetOppForm();
    }

    public function editOpp($id)
    {
        $opp = Opportunity::findOrFail($id);
        $this->oppId = $opp->id;
        $this->oppTitle = $opp->title;
        $this->oppDescription = $opp->description;
        $this->oppSkills = $opp->requirements_skills ?: [];
        $this->editingOpp = true;
    }

    public function deleteOpp($id)
    {
        if (!Auth::user()->isAdmin()) return;
        Opportunity::findOrFail($id)->delete();
        $this->dispatch('swal', ['title' => 'Peluang berhasil dihapus!', 'icon' => 'success']);
    }

    public function resetOppForm()
    {
        $this->oppId = null;
        $this->oppTitle = '';
        $this->oppDescription = '';
        $this->oppSkills = [];
        $this->editingOpp = false;
    }

    public function markClaimGiven($claimId)
    {
        if (!Auth::user()->isAdmin()) return;

        $claim = RewardClaim::findOrFail($claimId);
        $claim->update(['status' => 'claimed']);

        $this->dispatch('swal', ['title' => 'Klaim hadiah berhasil ditandai selesai/diberikan!', 'icon' => 'success']);
    }

        public function viewPublicProfile($profileId)
    {
        $profile = StudentProfile::with(['user', 'skills' => function($q) {
            $q->where('student_skills.status', 'approved');
        }])->findOrFail($profileId);

        $this->publicProfileData = $profile;
        $this->showPublicProfileModal = true;
    }

    public function closePublicProfile()
    {
        $this->showPublicProfileModal = false;
        $this->publicProfileData = null;
    }

    public function render()
    {
        $user = Auth::user();
        $skillsList = Skill::all();

        // 1. Data Admin
        $studentsQuery = StudentProfile::with(['user', 'skills']);
        
        if ($this->searchStudent) {
            $studentsQuery->whereHas('user', function($q) {
                $q->where('name', 'like', '%' . $this->searchStudent . '%');
            })->orWhere('nim', 'like', '%' . $this->searchStudent . '%');
        }

        if ($this->filterSkill) {
            $studentsQuery->whereHas('skills', function($q) {
                $q->where('skills.id', $this->filterSkill);
            });
        }

        $students = $studentsQuery->orderBy('accumulated_points', 'desc')->paginate(10, ['*'], 'studentsPage');
        $pendingSubmissions = Submission::with('studentProfile.user')->where('status', 'pending')->paginate(10, ['*'], 'submissionsPage');
        $pendingSkills = StudentSkill::with(['studentProfile.user', 'skill'])->where('status', 'pending')->paginate(10, ['*'], 'skillsPage');
        $allClaims = RewardClaim::with(['studentProfile.user', 'reward'])->orderBy('created_at', 'desc')->paginate(10, ['*'], 'claimsPage');

        // Stats Dashboard Admin
        $totalStudents = StudentProfile::count();
        $totalSkills = Skill::count();
        $totalApprovedSubmissions = Submission::where('status', 'approved')->count();
        $totalOpportunities = Opportunity::count();

        // 2. Data Mahasiswa
        $leaderboard = StudentProfile::with('user')->orderBy('accumulated_points', 'desc')->paginate(10, ['*'], 'leaderboardPage');
        $mySubmissions = $user && $user->isStudent() ? Submission::where('student_profile_id', $user->profile->id)->orderBy('created_at', 'desc')->paginate(10, ['*'], 'mySubmissionsPage') : collect();
        $rewards = Reward::orderBy('points_required', 'asc')->paginate(10, ['*'], 'rewardsPage');
        $opportunities = Opportunity::with(['applications.studentProfile.user'])->orderBy('created_at', 'desc')->paginate(10, ['*'], 'opportunitiesPage');

        // Skill Distribution for Admin Dashboard Chart
        $skillDistribution = Skill::withCount(['studentProfiles' => function($q) {
            $q->where('student_skills.status', 'approved');
        }])->get()->map(function($sk) {
            return [
                'name' => $sk->name,
                'count' => $sk->student_profiles_count
            ];
        })->sortByDesc('count')->values()->toArray();

        $maxSkillCount = max(array_column($skillDistribution, 'count') ?: [1]) ?: 1;

        // Trend Portofolio Bulanan
        $monthlySubmissions = \App\Models\Submission::selectRaw('DATE_FORMAT(created_at, "%b %Y") as month_name, COUNT(*) as total')
            ->where('status', 'approved')
            ->groupBy('month_name')
            ->orderByRaw('MIN(created_at)')
            ->take(6)
            ->get()
            ->toArray();

        return view('livewire.dashboard-manager', [
            'skillsList' => $skillsList,
            'students' => $students,
            'pendingSubmissions' => $pendingSubmissions,
            'pendingSkills' => $pendingSkills,
            'allClaims' => $allClaims,
            'monthlySubmissions' => $monthlySubmissions,
            'totalStudents' => $totalStudents,
            'totalSkills' => $totalSkills,
            'totalApprovedSubmissions' => $totalApprovedSubmissions,
            'totalOpportunities' => $totalOpportunities,
            'leaderboard' => $leaderboard,
            'mySubmissions' => $mySubmissions,
            'rewards' => $rewards,
            'opportunities' => $opportunities,
            'skillDistribution' => $skillDistribution,
            'maxSkillCount' => $maxSkillCount,
        ])->layout('layouts.app');
    }

    private function checkAndAwardBadges($profile)
    {
        $badges = Badge::all();
        
        foreach ($badges as $badge) {
            if ($profile->badges->contains($badge->id)) continue;
            
            $awarded = false;
            
            if ($badge->trigger_type === 'points' && $profile->points >= $badge->trigger_value) {
                $awarded = true;
            } else if ($badge->trigger_type === 'skills') {
                $approvedSkillsCount = $profile->skills()->wherePivot('status', 'approved')->count();
                if ($approvedSkillsCount >= $badge->trigger_value) {
                    $awarded = true;
                }
            } else if ($badge->trigger_type === 'submissions') {
                $approvedSubmissionsCount = $profile->submissions()->where('status', 'approved')->count();
                if ($approvedSubmissionsCount >= $badge->trigger_value) {
                    $awarded = true;
                }
            }
            
            if ($awarded) {
                $profile->badges()->attach($badge->id);
                // We could dispatch an event here for a toast notification!
            }
        }
    }
}
