<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\StudentProfile;
use Barryvdh\DomPDF\Facade\Pdf;

class CvExportController extends Controller
{
    public function download($nim)
    {
        $profile = StudentProfile::with(['user', 'skills', 'submissions'])
            ->where('nim', $nim)
            ->firstOrFail();

        // Get approved skills & submissions
        $approvedSkills = $profile->skills()->wherePivot('status', 'approved')->get();
        $approvedSubmissions = $profile->submissions()->where('status', 'approved')->orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView('cv-template', compact('profile', 'approvedSkills', 'approvedSubmissions'));
        
        // Optional: setup paper size (A4, portrait)
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('CV_Terverifikasi_' . $profile->user->name . '.pdf');
    }
}
