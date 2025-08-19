@extends('layouts.coordinator.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold mb-4">Mark Attendance</h4>

    @if (session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    @if ($attendanceSubmitted)
        <div class="alert alert-info text-center">
            Attendance has already been submitted for today.
        </div>
    @endif

    <style>
        .form-select.bg-success {
            background-color: #198754 !important;
            color: white !important;
        }
        .form-select.bg-danger {
            background-color: #dc3545 !important;
            color: white !important;
        }
    </style>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('bus-coordinator.coordinator.attendance.submit') }}" method="POST">
                @csrf

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Admission No</th>
                                <th>Name</th>
                                <th>Attendance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $student)
                                @php
                                    $todayAttendance = $student->attendanceForToday;
                                    $status = $todayAttendance?->status ?? 'absent';
                                    $isPresent = $status === 'present';
                                    $statusClass = $isPresent ? 'bg-success text-white' : 'bg-danger text-white';
                                @endphp
                                <tr>
                                    <td>{{ $student->id }}</td>
                                    <td>{{ $student->name ?? $student->email }}</td>
                                    <td>
                                        @if (!$attendanceSubmitted)
                                            <select
                                                name="attendance[{{ $student->id }}]"
                                                class="form-select {{ $statusClass }}"
                                                required
                                            >
                                                <option value="present" {{ $isPresent ? 'selected' : '' }}>Present</option>
                                                <option value="absent" {{ !$isPresent ? 'selected' : '' }}>Absent</option>
                                            </select>
                                        @else
                                            <span class="badge {{ $isPresent ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($status) }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">No students found for this bus.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (!$attendanceSubmitted && count($students))
                    <div class="text-center mt-3">
                        <button type="submit" class="btn btn-primary">Submit Attendance</button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
