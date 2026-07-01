<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
    protected $fillable = [
        'student_profile_id',
        'type',
        'title',
        'description',
        'proof_file_path',
        'status',
        'points_awarded'
    ];

    // Point mapping constants based on competition guidelines
    const POINTS_MAPPING = [
        'sertifikat_lokal' => 1,
        'sertifikat_regional' => 3,
        'sertifikat_nasional' => 5,
        'sertifikat_internasional' => 10,
        'portofolio_personal' => 2,
        'portofolio_freelance' => 5,
        'portofolio_industri' => 8,
        'juara_kompetisi' => 10
    ];

    public static function getPointsForType(string $type): int
    {
        return self::POINTS_MAPPING[$type] ?? 0;
    }

    public static function getReadableType(string $type): string
    {
        $readable = [
            'sertifikat_lokal' => 'Sertifikat Lokal',
            'sertifikat_regional' => 'Sertifikat Regional',
            'sertifikat_nasional' => 'Sertifikat Nasional',
            'sertifikat_internasional' => 'Sertifikat Internasional',
            'portofolio_personal' => 'Portofolio Personal',
            'portofolio_freelance' => 'Portofolio Freelance',
            'portofolio_industri' => 'Portofolio Industri',
            'juara_kompetisi' => 'Juara Kompetisi'
        ];

        return $readable[$type] ?? ucfirst($type);
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }
}
