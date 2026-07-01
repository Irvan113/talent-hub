<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpportunityApplication extends Model
{
    protected $fillable = ['opportunity_id', 'student_profile_id', 'match_score', 'status'];

    public function opportunity()
    {
        return $this->belongsTo(Opportunity::class);
    }

    public function studentProfile()
    {
        return $this->belongsTo(StudentProfile::class);
    }
}
