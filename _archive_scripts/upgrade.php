<?php

$file = 'app/Livewire/DashboardManager.php';
$content = file_get_contents($file);

// Add WithPagination
if (!str_contains($content, 'use Livewire\WithPagination;')) {
    $content = str_replace('use Livewire\WithFileUploads;', "use Livewire\WithFileUploads;\nuse Livewire\WithPagination;", $content);
}
if (!str_contains($content, 'use WithPagination;')) {
    $content = str_replace('use WithFileUploads;', "use WithFileUploads;\n    use WithPagination;", $content);
}

// Replace session()->flash('key', 'message');
// with $this->dispatch('swal', ['title' => 'message', 'icon' => 'success/error']);
$content = preg_replace_callback('/session\(\)->flash\(\'([a-zA-Z0-9_]+)\',\s*\'([^\']+)\'\);/', function($m) {
    $key = $m[1];
    $msg = $m[2];
    $icon = str_contains($key, 'error') ? 'error' : 'success';
    return "\$this->dispatch('swal', ['title' => '$msg', 'icon' => '$icon']);";
}, $content);

// Also handle the dynamic ones like: session()->flash('verify_success', 'Pengajuan disetujui. Mahasiswa mendapatkan ' . $points . ' poin.');
$content = preg_replace_callback('/session\(\)->flash\(\'([a-zA-Z0-9_]+)\',\s*(.+?)\);/', function($m) {
    $key = $m[1];
    $msg = $m[2];
    
    // Ignore if it's an array (like level_up)
    if (str_starts_with(trim($msg), '[')) {
        return $m[0];
    }
    
    $icon = str_contains($key, 'error') ? 'error' : 'success';
    return "\$this->dispatch('swal', ['title' => $msg, 'icon' => '$icon']);";
}, $content);

// Now handle the queries
$content = str_replace('->orderBy(\'points\', \'desc\')->get();', "->orderBy('accumulated_points', 'desc')->paginate(10, ['*'], 'studentsPage');", $content);
$content = str_replace("where('status', 'pending')->get();", "where('status', 'pending')->paginate(10, ['*'], 'submissionsPage');", $content);
$content = preg_replace("/StudentSkill::with\(\['studentProfile.user', 'skill'\]\)->where\('status', 'pending'\)->get\(\);/", "StudentSkill::with(['studentProfile.user', 'skill'])->where('status', 'pending')->paginate(10, ['*'], 'skillsPage');", $content);
$content = str_replace("orderBy('created_at', 'desc')->get();", "orderBy('created_at', 'desc')->paginate(10, ['*'], 'claimsPage');", $content);
$content = str_replace("orderBy('accumulated_points', 'desc')->take(10)->get();", "orderBy('accumulated_points', 'desc')->paginate(10, ['*'], 'leaderboardPage');", $content);
// Fix mySubmissions
$content = str_replace("->orderBy('created_at', 'desc')->get() : collect();", "->orderBy('created_at', 'desc')->paginate(10, ['*'], 'mySubmissionsPage') : collect();", $content);
$content = str_replace("Reward::orderBy('points_required', 'asc')->get();", "Reward::orderBy('points_required', 'asc')->paginate(10, ['*'], 'rewardsPage');", $content);
$content = preg_replace("/Opportunity::orderBy\('created_at', 'desc'\)->get\(\);/", "Opportunity::orderBy('created_at', 'desc')->paginate(10, ['*'], 'opportunitiesPage');", $content);


file_put_contents($file, $content);
echo "Upgrade applied to DashboardManager.php";
