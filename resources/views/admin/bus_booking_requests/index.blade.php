@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold mb-4">
        <i class="fas fa-bus-alt me-2"></i> Bus Booking Requests
    </h4>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Staff/Student</th>
                        <th>Route</th>
                        <th>Boarding Point</th>
                        <th>Total Fee</th>
                        <th>Payment Status</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($requests as $req)
                    <tr>
                        <td>{{ $req->id }}</td>
                        <td>{{ $req->student->name ?? 'N/A' }}</td>
                        <td>
                            @if($req->role === 'staff')
                                <span class="badge bg-info text-dark">Staff</span>
                            @else
                                <span class="badge bg-primary">Student</span>
                            @endif
                        </td>


                        <td>{{ $req->route->title ?? 'N/A' }}</td>
                        <td>{{ $req->boardingPoint->title ?? 'N/A' }}</td>
                        <td>₹{{ number_format($req->fee) }}</td>
                        <td>
                            @if($req->payment_status === 'paid')
                                <span class="badge bg-success">Paid</span>
                            @else
                                <span class="badge bg-danger">Unpaid</span>
                            @endif
                        </td>
                        <td>
                            @if($req->status === 'bus_assigned')
                                <a href="{{ route('admin.bus-booking-requests.show', $req->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye me-1"></i> View
                                </a>
                                <br>
                                <small class="text-muted">Bus No: {{ $req->vehicle->busNo ?? 'N/A' }}</small>
                            @elseif($req->status === 'approved')
                                <span class="badge bg-primary">Approved</span>
                            @elseif($req->status === 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                        <td>
                            @if($req->status === 'bus_assigned')
                                <span class="badge bg-success">Assigned</span>
                            @elseif($req->payment_status === 'paid')
                                <a href="{{ route('admin.bus-booking-requests.assign-vehicle', $req->id) }}"
                                   class="btn btn-success btn-sm">
                                    Assign Bus
                                </a>
                            @else
                                <span class="badge bg-secondary">Not Assigned</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">No bus booking requests found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
