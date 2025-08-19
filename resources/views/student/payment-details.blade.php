@extends('layouts.student.app') 

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('student.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Payment Details
                        </li>
                    </ol>
                </nav>
                <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                </a>
            </div>

            {{-- ✅ Personal Information Card --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Personal Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-4"><strong>Full Name:</strong></div>
                                <div class="col-8">{{ auth()->user()->name }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-4"><strong>Email:</strong></div>
                                <div class="col-8">{{ auth()->user()->email }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-4"><strong>Phone:</strong></div>
                                <div class="col-8">
                                    @if(auth()->user()->phone)
                                        <a href="tel:{{ auth()->user()->phone }}">{{ auth()->user()->phone }}</a>
                                    @else
                                        <span class="text-muted">Not provided</span>
                                    @endif
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-4"><strong>Admission No:</strong></div>
                                <div class="col-8"><span class="badge bg-primary">{{ auth()->user()->admission_no }}</span></div>
                            </div>
                            <div class="row mb-0">
                                <div class="col-4"><strong>Role:</strong></div>
                                <div class="col-8"><span class="badge bg-success">{{ ucfirst(auth()->user()->role) }}</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ✅ Academic Information Card --}}
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>Academic Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-4"><strong>Course:</strong></div>
                                <div class="col-8"><span class="badge bg-primary fs-6">{{ auth()->user()->course }}</span></div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-4"><strong>Branch:</strong></div>
                                <div class="col-8">{{ auth()->user()->branch ?? 'Not specified' }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-4"><strong>Academic Year:</strong></div>
                                <div class="col-8">{{ date('Y') }}-{{ date('Y')+1 }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-4"><strong>Joined Date:</strong></div>
                                <div class="col-8">{{ auth()->user()->created_at->format('d M Y') }}</div>
                            </div>
                            <div class="row mb-0">
                                <div class="col-4"><strong>Status:</strong></div>
                                <div class="col-8"><span class="badge bg-success">Active</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($booking)
                {{-- ✅ Booking Details Card --}}
                <div class="row">
                    <div class="col-md-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-bus me-2"></i>Transport Booking Details</h5>
                            </div>
                            <div class="card-body">
                                {{-- Route Information --}}
                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <h6 class="text-primary border-bottom pb-2"><i class="fas fa-route me-2"></i>Route Information</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row mb-2">
                                            <div class="col-5"><strong>Route:</strong></div>
                                            <div class="col-7">{{ $booking->route->title ?? 'N/A' }}</div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-5"><strong>Boarding Point:</strong></div>
                                            <div class="col-7">{{ $booking->boardingPoint->title ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        @if($booking->boardingPoint && $booking->boardingPoint->pickup_time)
                                            <div class="row mb-2">
                                                <div class="col-5"><strong>Pickup Time:</strong></div>
                                                <div class="col-7"><span class="badge bg-info">{{ $booking->boardingPoint->pickup_time }}</span></div>
                                            </div>
                                        @endif
                                        <div class="row mb-2">
                                            <div class="col-5"><strong>Booking Date:</strong></div>
                                            <div class="col-7">{{ $booking->created_at->format('d M Y, h:i A') }}</div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Payment Information --}}
                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <h6 class="text-success border-bottom pb-2"><i class="fas fa-credit-card me-2"></i>Payment Information</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row mb-2">
                                            <div class="col-5"><strong>Total Amount:</strong></div>
                                            <div class="col-7"><span class="fs-5 fw-bold text-primary">₹{{ number_format($booking->fee, 2) }}</span></div>
                                        </div>
                                        <div class="row mb-2">
                                            <div class="col-5"><strong>Payment Status:</strong></div>
                                            <div class="col-7">
                                                @if($booking->payment_status === 'paid')
                                                    <span class="badge bg-success fs-6">Paid</span>
                                                @elseif($booking->payment_status === 'unpaid')
                                                    <span class="badge bg-warning fs-6">Pending</span>
                                                @else
                                                    <span class="badge bg-secondary fs-6">{{ ucfirst($booking->payment_status) }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        @if($booking->payment_status === 'paid' && $booking->paid_date)
                                            <div class="row mb-2">
                                                <div class="col-5"><strong>Payment Date:</strong></div>
                                                <div class="col-7">{{ \Carbon\Carbon::parse($booking->paid_date)->format('d M Y, h:i A') }}</div>
                                            </div>
                                        @endif
                                        @if($booking->payment_id)
                                            <div class="row mb-2">
                                                <div class="col-5"><strong>Payment ID:</strong></div>
                                                <div class="col-7"><code>{{ $booking->payment_id }}</code></div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Vehicle Information --}}
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <h6 class="text-warning border-bottom pb-2"><i class="fas fa-bus me-2"></i>Vehicle Information</h6>
                                    </div>
                                    @if($booking->vehicle_id && $booking->vehicle)
                                        <div class="col-md-6">
                                            <div class="row mb-2">
                                                <div class="col-5"><strong>Bus Number:</strong></div>
                                                <div class="col-7"><span class="badge bg-primary fs-6">{{ $booking->vehicle->busNo }}</span></div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-5"><strong>Driver Name:</strong></div>
                                                <div class="col-7">{{ $booking->vehicle->driver_name ?? 'Will be updated' }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="row mb-2">
                                                <div class="col-5"><strong>Driver Contact:</strong></div>
                                                <div class="col-7">
                                                    @if($booking->vehicle->driver_phone)
                                                        <a href="tel:{{ $booking->vehicle->driver_phone }}" class="text-decoration-none">
                                                            {{ $booking->vehicle->driver_phone }}
                                                        </a>
                                                    @else
                                                        Will be updated
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-5"><strong>Capacity:</strong></div>
                                                <div class="col-7">{{ $booking->vehicle->capacity ?? 'N/A' }} seats</div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="col-md-12">
                                            <div class="alert alert-warning">
                                                <i class="fas fa-clock me-2"></i>
                                                Bus assignment is pending. Admin will assign a vehicle soon.
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                {{-- Booking Status --}}
                                <div class="row">
                                    <div class="col-md-12">
                                        <h6 class="text-dark border-bottom pb-2"><i class="fas fa-info-circle me-2"></i>Current Status</h6>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row mb-2">
                                            <div class="col-5"><strong>Booking Status:</strong></div>
                                            <div class="col-7">
                                                @if($booking->status === 'pending')
                                                    <span class="badge bg-warning fs-6">Pending Assignment</span>
                                                @elseif($booking->status === 'bus_assigned')
                                                    <span class="badge bg-info fs-6">Bus Assigned</span>
                                                @elseif($booking->status === 'confirmed')
                                                    <span class="badge bg-success fs-6">Confirmed</span>
                                                @else
                                                    <span class="badge bg-secondary fs-6">{{ ucfirst($booking->status) }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row mb-2">
                                            <div class="col-5"><strong>Last Updated:</strong></div>
                                            <div class="col-7">{{ $booking->updated_at->format('d M Y, h:i A') }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ✅ Action Panel --}}
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-3">
                                    @if($booking->payment_status === 'unpaid')
                                        <button class="btn btn-warning" onclick="retryPaymentForBooking({{ $booking->id }})">
                                            <i class="fas fa-credit-card me-2"></i>Complete Payment
                                        </button>
                                    @endif
                                    
                                    @if($booking->payment_status === 'paid')
                                        <button class="btn btn-outline-success" onclick="downloadBookingReceipt({{ $booking->id }})">
                                            <i class="fas fa-download me-2"></i>Download Receipt
                                        </button>
                                    @endif
                                    
                                    <button class="btn btn-outline-secondary" onclick="contactSupport()">
                                        <i class="fas fa-headset me-2"></i>Contact Support
                                    </button>
                                    
                                    <a href="{{ route('student.dashboard') }}" class="btn btn-outline-primary">
                                        <i class="fas fa-home me-2"></i>Back to Dashboard
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- ✅ Quick Info Panel --}}
                        @if($booking->payment_status === 'paid')
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Important Info</h6>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-info mb-2">
                                        <small>
                                            <strong>Pickup Instructions:</strong><br>
                                            • Be 10 minutes early<br>
                                            • Carry student ID<br>
                                            • Keep receipt handy
                                        </small>
                                    </div>
                                    <div class="alert alert-warning mb-0">
                                        <small>
                                            <strong>Emergency Contact:</strong><br>
                                            +91-XXXXXXXXXX
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- ✅ NEW: Payment History Card (Inline) --}}
                @if($paymentHistory && count($paymentHistory) > 0)
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Payment History</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Date & Time</th>
                                                    <th>Amount</th>
                                                    <th>Status</th>
                                                    <th>Payment Method</th>
                                                    <th>Details</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($paymentHistory as $index => $payment)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>
                                                            <div class="fw-bold">{{ $payment->created_at->format('d M Y') }}</div>
                                                            <small class="text-muted">{{ $payment->created_at->format('h:i A') }}</small>
                                                        </td>
                                                        <td>
                                                            <span class="fw-bold text-primary">₹{{ number_format($payment->amount, 2) }}</span>
                                                        </td>
                                                        <td>
                                                            @if($payment->status === 'received')
                                                                <span class="badge bg-success">Success</span>
                                                            @elseif($payment->status === 'pending')
                                                                <span class="badge bg-warning">Pending</span>
                                                            @elseif($payment->status === 'not_received')
                                                                <span class="badge bg-danger">Failed</span>
                                                            @else
                                                                <span class="badge bg-secondary">{{ ucfirst($payment->status) }}</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-info">{{ ucfirst($payment->type) }}</span>
                                                        </td>
                                                        
                                                        <td>
                                                            @if($payment->status === 'received')
                                                                <small class="text-success">Payment completed successfully</small>
                                                            @elseif($payment->status === 'pending')
                                                                <small class="text-warning">Payment processing...</small>
                                                            @elseif($payment->status === 'not_received')
                                                                <small class="text-danger">
                                                                    @if($payment->failure_reason)
                                                                        {{ $payment->failure_reason }}
                                                                    @else
                                                                        Payment failed
                                                                    @endif
                                                                </small>
                                                            @else
                                                                <small class="text-muted">{{ ucfirst($payment->status) }}</small>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    {{-- Payment Summary --}}
                                    <div class="row mt-3">
                                        <div class="col-md-4">
                                            <div class="card bg-light">
                                                <div class="card-body text-center py-3">
                                                    <h6 class="text-muted mb-1">Total Attempts</h6>
                                                    <h4 class="text-primary mb-0">{{ count($paymentHistory) }}</h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-light">
                                                <div class="card-body text-center py-3">
                                                    <h6 class="text-muted mb-1">Successful Payments</h6>
                                                    <h4 class="text-success mb-0">{{ $paymentHistory->where('status', 'received')->count() }}</h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-light">
                                                <div class="card-body text-center py-3">
                                                    <h6 class="text-muted mb-1">Total Paid</h6>
                                                    <h4 class="text-success mb-0">₹{{ number_format($paymentHistory->where('status', 'received')->sum('amount'), 2) }}</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @else
                {{-- ✅ No Booking State --}}
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <i class="fas fa-bus fa-4x text-muted mb-4"></i>
                                <h4 class="text-muted">No Transport Booking</h4>
                                <p class="text-muted mb-4">You haven't made any bus booking yet.</p>
                                <a href="{{ route('student.bus.booking') }}" class="btn btn-primary btn-lg">
                                    <i class="fas fa-plus me-2"></i>Book Bus Transport Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Include the same payment functions from dashboard
function retryPaymentForBooking(bookingId) {
    // Same as dashboard implementation
    window.location.href = '{{ route("student.dashboard") }}';
}

function contactSupport() {
    Swal.fire({
        title: 'Contact Support',
        html: `
            <div class="text-start">
                <p><strong>Transport Office:</strong> +91-XXXXXXXXXX</p>
                <p><strong>Email:</strong> transport@college.edu</p>
                <p><strong>Office Hours:</strong> Mon-Fri, 9 AM - 5 PM</p>
            </div>
        `,
        confirmButtonText: 'Close'
    });
}

function downloadBookingReceipt(bookingId) {
    // Show loading
    Swal.fire({
        title: 'Preparing Receipt...',
        text: 'Please wait while we generate your receipt.',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => Swal.showLoading()
    });

    // Redirect to download receipt
    window.location.href = '{{ route("student.receipt.download", ":bookingId") }}'.replace(':bookingId', bookingId);
    
    // Close loading after a delay
    setTimeout(() => {
        Swal.close();
    }, 2000);
}
</script>
@endsection