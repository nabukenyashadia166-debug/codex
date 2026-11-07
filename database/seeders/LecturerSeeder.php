<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class LecturerSeeder extends Seeder
{
    public function run(): void
    {
        $lecturers = [
            ['name' => 'Grace Nabirye', 'email' => 'grace.nabirye@university.test'],
            ['name' => 'Peter Okello', 'email' => 'peter.okello@university.test'],
            ['name' => 'Sarah Achieng', 'email' => 'sarah.achieng@university.test'],
            ['name' => 'David Mugisha', 'email' => 'david.mugisha@university.test'],
        ];

        foreach ($lecturers as $lecturer) {
            User::updateOrCreate(
                ['email' => $lecturer['email']],
                [
                    'name' => $lecturer['name'],
                    'password' => bcrypt('Password123!'),
                    'role' => 'lecturer',
                ]
            );
        }
    }
}
