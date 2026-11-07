@extends('layouts.main')
@section('content')
@include('layouts.header')

<main>
  <section class="page-hero">
    <div class="container">
      <div class="eyebrow">Student portal</div>
      <h1>My registrations</h1>
      <p>Review the courses registered under your student account.</p>
    </div>
  </section>

  <section class="inner-content">
    <div class="container">
      <div class="table-card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Registration ID</th>
                <th>Course</th>
                <th>Registration date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($registrations as $registration)
                <tr>
                  <td>REG{{ str_pad($registration->id, 3, '0', STR_PAD_LEFT) }}</td>
                  <td>{{ $registration->course?->course_name ?? 'Unknown course' }}</td>
                  <td>{{ $registration->registration_date?->format('d M Y') ?? 'N/A' }}</td>
                  <td><span class="pill {{ $registration->status === 'pending' ? 'pending' : '' }}">{{ ucfirst($registration->status) }}</span></td>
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
