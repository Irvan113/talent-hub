<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentProfile extends Model
{
    protected $fillable = [
        'user_id',
        'nim',
        'department',
        'bio',
        'avatar',
        'points',
        'accumulated_points'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'student_skills')
                    ->withPivot('status')
                    ->withTimestamps();
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function rewardClaims(): HasMany
    {
        return $this->hasMany(RewardClaim::class);
    }

    /**
     * Get the start date of the current academic year (Assuming August 1st).
     */
    public function getAcademicYearStartAttribute()
    {
        $now = now();
        // If current month is before August, the academic year started last year.
        if ($now->month < 8) {
            return $now->copy()->subYear()->month(8)->day(1)->startOfDay();
        }
        return $now->copy()->month(8)->day(1)->startOfDay();
    }

    /**
     * Get points accumulated in the current academic year (Active Points)
     */
    public function getActivePointsAttribute(): int
    {
        return $this->submissions()
            ->where('status', 'approved')
            ->where('updated_at', '>=', $this->academic_year_start)
            ->sum('points_awarded');
    }

    /**
     * Get the student's dynamic rank badge details.
     */
    public function getRankAttribute(): array
    {
        $activePoints = $this->active_points;
        $academicStart = $this->academic_year_start;
        $academicEnd = $academicStart->copy()->addYear()->subDay();
        
        $daysElapsed = (int) $academicStart->diffInDays(now());
        $totalDays = (int) $academicStart->diffInDays($academicEnd) + 1;

        $tiers = [
            [
                'name' => 'Diamond Champion',
                'emoji' => '💎',
                'class' => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/30',
                'min' => 50,
                'max' => null,
                'next' => null
            ],
            [
                'name' => 'Gold Innovator',
                'emoji' => '🥇',
                'class' => 'bg-amber-500/10 text-amber-400 border-amber-500/30',
                'min' => 25,
                'max' => 50,
                'next' => 'Diamond Champion'
            ],
            [
                'name' => 'Silver Pioneer',
                'emoji' => '🥈',
                'class' => 'bg-slate-300/15 text-slate-350 border-slate-350/20',
                'min' => 10,
                'max' => 25,
                'next' => 'Gold Innovator'
            ],
            [
                'name' => 'Bronze Talent',
                'emoji' => '🥉',
                'class' => 'bg-orange-500/10 text-orange-400 border-orange-500/30',
                'min' => 0,
                'max' => 10,
                'next' => 'Silver Pioneer'
            ]
        ];

        foreach ($tiers as $tier) {
            if ($activePoints >= $tier['min']) {
                $targetPoints = $tier['max'] ?: $activePoints;
                $pointsNeeded = $tier['max'] ? $tier['max'] - $activePoints : 0;
                $progressPercent = $tier['max'] ? min(100, max(0, ($activePoints / $tier['max']) * 100)) : 100;
                
                return [
                    'name' => $tier['name'],
                    'emoji' => $tier['emoji'],
                    'class' => $tier['class'],
                    'active_points' => $activePoints,
                    'target_points' => $targetPoints,
                    'next_rank' => $tier['next'],
                    'points_needed' => $pointsNeeded,
                    'progress_percent' => $progressPercent,
                    'days_elapsed' => $daysElapsed,
                    'total_days' => $totalDays,
                    'reset_date' => $academicEnd->format('d M Y')
                ];
            }
        }
    }

    public function opportunityApplications()
    {
        return $this->hasMany(OpportunityApplication::class);
    }

    public function badges()
    {
        return $this->belongsToMany(Badge::class, 'student_badges');
    }
}
