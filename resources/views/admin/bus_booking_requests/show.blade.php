@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">Bus Booking Details</h4>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Student Name:</strong> {{ $request->student->name ?? 'N/A' }}</p>
                    <p><strong>Admission No:</strong> {{ $request->student->admission_no ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ $request->student->email ?? 'N/A' }}</p>
                    <p><strong>Phone:</strong> {{ $request->student->phone ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Route:</strong> {{ $request->route->title ?? 'N/A' }}</p>
                    <p><strong>Boarding Point:</strong> {{ $request->boardingPoint->title ?? 'N/A' }}</p>
                    
                    <p><strong>Assigned Bus Number:</strong> 
                        {{ $request->vehicle->busNo ?? 'Not Assigned' }}
                    </p>

                    <p><strong>Total Fee:</strong> 
                        ₹{{ $request->fee > 0 ? number_format($request->fee) : 'Not Calculated' }}
                    </p>

                    <p><strong>Payment Status:</strong>
                        @if($request->payment_status === 'paid')
                            <span class="badge bg-success text-uppercase">PAID</span>
                        @else
                            <span class="badge bg-danger text-uppercase">UNPAID</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
