<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    protected $fillable = ['name', 'icon', 'description', 'trigger_type', 'trigger_value'];

    public function students()
    {
        return $this->belongsToMany(StudentProfile::class, 'student_badges');
    }
}
