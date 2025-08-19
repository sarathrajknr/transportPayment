@extends('layouts.busmanager.app')

@section('content')
<div class="container mt-5">
    <h3>Bus Booking Requests</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th> 
                <th>Student</th>
                <th>Route</th>
                <th>Boarding Point</th>
                <th>Total Fee</th>
                <th>Payment Status</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($requests as $req)
            <tr>
                <td>{{ $req->id }}</td>
                <td>{{ $req->student->name ?? 'N/A' }}</td>
                <td>{{ $req->route->title ?? 'N/A' }}</td>
                <td>{{ $req->boardingPoint->title ?? 'N/A' }}</td>
                <td>₹{{ number_format($req->fee) }}</td>
                <td>
                    <span class="badge bg-success">Paid</span>
                </td>
                <td>
                    @if($req->status === 'bus_assigned')
                        <span class="badge bg-success">Assigned Bus</span>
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
                        <br>
                        <small>Bus No: {{ $req->vehicle->busNo ?? 'N/A' }}</small>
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
        @endforeach
        </tbody>
    </table>
</div>
@endsection
