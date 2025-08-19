@extends('layouts.student.app') 

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <h2>Welcome, {{ auth()->user()->name }}</h2>
            
            {{-- ✅ Booking Status Section --}}
            @if($booking)
                @if($booking->payment_status === 'unpaid')
                    <div class="alert alert-warning mb-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5><i class="fas fa-exclamation-triangle"></i> Payment Pending</h5>
                                <p class="mb-0">Your bus booking is created but payment is still pending.</p>
                                <small class="text-muted">
                                    Route: {{ $booking->route->title ?? 'N/A' }} | 
                                    Boarding Point: {{ $booking->boardingPoint->title ?? 'N/A' }}
                                </small>
                            </div>
                            <div class="col-md-4 text-end">
                                <button class="btn btn-primary btn-lg" onclick="retryPaymentForBooking({{ $booking->id }})">
                                    <i class="fas fa-credit-card me-2"></i>
                                    Pay Now ₹{{ number_format($booking->fee, 2) }}
                                </button>
                            </div>
                        </div>
                    </div>
                @elseif($booking->payment_status === 'paid')
                    <div class="alert alert-success mb-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5><i class="fas fa-check-circle"></i> Booking Confirmed</h5>
                                <p class="mb-0">Your payment is complete!</p>
                                <small class="text-muted">
                                    Route: {{ $booking->route->title ?? 'N/A' }} | 
                                    @if($booking->vehicle_id)
                                        Bus: {{ $booking->vehicle->busNo ?? 'Assigned' }}
                                    @else
                                        Bus will be assigned by admin soon.
                                    @endif
                                </small>
                            </div>
                            <div class="col-md-4 text-end">
                                <a href="{{ route('student.payment.details') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-eye me-2"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <div class="alert alert-info mb-4">
                    <h5><i class="fas fa-bus"></i> No Bus Booking</h5>
                    <p class="mb-0">You haven't booked any bus yet.</p>
                    <a href="{{ route('student.bus.booking') }}" class="btn btn-primary mt-2">
                        <i class="fas fa-plus me-2"></i>
                        Book Bus Now
                    </a>
                </div>
            @endif

            {{-- ✅ Main Cards Row --}}
            <div class="row">
                {{-- ✅ Student Information Card --}}
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-user me-2"></i>Student Information</h5>
                        </div>
                        <div class="card-body">
                            {{-- Personal Details --}}
                            <div class="mb-3">
                                <h6><i class="fas fa-id-card me-2"></i>Personal Details</h6>
                                <div class="row mb-2">
                                    <div class="col-4"><strong>Name:</strong></div>
                                    <div class="col-8">{{ auth()->user()->name }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-4"><strong>Email:</strong></div>
                                    <div class="col-8">{{ auth()->user()->email }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-4"><strong>Phone:</strong></div>
                                    <div class="col-8">{{ auth()->user()->phone ?? 'Not provided' }}</div>
                                </div>
                                <div class="row mb-0">
                                    <div class="col-4"><strong>Admission No:</strong></div>
                                    <div class="col-8">{{ auth()->user()->admission_no }}</div>
                                </div>
                            </div>

                            {{-- Academic Details --}}
                            <div class="mb-0">
                                <h6><i class="fas fa-graduation-cap me-2"></i>Academic Details</h6>
                                <div class="row mb-2">
                                    <div class="col-4"><strong>Course:</strong></div>
                                    <div class="col-8">{{ auth()->user()->course }}</div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-4"><strong>Branch:</strong></div>
                                    <div class="col-8">{{ auth()->user()->branch ?? 'N/A' }}</div>
                                </div>
                                <div class="row mb-0">
                                    <div class="col-4"><strong>Academic Year:</strong></div>
                                    <div class="col-8">{{ date('Y') }}-{{ date('Y')+1 }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- ✅ Booking Information Card --}}
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-bus me-2"></i>Booking Information</h5>
                        </div>
                        <div class="card-body">
                            @if($booking)
                                {{-- Route Details --}}
                                <div class="mb-3">
                                    <h6><i class="fas fa-route me-2"></i>Route Details</h6>
                                    <div class="row mb-2">
                                        <div class="col-4"><strong>Route:</strong></div>
                                        <div class="col-8">{{ $booking->route->title ?? 'N/A' }}</div>
                                    </div>
                                    <div class="row mb-0">
                                        <div class="col-4"><strong>Boarding Point:</strong></div>
                                        <div class="col-8">{{ $booking->boardingPoint->title ?? 'N/A' }}</div>
                                    </div>
                                </div>

                                {{-- Payment Details --}}
                                <div class="mb-3">
                                    <h6><i class="fas fa-credit-card me-2"></i>Payment Details</h6>
                                    <div class="row mb-2">
                                        <div class="col-4"><strong>Amount:</strong></div>
                                        <div class="col-8">₹{{ number_format($booking->fee, 2) }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-4"><strong>Payment Status:</strong></div>
                                        <div class="col-8">
                                            @if($booking->payment_status === 'paid')
                                                <span class="badge bg-success">Paid</span>
                                            @elseif($booking->payment_status === 'unpaid')
                                                <span class="badge bg-warning">Pending</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($booking->payment_status) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    @if($booking->payment_status === 'paid' && $booking->updated_at)
                                        <div class="row mb-0">
                                            <div class="col-4"><strong>Payment Date:</strong></div>
                                            <div class="col-8">{{ $booking->updated_at->format('d M Y, h:i A') }}</div>
                                        </div>
                                    @endif
                                </div>

                                {{-- Action Buttons --}}
                                <div class="d-grid gap-2">
                                    @if($booking->payment_status === 'unpaid')
                                        <button class="btn btn-warning btn-sm" onclick="retryPaymentForBooking({{ $booking->id }})">
                                            <i class="fas fa-credit-card me-2"></i>Complete Payment
                                        </button>
                                    @endif
                                    @if($booking->payment_status === 'paid')
                                        <button class="btn btn-outline-success btn-sm" onclick="downloadBookingReceipt({{ $booking->id }})">
                                            <i class="fas fa-download me-2"></i>Download Receipt
                                        </button>
                                    @endif
                                    <button class="btn btn-outline-secondary btn-sm" onclick="contactSupport()">
                                        <i class="fas fa-headset me-2"></i>Contact Support
                                    </button>
                                </div>
                            @else
                                {{-- No booking exists --}}
                                <div class="text-center py-4">
                                    <i class="fas fa-bus fa-3x text-muted mb-3"></i>
                                    <h6 class="text-muted">No Booking Found</h6>
                                    <p class="text-muted mb-3">You haven't made any bus booking yet.</p>
                                    <a href="{{ route('student.bus.booking') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Book Bus Transport
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ✅ Important Information Row (Only for Paid Bookings) --}}
            @if($booking && $booking->payment_status === 'paid')
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Important Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="alert alert-info mb-0">
                                            <h6><i class="fas fa-clock me-2"></i>Pickup Instructions</h6>
                                            <small>
                                                • Be at the boarding point 10 minutes early<br>
                                                • Carry your student ID card<br>
                                                • Keep your booking receipt handy<br>
                                                • Check bus timings regularly
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="alert alert-warning mb-0">
                                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Contact Information</h6>
                                            <small>
                                                • Transport Office: +91-XXXXXXXXXX<br>
                                                • Emergency: +91-XXXXXXXXXX<br>
                                                • Email: transport@college.edu<br>
                                                • Office Hours: 9 AM - 5 PM
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="alert alert-success mb-0">
                                            <h6><i class="fas fa-shield-alt me-2"></i>Safety Guidelines</h6>
                                            <small>
                                                • Wear seat belts when available<br>
                                                • Follow driver's instructions<br>
                                                • Report any issues immediately<br>
                                                • Keep emergency contacts handy
                                            </small>
                                        </div>
                                    </div>
                                </div>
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
// ✅ Retry Payment Function
function retryPaymentForBooking(bookingId) {
    Swal.fire({
        title: 'Processing...',
        text: 'Preparing your payment...',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => Swal.showLoading()
    });

    fetch('{{ route("student.retry-payment") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ booking_id: bookingId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success === true) {
            Swal.close();
            initiateRazorpayPayment(data);
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    })
    .catch(error => {
        Swal.fire('Error', 'Something went wrong. Please try again.', 'error');
    });
}

