<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Job;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create users with bio
        $user1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'bio' => 'Experienced freelancer with 5 years in web development. Specialized in Laravel and Vue.js.'
        ]);

        $user2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => bcrypt('password'),
            'bio' => 'Full-stack developer with expertise in PHP, JavaScript, and mobile development.'
        ]);

        // Create jobs
        $job1 = $user1->jobs()->create([
            'title' => 'Build a Laravel E-commerce Platform',
            'description' => 'Need a skilled Laravel developer to build a complete e-commerce platform with payment integration, user authentication, and admin panel. The project includes product management, shopping cart, order processing, and payment gateway integration.',
            'budget' => 1500.00,
            'deadline' => now()->addDays(60)->toDateString()
        ]);

        $job2 = $user2->jobs()->create([
            'title' => 'Create REST API with Laravel',
            'description' => 'Looking for an experienced developer to create a RESTful API using Laravel. The API should include authentication, CRUD operations, and proper documentation.',
            'budget' => 800.00,
            'deadline' => now()->addDays(30)->toDateString()
        ]);

        $job3 = $user1->jobs()->create([
            'title' => 'Fix Laravel Application Bugs',
            'description' => 'Have an existing Laravel application with some bugs that need to be fixed. Experience with debugging and Laravel best practices required.',
            'budget' => 250.00,
            'deadline' => now()->addDays(15)->toDateString()
        ]);

        // Create comments on jobs (polymorphic relationship)
        $job1->comments()->create([
            'user_id' => $user2->id,
            'content' => 'This looks like a great project! I have 7 years of experience building e-commerce platforms. Would love to discuss this further.'
        ]);

        $job2->comments()->create([
            'user_id' => $user1->id,
            'content' => 'Interested in this project. I have extensive experience with API development and documentation.'
        ]);

        // Create comments on user profiles (polymorphic relationship)
        $user1->comments()->create([
            'user_id' => $user2->id,
            'content' => 'Great freelancer to work with! Very professional and delivers on time.'
        ]);

        $user2->comments()->create([
            'user_id' => $user1->id,
            'content' => 'Excellent communication and high-quality work. Highly recommended!'
        ]);
    }
}
