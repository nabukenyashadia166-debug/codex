@extends('layouts.main')
@section('content')
@include('layouts.header')

<main>
  <section class="page-hero">
    <div class="container">
      <div class="eyebrow">Student portal</div>
      <h1>Available courses</h1>
      <p>View the academic courses available to you for registration.</p>
    </div>
  </section>

  <section class="inner-content">
    <div class="container">
      <div class="table-card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Course code</th>
                <th>Course title</th>
                <th>Credit units</th>
                <th>Registration status</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($courses as $course)
                <tr>
                  <td>{{ $course->course_code }}</td>
                  <td>{{ $course->course_name }}</td>
                  <td>{{ $course->credit_unit }}</td>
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
