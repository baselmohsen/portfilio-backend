<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        $projects = [
            [
                'name' => 'Portfolio Website',
                'description' => 'A personal portfolio website built with React and Tailwind.',
                'live_demo' => 'https://example.com/portfolio',
                'github_repo' => 'https://github.com/example/portfolio',
                'image' => 'projects/1.png',
            ],
            [
                'name' => 'E-commerce App',
                'description' => 'An online shop built with Laravel and Vue.js.',
                'live_demo' => 'https://example.com/shop',
                'github_repo' => 'https://github.com/example/ecommerce',
                'image' => 'projects/2.png',
            ],
            [
                'name' => 'Blog Platform',
                'description' => 'A blog platform built with Laravel.',
                'live_demo' => 'https://example.com/blog',
                'github_repo' => 'https://github.com/example/blog',
                'image' => 'projects/3.png',
            ],
            [
                'name' => 'Task Manager',
                'description' => 'A todo/task manager app built with React.',
                'live_demo' => 'https://example.com/tasks',
                'github_repo' => 'https://github.com/example/task-manager',
                'image' => 'projects/4.png',
            ],
            [
                'name' => 'Chat App',
                'description' => 'A real-time chat application built with Node.js.',
                'live_demo' => 'https://example.com/chat',
                'github_repo' => 'https://github.com/example/chat-app',
                'image' => 'projects/5.png',
            ],
            [
                'name' => 'Weather App',
                'description' => 'A weather forecast app built with React.',
                'live_demo' => 'https://example.com/weather',
                'github_repo' => 'https://github.com/example/weather-app',
                'image' => 'projects/6.png',
            ],
            [
                'name' => 'Movie DB',
                'description' => 'A movie database app using TMDB API.',
                'live_demo' => 'https://example.com/movies',
                'github_repo' => 'https://github.com/example/movie-db',
                'image' => 'projects/7.png',
            ],
            [
                'name' => 'Task Scheduler',
                'description' => 'A scheduler app built with Laravel.',
                'live_demo' => 'https://example.com/scheduler',
                'github_repo' => 'https://github.com/example/scheduler',
                'image' => 'projects/8.png',
            ],
            [
                'name' => 'Fitness Tracker',
                'description' => 'An app to track fitness activities.',
                'live_demo' => 'https://example.com/fitness',
                'github_repo' => 'https://github.com/example/fitness-tracker',
                'image' => 'projects/9.png',
            ],
            [
                'name' => 'Recipe App',
                'description' => 'An app to find and save recipes.',
                'live_demo' => 'https://example.com/recipes',
                'github_repo' => 'https://github.com/example/recipe-app',
                'image' => 'projects/10.png',
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
