<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create a test user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create sample profiles
        Profile::create([
            'user_id' => $user->id,
            'display_name' => 'John Doe',
            'profile_image' => 'profiles/john.jpg',
            'alternate_phone' => '+1234567890',
            'address' => '123 Main Street',
            'city' => 'New York',
            'country' => 'USA',
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'timezone' => 'America/New_York',
            'language' => 'en',
        ]);

        Profile::create([
            'user_id' => $user->id,
            'display_name' => 'Jane Smith',
            'profile_image' => 'profiles/jane.jpg',
            'alternate_phone' => '+0987654321',
            'address' => '456 Oak Avenue',
            'city' => 'Los Angeles',
            'country' => 'USA',
            'date_of_birth' => '1992-05-15',
            'gender' => 'female',
            'timezone' => 'America/Los_Angeles',
            'language' => 'es',
        ]);

        Profile::create([
            'user_id' => $user->id,
            'display_name' => 'Alex Johnson',
            'profile_image' => null,
            'alternate_phone' => '+1122334455',
            'address' => '789 Pine Road',
            'city' => 'London',
            'country' => 'UK',
            'date_of_birth' => '1988-11-30',
            'gender' => 'other',
            'timezone' => 'Europe/London',
            'language' => 'en',
        ]);
    }
}