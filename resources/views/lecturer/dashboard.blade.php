@extends('layouts.main')
@section('content')
@include('layouts.header')

@php
    $registeredStudentCount = $registrations->pluck('student_id')->unique()->count();
    $pendingRegistrations = $registrations->where('status', 'pending')->count();
@endphp

<main>
  <section class="page-hero">
    <div class="container">
      <div class="eyebrow">Lecturer portal</div>
      <h1>Assigned courses and students</h1>
      <p>Review your teaching load, course rosters, and student registrations.</p>
    </div>
  </section>

  <section class="inner-content">
    <div class="container">
      <div class="summary-grid">
        <div class="summary-card">
          <div class="meta"><span>Assigned courses</span><span class="chip success">{{ $courses->count() }} active</span></div>
          <strong>{{ $courses->count() }}</strong>
          <div class="trend">Across the academic calendar</div>
        </div>
        <div class="summary-card">
          <div class="meta"><span>Students registered</span><span class="chip">Across courses</span></div>
          <strong>{{ $registeredStudentCount }}</strong>
          <div class="trend">This semester</div>
        </div>
        <div class="summary-card">
          <div class="meta"><span>Pending approval</span><span class="chip warning">Needs review</span></div>
          <strong>{{ $pendingRegistrations }}</strong>
          <div class="trend">Student registrations</div>
        </div>
      </div>

      <div class="panel-card">
        <div class="admin-toolbar">
          <div>
            <h2>My teaching schedule</h2>
            <p class="muted">The courses assigned to this lecturer and the students enrolled in them.</p>
          </div>
        </div>

        <div class="assignment-grid">
          @foreach ($courses as $course)
            @php
                $courseRegistrations = $registrations->where('course_id', $course->id);
                $courseStudents = $courseRegistrations->map(fn ($registration) => $registration->student?->first_name.' '.$registration->student?->last_name)->filter()->values();
            @endphp
            <div class="assignment-card">
              <div class="assignment-header">
                <strong>{{ $course->course_name }}</strong>
                <span class="chip success">{{ $course->course_code }}</span>
              </div>
              <ul class="mini-list compact">
                <li><span>Students</span><strong>{{ $courseRegistrations->count() }}</strong></li>
                <li><span>Pending</span><strong>{{ $courseRegistrations->where('status', 'pending')->count() }}</strong></li>
                <li><span>Credit</span><strong>{{ $course->credit_unit }}</strong></li>
              </ul>
              <div class="student-list-mini">
                @forelse ($courseStudents as $studentName)
                  <span>{{ $studentName }}</span>
                @empty
                  <span>No students registered yet</span>
                @endforelse
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>
</main>

@include('layouts.footer')
@endsection
