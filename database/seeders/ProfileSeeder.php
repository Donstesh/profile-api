<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $profiles = [
            [
                'display_name' => 'John Smith',
                'profile_image' => 'https://randomuser.me/api/portraits/men/1.jpg',
                'alternate_phone' => '+1234567890',
                'address' => '123 Main Street',
                'city' => 'New York',
                'country' => 'USA',
                'date_of_birth' => '1990-05-15',
                'gender' => 'male',
                'timezone' => 'America/New_York',
                'language' => 'en',
            ],
            [
                'display_name' => 'Emma Johnson',
                'profile_image' => 'https://randomuser.me/api/portraits/women/2.jpg',
                'alternate_phone' => '+0987654321',
                'address' => '456 Oak Avenue',
                'city' => 'Los Angeles',
                'country' => 'USA',
                'date_of_birth' => '1992-08-20',
                'gender' => 'female',
                'timezone' => 'America/Los_Angeles',
                'language' => 'en',
            ],
            [
                'display_name' => 'Carlos Rodriguez',
                'profile_image' => 'https://randomuser.me/api/portraits/men/3.jpg',
                'alternate_phone' => '+3456789012',
                'address' => '789 Calle Principal',
                'city' => 'Madrid',
                'country' => 'Spain',
                'date_of_birth' => '1988-11-30',
                'gender' => 'male',
                'timezone' => 'Europe/Madrid',
                'language' => 'es',
            ],
            [
                'display_name' => 'Sophie Martin',
                'profile_image' => 'https://randomuser.me/api/portraits/women/4.jpg',
                'alternate_phone' => '+4567890123',
                'address' => '12 Rue de la Paix',
                'city' => 'Paris',
                'country' => 'France',
                'date_of_birth' => '1995-03-10',
                'gender' => 'female',
                'timezone' => 'Europe/Paris',
                'language' => 'fr',
            ],
            [
                'display_name' => 'Alex Taylor',
                'profile_image' => null,
                'alternate_phone' => '+5678901234',
                'address' => '321 Maple Road',
                'city' => 'London',
                'country' => 'UK',
                'date_of_birth' => '1993-12-05',
                'gender' => 'other',
                'timezone' => 'Europe/London',
                'language' => 'en',
            ],
        ];

        foreach ($profiles as $profile) {
            Profile::create($profile);
        }

        // Create some soft deleted profiles for testing
        $deletedProfile = Profile::create([
            'display_name' => 'Deleted User',
            'alternate_phone' => '+9998887777',
            'city' => 'Test City',
            'country' => 'Test Country',
            'date_of_birth' => '2000-01-01',
            'gender' => 'male',
            'timezone' => 'UTC',
            'language' => 'en',
        ]);
        
        $deletedProfile->delete();
    }
}