@extends('layouts.main')
@section('content')
@include('layouts.header')
<main>
  <section class="page-hero">
    <div class="container">
      <div class="eyebrow">Student Management System</div>
      <h1>Students</h1>
      <p>Explore the student directory and academic profiles.</p>
    </div>
  </section>
  <section class="inner-content">
    <div class="container">
      <div class="table-card">
        <div class="table-wrap">
          <table id="studentTable">
            <thead>
              <tr>
                <th>Student ID</th>
                <th>Student name</th>
                <th>Email address</th>
                <th>Programme</th>
                <th>Registered courses</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($students as $student)
                <tr>
                  <td>{{ $student->student_number }}</td>
                  <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                  <td>{{ $student->email }}</td>
                  <td>{{ $student->course_of_study ?? 'Not specified' }}</td>
                  <td>{{ $student->registrations->count() }}</td>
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
