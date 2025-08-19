@extends('layouts.coordinator.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold mb-4">All Students in Your Bus</h4>

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Parent Phone</th>
                        <th>Semester</th>
                        <th>Branch</th>
                        <th>Boarding Point</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $loop->iteration }}</td> 
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->phone }}</td>
                            <td>{{ $student->studentInfo->parent_phone ?? '-' }}</td>
                            <td>{{ $student->studentInfo->semester ?? '-' }}</td>
                            <td>{{ $student->studentInfo->branch ?? '-' }}</td>
                            <td>{{ $student->studentInfo->boardingPoint->title ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No students found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
