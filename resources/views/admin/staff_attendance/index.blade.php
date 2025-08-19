@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">All Staff Attendance</h4>

  <div class="card">
    <div class="table-responsive text-nowrap">
      <table class="table">
        <thead>
          <tr>
            <th>Staff Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Date</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($attendances as $attendance)
            <tr>
              <td>{{ $attendance->staff->name ?? 'Unknown' }}</td>
              <td>{{ $attendance->staff->email ?? 'N/A' }}</td>
              <td>{{ $attendance->staff->phone ?? 'N/A' }}</td>
              <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d-m-Y') }}</td>
              <td>
                <span class="badge bg-{{ strtolower($attendance->status) == 'present' ? 'success' : 'danger' }}">
                  {{ ucfirst($attendance->status) }}
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center">No attendance records found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
