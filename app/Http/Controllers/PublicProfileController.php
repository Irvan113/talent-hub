<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\StudentProfile;

class PublicProfileController extends Controller
{
    public function show($nim)
    {
        $profile = StudentProfile::with(['user', 'skills', 'submissions'])
            ->where('nim', $nim)
            ->firstOrFail();

        // Get approved skills
        $approvedSkills = $profile->skills()->wherePivot('status', 'approved')->get();
        
        // Get approved portfolios
        $approvedSubmissions = $profile->submissions()->where('status', 'approved')->orderBy('created_at', 'desc')->get();

        return view('public-profile', compact('profile', 'approvedSkills', 'approvedSubmissions'));
    }
}
