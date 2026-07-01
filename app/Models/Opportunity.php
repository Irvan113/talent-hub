<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opportunity extends Model
{
    protected $fillable = [
        'title',
        'description',
        'requirements_skills'
    ];

    protected function casts(): array
    {
        return [
            'requirements_skills' => 'array',
        ];
    }

    public function applications()
    {
        return $this->hasMany(OpportunityApplication::class);
    }
}
