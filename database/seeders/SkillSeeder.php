<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    public function run()
    {
        $skills = [
            ['name' => 'HTML', 'image' => 'skills/1.png'],
            ['name' => 'CSS', 'image' => 'skills/2.png'],
            ['name' => 'JavaScript', 'image' => 'skills/3.png'],
            ['name' => 'React', 'image' => 'skills/4.png'],
            ['name' => 'Vue.js', 'image' => 'skills/5.png'],
            ['name' => 'Laravel', 'image' => 'skills/6.png'],
            ['name' => 'Node.js', 'image' => 'skills/7.png'],
            ['name' => 'PHP', 'image' => 'skills/8.png'],
            ['name' => 'TailwindCSS', 'image' => 'skills/9.png'],
            ['name' => 'MySQL', 'image' => 'skills/10.png'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}
