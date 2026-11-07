<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Registration;
use App\Models\Student;
use Illuminate\View\View;

class LecturerDashboardController extends Controller
{
    public function dashboard(): View
    {
        $courses = Course::query()
            ->withCount('registrations')
            ->orderBy('course_name')
            ->get();

        $registrations = Registration::query()
            ->with(['student', 'course'])
            ->orderByDesc('registration_date')
            ->get();

        return view('lecturer.dashboard', compact('courses', 'registrations'));
    }

    public function courses(): View
    {
        $courses = Course::query()->orderBy('course_name')->get();

        return view('lecturer.courses', compact('courses'));
    }

    public function students(): View
    {
        $students = Student::query()
            ->with(['registrations.course'])
            ->orderBy('last_name')
            ->get();

        return view('lecturer.students', compact('students'));
    }
}
