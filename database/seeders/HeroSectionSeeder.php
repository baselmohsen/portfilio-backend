<?php

// database/seeders/HeroSectionSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSection;

class HeroSectionSeeder extends Seeder
{
    public function run(): void
    {
        HeroSection::create([
            'name' => 'Basel Mohsen',
            'job_title' => 'Backend Laravel Developer',
            'facebook' => '#',
            'linkedin' => '#',
            'github' => '#',
            'education_title' => 'Education',
            'education_description' => 'Graduated from Banha University with a strong foundation in Computer Science.',
            'degree' => 'Computer Science & Engineering',
            'about' => 'Experienced backend Laravel developer skilled in building efficient, scalable, and secure web applications. Proficient in PHP, MySQL, and modern web technologies. Passionate about solving complex problems and delivering clean, high-quality code. Committed to continuous learning and staying updated with best practices.',
        ]);
    }
}

