<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = [
            'name' => 'Dr. Mary Achieng',
            'email' => 'admin@university.test',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
        ];

        User::updateOrCreate(['email' => $admin['email']], $admin);

        $lecturers = [
            ['name' => 'Grace Nabirye', 'email' => 'grace.nabirye@university.test', 'role' => 'lecturer'],
            ['name' => 'Peter Okello', 'email' => 'peter.okello@university.test', 'role' => 'lecturer'],
            ['name' => 'Sarah Achieng', 'email' => 'sarah.achieng@university.test', 'role' => 'lecturer'],
            ['name' => 'David Mugisha', 'email' => 'david.mugisha@university.test', 'role' => 'lecturer'],
        ];

        foreach ($lecturers as $lecturer) {
            User::updateOrCreate(
                ['email' => $lecturer['email']],
                [
                    'name' => $lecturer['name'],
                    'password' => Hash::make('Password123!'),
                    'role' => $lecturer['role'],
                ]
            );
        }

        $students = [
            ['name' => 'James Wamutu', 'email' => 'james.wamutu@university.test', 'role' => 'student'],
            ['name' => 'Mary Namara', 'email' => 'mary.namara@university.test', 'role' => 'student'],
            ['name' => 'John Okello', 'email' => 'john.okello@university.test', 'role' => 'student'],
            ['name' => 'Sarah Auma', 'email' => 'sarah.auma@university.test', 'role' => 'student'],
            ['name' => 'David Mugisha', 'email' => 'david.mugisha.student@university.test', 'role' => 'student'],
        ];

        foreach ($students as $student) {
            User::updateOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'password' => Hash::make('Password123!'),
                    'role' => $student['role'],
                ]
            );
        }
    }
}
