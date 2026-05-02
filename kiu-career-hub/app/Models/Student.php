<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Application;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    protected $fillable = [
        'full_name',
        'email',
        'faculty',
        'short_bio',
        'skills',
        'experience',
        'portfolio_link',
        'github_link',
        'linkedin_link',
    ];

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}

