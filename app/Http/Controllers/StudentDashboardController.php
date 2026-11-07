<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Registration;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function dashboard(): View
    {
        $student = $this->currentStudent();

        $registeredCourseIds = Registration::query()
            ->when($student, fn ($query) => $query->where('student_id', $student->id))
            ->pluck('course_id')
            ->toArray();

        $availableCourses = Course::query()
            ->when($student, fn ($query) => $query->whereNotIn('id', $registeredCourseIds))
            ->orderBy('course_name')
            ->get();

        $myRegistrations = Registration::query()
            ->with('course')
            ->when($student, fn ($query) => $query->where('student_id', $student->id))
            ->orderByDesc('registration_date')
            ->get();

        return view('student.dashboard', compact('student', 'availableCourses', 'myRegistrations'));
    }

    public function courses(): View
    {
        $student = $this->currentStudent();

        $registeredCourseIds = Registration::query()
            ->when($student, fn ($query) => $query->where('student_id', $student->id))
            ->pluck('course_id')
            ->toArray();

        $courses = Course::query()
            ->when($student, fn ($query) => $query->whereNotIn('id', $registeredCourseIds))
            ->orderBy('course_name')
            ->get();

        return view('student.courses', compact('courses', 'student'));
    }

    public function registrations(): View
    {
        $student = $this->currentStudent();

        $registrations = Registration::query()
            ->with('course')
            ->when($student, fn ($query) => $query->where('student_id', $student->id))
            ->orderByDesc('registration_date')
            ->get();

        return view('student.registrations', compact('registrations', 'student'));
    }

    protected function currentStudent(): ?Student
    {
        if (Auth::check() && Auth::user()->email) {
            $student = Student::query()->where('email', Auth::user()->email)->first();

            if ($student) {
                return $student;
            }
        }

        return Student::query()->first();
    }
}
