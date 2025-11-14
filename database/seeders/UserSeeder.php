<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'PT Nusantara Employer',
            'email' => 'employer@example.com',
            'password' => 'password123',
            'role' => 'employer',
        ]);

        User::create([
            'name' => 'John Freelancer',
            'email' => 'freelancer@example.com',
            'password' => 'password123',
            'role' => 'freelancer',
        ]);

        User::factory()->count(5)->create([
            'role' => 'freelancer'
        ]);
    }
}
