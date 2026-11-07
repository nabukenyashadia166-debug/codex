<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['number' => 'STU001', 'first' => 'James', 'last' => 'Wamutu', 'gender' => 'Male', 'course_of_study' => 'Bachelor of Business Computing', 'email' => 'james.wamutu@university.test'],
            ['number' => 'STU002', 'first' => 'Mary', 'last' => 'Namara', 'gender' => 'Female', 'course_of_study' => 'Bachelor of Business Computing', 'email' => 'mary.namara@university.test'],
            ['number' => 'STU003', 'first' => 'John', 'last' => 'Okello', 'gender' => 'Male', 'course_of_study' => 'Bachelor of Information Technology', 'email' => 'john.okello@university.test'],
            ['number' => 'STU004', 'first' => 'Sarah', 'last' => 'Auma', 'gender' => 'Female', 'course_of_study' => 'Bachelor of Information Technology', 'email' => 'sarah.auma@university.test'],
            ['number' => 'STU005', 'first' => 'David', 'last' => 'Mugisha', 'gender' => 'Male', 'course_of_study' => 'Bachelor of Business Computing', 'email' => 'david.mugisha.student@university.test'],
        ];

        foreach ($students as $item) {
            User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['first'] . ' ' . $item['last'],
                    'password' => bcrypt('Password123!'),
                    'role' => 'student',
                ]
            );

            Student::updateOrCreate(
                ['student_number' => $item['number']],
                [
                    'first_name' => $item['first'],
                    'last_name' => $item['last'],
                    'email' => $item['email'],
                    'gender' => $item['gender'],
                    'phone' => '+256770100' . (string) random_int(100, 999),
                    'course_of_study' => $item['course_of_study'],
                ]
            );
        }
    }
}
