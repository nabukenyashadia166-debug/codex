@extends('layouts.main')
@section('content')
@include('layouts.header')

@php
    $approvedCount = $myRegistrations->where('status', 'approved')->count();
    $pendingCount = $myRegistrations->where('status', 'pending')->count();
@endphp

<main>
  <section class="page-hero">
    <div class="container">
      <div class="eyebrow">Student portal</div>
      <h1>My academic dashboard</h1>
      <p>Track the courses you have registered for and review available course options.</p>
    </div>
  </section>

  <section class="inner-content">
    <div class="container">
      <div class="summary-grid">
        <div class="summary-card">
          <div class="meta"><span>Registered courses</span><span class="chip success">{{ $myRegistrations->count() }} total</span></div>
          <strong>{{ $myRegistrations->count() }}</strong>
          <div class="trend">This semester</div>
        </div>
        <div class="summary-card">
          <div class="meta"><span>Approved</span><span class="chip success">On track</span></div>
          <strong>{{ $approvedCount }}</strong>
          <div class="trend">Course approvals</div>
        </div>
        <div class="summary-card">
          <div class="meta"><span>Pending</span><span class="chip warning">Awaiting review</span></div>
          <strong>{{ $pendingCount }}</strong>
          <div class="trend">Registration</div>
        </div>
      </div>

      <div class="student-view-grid">
        <div class="student-panel">
          <div class="student-panel-header">
            <h3>Available courses</h3>
            <span class="chip success">Open for registration</span>
          </div>
          <div class="course-list-compact">
            @forelse ($availableCourses as $course)
              <div class="course-pill"><strong>{{ $course->course_code }}</strong><span>{{ $course->course_name }}</span></div>
            @empty
              <div class="course-pill"><span>No available courses at the moment.</span></div>
            @endforelse
          </div>
        </div>

        <div class="student-panel">
          <div class="student-panel-header">
            <h3>My registration</h3>
            <span class="chip">Student: {{ $student?->student_number ?? 'N/A' }}</span>
          </div>
          <div class="student-course-grid">
            @forelse ($myRegistrations as $registration)
              <div class="course-card mini-card">
                <strong>{{ $registration->course?->course_name ?? 'Course removed' }}</strong>
                <span>{{ ucfirst($registration->status) }}</span>
              </div>
            @empty
              <div class="course-card mini-card">
                <strong>No registrations yet</strong>
                <span>Begin by selecting a course</span>
              </div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

@include('layouts.footer')
@endsection
