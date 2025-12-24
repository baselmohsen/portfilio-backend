<?php

// app/Models/HeroSection.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'job_title',
        'facebook',
        'linkedin',
        'github',
        'education_title',
        'education_description',
        'degree',
        'about',
    ];
}