// ✅ Razorpay Payment Initialization
function initiateRazorpayPayment(data) {
    const options = {
        key: data.razorpay_key,
        amount: data.amount * 100,
        currency: 'INR',
        name: '{{ config("app.name", "Transport System") }}',
        description: 'Bus Transport Fee Payment',
        order_id: data.order_id,
        handler: function (response) {
            verifyPayment(response, data.booking_id);
        },
        prefill: {
            name: data.student_name,
            email: data.student_email,
            contact: data.student_phone
        },
        theme: { color: '#696cff' },
        modal: {
            ondismiss: function() {
                Swal.fire({
                    icon: 'warning',
                    title: 'Payment Cancelled',
                    text: 'Payment was cancelled.',
                    confirmButtonText: 'OK'
                });
            }
        }
    };

    const rzp = new Razorpay(options);
    rzp.on('payment.failed', function (response) {
        Swal.fire({
            icon: 'error',
            title: 'Payment Failed',
            text: response.error.description || 'Payment failed. Please try again.',
            confirmButtonText: 'Try Again'
        });
    });
    
    rzp.open();
}

// ✅ Payment Verification
function verifyPayment(razorpayResponse, bookingId) {
    Swal.fire({
        title: 'Verifying Payment...',
        text: 'Please wait while we confirm your payment.',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => Swal.showLoading()
    });

    fetch('{{ route("student.payment.verify") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            razorpay_payment_id: razorpayResponse.razorpay_payment_id,
            razorpay_order_id: razorpayResponse.razorpay_order_id,
            razorpay_signature: razorpayResponse.razorpay_signature,
            booking_id: bookingId
        })
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            Swal.fire({
                icon: 'success',
                title: 'Payment Successful!',
                text: 'Your booking is confirmed.',
                confirmButtonText: 'Refresh Page'
            }).then(() => {
                window.location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Payment Verification Failed',
                text: result.message || 'Payment verification failed.',
                confirmButtonText: 'Contact Support'
            });
        }
    })
    .catch((error) => {
        console.error('Verification error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Verification Error',
            text: 'Network error during verification. Please contact support.',
            confirmButtonText: 'Contact Support'
        });
    });
}

// ✅ Download Receipt Function
// ✅ UPDATE THIS FUNCTION:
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

// ✅ Contact Support Function
function contactSupport() {
    Swal.fire({
        title: 'Contact Support',
        html: `
            <div class="text-start">
                <h6><i class="fas fa-headset me-2"></i>Get Help & Support</h6>
                <div class="alert alert-info mb-3">
                    <h6><i class="fas fa-phone me-2"></i>Transport Office</h6>
                    <p class="mb-1"><strong>Phone:</strong> +91-XXXXXXXXXX</p>
                    <p class="mb-1"><strong>Email:</strong> transport@college.edu</p>
                    <p class="mb-0"><strong>Office Hours:</strong> Mon-Fri, 9 AM - 5 PM</p>
                </div>
                <div class="alert alert-warning mb-0">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Emergency Contact</h6>
                    <p class="mb-0"><strong>Emergency:</strong> +91-XXXXXXXXXX</p>
                </div>
            </div>
        `,
        icon: 'question',
        confirmButtonText: 'Close',
        width: '450px'
    });
}
</script>
@endsection