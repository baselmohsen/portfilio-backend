<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('projects')->insert([
            [
                'name' => 'E-Commerce Management System',
                'description' => 'A complete e-commerce management system for handling products, categories, orders, and users. Built with a RESTful API architecture and designed to be scalable and maintainable.',
                'live_demo' => 'https://your-demo-link.com',
                'github_repo' => 'https://github.com/your-username/ecommerce',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Online Courses Platform',
                'description' => 'An online learning platform for managing courses and lessons with a clean API structure and well-designed database schema.',
                'live_demo' => 'https://your-demo-link.com',
                'github_repo' => 'https://github.com/your-username/courses-platform',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'POS System',
                'description' => 'A point of sale system designed to manage in-store sales operations, invoices, and stock with fast and reliable backend processing.',
                'live_demo' => 'https://your-demo-link.com',
                'github_repo' => 'https://github.com/your-username/pos-system',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Clinic Management System',
                'description' => 'A clinic management system built using pure PHP and MySQL without any framework, focusing on backend fundamentals and real-world business logic.',
                'live_demo' => null,
                'github_repo' => 'https://github.com/your-username/clinic-system',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
