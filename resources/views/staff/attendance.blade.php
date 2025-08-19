@extends('layouts.staff.app') {{-- or your layout file --}}

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold">Attendance</h4>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning mt-2">{{ session('warning') }}</div>
    @endif

    <form method="POST" action="{{ route('staff.attendance.mark') }}">
        @csrf
        <button type="submit" class="btn btn-success mt-3">Mark Attendance</button>
    </form>

    <hr>

    <h5 class="mt-4">Your Attendance History</h5>
    <table class="table mt-2">
        <thead>
            <tr>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $attendance)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
                    <td>
                        <span class="badge bg-success">{{ $attendance->status }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
