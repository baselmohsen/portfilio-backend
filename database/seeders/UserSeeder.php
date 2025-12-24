<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user (you)
        User::create([
            'name' => 'Basel Mohsen',
            'email' => 'baselmohsen@gmail.com', // change to your email
            'password' => Hash::make('password'), // change to a strong password
        ]);
    }
}
