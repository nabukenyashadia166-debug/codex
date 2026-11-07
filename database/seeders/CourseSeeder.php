<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['code' => 'BUC3101', 'name' => 'Database Management Systems', 'description' => 'Database design, SQL querying, normalization and administration.', 'credit_unit' => 4],
            ['code' => 'BUC3128', 'name' => 'Routing and Switching', 'description' => 'Computer networking, routing protocols and enterprise communication.', 'credit_unit' => 3],
            ['code' => 'BUC3130', 'name' => 'Application Development', 'description' => 'Principles of software design, interfaces and core application programming.', 'credit_unit' => 4],
            ['code' => 'BUC3131', 'name' => 'Advanced Web Application Development', 'description' => 'Modern web frameworks, user experience and full-stack development practices.', 'credit_unit' => 4],
        ];

        foreach ($courses as $item) {
            Course::updateOrCreate(
                ['course_code' => $item['code']],
                [
                    'course_name' => $item['name'],
                    'description' => $item['description'],
                    'credit_unit' => $item['credit_unit'],
                ]
            );
        }
    }
}
