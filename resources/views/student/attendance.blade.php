@extends('layouts.student.app')

@section('content')
<div class="container mt-5">
    <h2>Mark Your Attendance</h2>

    @if (session('message'))
        <div class="alert alert-success mt-3">
            {{ session('message') }}
        </div>
    @endif

    @if ($attendanceMarked)
        <div class="alert alert-success mt-4">
            You have already marked your attendance today.
        </div>
    @else
        <form action="{{ route('student.attendance.mark') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-primary">Mark Attendance</button>
        </form>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    @if(session('message'))
        Swal.fire({
            icon: 'success',
            title: '{{ session('message') }}',
            confirmButtonText: 'OK'
        });
    @endif
</script>
@endsection
