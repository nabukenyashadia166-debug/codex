@extends('layouts.main')
@section('content')
@include('layouts.header')
<main>
  <section class="page-hero">
    <div class="container">
      <div class="eyebrow">University student portal</div>
      <h1>Courses</h1>
      <p>Discover academic courses and course information.</p>
    </div>
  </section>
  <section class="inner-content">
    <div class="container">
      <div class="toolbar">
        <div>
          <h2>Academic course catalogue</h2>
          <p class="muted">Review courses offered by the university.</p>
        </div>
      </div>
      <div class="table-card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Course code</th>
                <th>Course title</th>
                <th>Credit units</th>
                <th>Registrations</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($courses as $course)
                <tr>
                  <td>{{ $course->course_code }}</td>
                  <td>{{ $course->course_name }}</td>
                  <td>{{ $course->credit_unit }}</td>
                  <td>{{ $course->registrations()->count() }}</td>
                  <td><span class="pill">Available</span></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</main>
@include('layouts.footer')
@endsection
