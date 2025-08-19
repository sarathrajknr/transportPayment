@extends('layouts.student.app')

@section('content')

<div class="row justify-content-center align-items-center py-5">
    <div class="col-md-10">
        <div class="card shadow">
            <div class="card-body">
                <h4 class="mb-4 text-center">Book Your Bus</h4>

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                {{-- filepath: resources/views/student/bus-booking.blade.php --}}
{{-- Add this AFTER the @if(session('error')) section and BEFORE the terms card --}}

@if($booking)
    @if($booking->payment_status === 'unpaid')
        <div class="alert alert-warning mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5><i class="fas fa-exclamation-triangle"></i> Existing Unpaid Booking</h5>
                    <p class="mb-0">You have a booking that needs payment completion.</p>
                    <small class="text-muted">
                        Route: {{ $booking->route->title ?? 'N/A' }} | 
                        Boarding Point: {{ $booking->boardingPoint->title ?? 'N/A' }}
                    </small>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-warning" onclick="retryPaymentForBooking({{ $booking->id }})">
                        <i class="fas fa-credit-card me-2"></i>
                        Complete Payment ₹{{ number_format($booking->fee, 2) }}
                    </button>
                </div>
            </div>
        </div>
    @elseif($booking->payment_status === 'paid')
        <div class="alert alert-success mb-4">
            <h5><i class="fas fa-check-circle"></i> You Already Have a Confirmed Booking</h5>
            <p class="mb-0">You cannot book another bus. Only one booking per student is allowed.</p>
            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-primary mt-2">
                <i class="fas fa-arrow-left me-2"></i>
                Go to Dashboard
            </a>
        </div>
    @endif
@endif

                <div class="card">
                    <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                        @if($terms)
                            <h5>{{ $terms->title }}</h5>
                            <p>{!! $terms->description !!}</p>
                        @else
                            No Terms & Conditions found for your course.
                        @endif
                    </div>
                    <div class="card-footer">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="declarationCheck">
                            <label class="form-check-label" for="declarationCheck">
                                I have read and agree to the Terms and Conditions.
                            </label>
                        </div>
                    </div>
                </div>

                <div id="busBookingSection" style="display: none;">
                    <form id="busBookingForm">
                        @csrf

                        <div class="mb-3">
                            <label for="route" class="form-label">Select Route</label>
                            <select name="route" id="route" class="form-select" required>
                                <option value="">--Select Route--</option>
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}">{{ $route->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="boarding_point" class="form-label">Select Boarding Point</label>
                            <select name="boarding_point" id="boarding_point" class="form-select" required>
                                <option value="">--Select Boarding Point--</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="fee" class="form-label">Total Amount</label>
                            <input type="text" name="fee" id="fee" class="form-control" readonly>
                            {{-- ✅ Hidden field for numeric fee value --}}
                            <input type="hidden" name="numeric_fee" id="numeric_fee">
                        </div>

                        {{-- ✅ Show availability status --}}
                        <div id="availabilityStatus" class="mb-3" style="display: none;">
                            <div class="alert alert-info" id="availabilityMessage"></div>
                        </div>

                        <button type="button" id="payNowBtn" class="btn btn-primary w-100">
                            <i class="fas fa-credit-card me-2"></i> Pay Now
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
{{-- ✅ Add Razorpay SDK --}}
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let declarationCheckbox = document.getElementById('declarationCheck');
    let busBookingSection = document.getElementById('busBookingSection');

    if (declarationCheckbox && busBookingSection) {
        declarationCheckbox.addEventListener('change', function() {
            busBookingSection.style.display = this.checked ? 'block' : 'none';
        });
    }

    // Load boarding points on route change
    document.getElementById('route').addEventListener('change', function () {
        let routeId = this.value;
        let boardingPointDropdown = document.getElementById('boarding_point');
        let feeField = document.getElementById('fee');
        let numericFeeField = document.getElementById('numeric_fee');
        let availabilityStatus = document.getElementById('availabilityStatus');

        boardingPointDropdown.innerHTML = '<option value="">--Select Boarding Point--</option>';
        feeField.value = '';
        numericFeeField.value = '';
        availabilityStatus.style.display = 'none';

        if (routeId) {
            // ✅ Check route availability first
            checkRouteAvailability(routeId);
            
            fetch(`/student/get-boarding-points/${routeId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(point => {
                        let opt = document.createElement('option');
                        opt.value = point.id;
                        opt.text = point.title;
                        boardingPointDropdown.appendChild(opt);
                    });
                })
                .catch(error => {
                    console.error('Error loading boarding points:', error);
                });
        }
    });

    // Load fee on boarding point change
    document.getElementById('boarding_point').addEventListener('change', function () {
        let pointId = this.value;
        let feeField = document.getElementById('fee');
        let numericFeeField = document.getElementById('numeric_fee');
        
        feeField.value = '';
        numericFeeField.value = '';

        if (pointId) {
            fetch(`/student/get-fee-group/${pointId}`)
                .then(response => response.json())
                .then(data => {
                    let feeAmount = parseFloat(data.fee);
                    feeField.value = '₹' + feeAmount.toFixed(2);
                    numericFeeField.value = feeAmount; // ✅ Store numeric value
                })
                .catch(error => {
                    console.error('Error loading fee:', error);
                });
        }
    });

    // ✅ Check route availability function
    function checkRouteAvailability(routeId) {
        fetch(`/student/check-vehicle-availability/${routeId}`)
            .then(response => response.json())
            .then(data => {
                let availabilityStatus = document.getElementById('availabilityStatus');
                let availabilityMessage = document.getElementById('availabilityMessage');
                let payButton = document.getElementById('payNowBtn');
                
                if (data.vacancy) {
                    availabilityMessage.textContent = `✅ Available! ${data.available_seats || ''} seats remaining`;
                    availabilityMessage.className = 'alert alert-success';
                    payButton.disabled = false;
                } else {
                    availabilityMessage.textContent = `❌ ${data.message || 'No seats available'}`;
                    availabilityMessage.className = 'alert alert-danger';
                    payButton.disabled = true;
                }
                availabilityStatus.style.display = 'block';
            })
            .catch(error => {
                console.error('Error checking availability:', error);
            });
    }

    // ✅ Enhanced Pay Now button logic with Razorpay integration
    document.getElementById('payNowBtn').addEventListener('click', function () {
        let routeId = document.getElementById('route').value;
        let boardingPointId = document.getElementById('boarding_point').value;
        let fee = document.getElementById('numeric_fee').value; // ✅ Use numeric fee

        // Validation
        if (!routeId || !boardingPointId || !fee) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Please select route, boarding point and check fee.'
            });
            return;
        }

        // Show loading
        Swal.fire({
            title: 'Processing...',
            text: 'Please wait while we prepare your payment.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // STEP 1 → Check existing booking
        fetch(`{{ route('student.check-existing-booking') }}`)
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Booking Exists',
                        text: data.message,
                    });
                    return;
                } 
                
                // STEP 2 → Check vehicle availability
                fetch(`/student/check-vehicle-availability/${routeId}`)
                    .then(response => response.json())
                    .then(vehicleData => {
                        if (!vehicleData.vacancy) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Bus Full!',
                                text: vehicleData.message || 'No seats available on this route.',
                            });
                            return;
                        }
                        
                        // STEP 3 → Process Razorpay payment
                        processRazorpayPayment(routeId, boardingPointId, fee);
                    })
                    .catch(() => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Could not check vehicle availability.'
                        });
                    });
            })
            .catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Could not check existing booking.'
                });
            });
    });

    // ✅ Process Razorpay payment
    function processRazorpayPayment(routeId, boardingPointId, fee) {
        let payload = {
            route_id: routeId,
            boarding_point_id: boardingPointId,
            fee: fee,
            _token: '{{ csrf_token() }}'
        };

        // Create booking and get Razorpay order
        fetch(`{{ route('student.payment.process') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(result => {
            if (result.success && result.razorpay_order) {
                // Close loading dialog
                Swal.close();
                
                // Initialize Razorpay payment
                const options = {
                    key: result.razorpay_key,
                    amount: result.amount * 100, // Amount in paise
                    currency: 'INR',
                    name: '{{ config("app.name", "Transport System") }}',
                    description: 'Bus Transport Fee Payment',
                    order_id: result.order_id,
                    handler: function (response) {
                        // Payment successful - verify on server
                        verifyPayment(response, result.booking_id);
                    },
                    prefill: {
                        name: result.student_name,
                        email: result.student_email,
                        contact: result.student_phone
                    },
                    theme: {
                        color: '#696cff'
                    },
                    modal: {
                        ondismiss: function() {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Payment Cancelled',
                                text: 'Your payment was cancelled. Your booking is saved but payment is pending.',
                                confirmButtonText: 'Go to Dashboard'
                            }).then(() => {
                                window.location.href = "{{ route('student.dashboard') }}";
                            });
                        }
                    }
                };

                const rzp = new Razorpay(options);
                rzp.on('payment.failed', function (response) {
                    // Handle payment failure
                    handlePaymentFailure(response, result.booking_id);
                });
                
                rzp.open();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Payment Initialization Failed',
                    text: result.message || 'Could not initiate payment. Please try again.'
                });
            }
        })
        .catch(() => {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred while processing payment.'
            });
        });
    }

    // ✅ Verify payment on server
function verifyPayment(razorpayResponse, bookingId) {
    // Show verification loading
    Swal.fire({
        title: 'Verifying Payment...',
        text: 'Please wait while we confirm your payment.',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    fetch(`{{ route('student.payment.verify') }}`, {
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
            let message = result.webhook_processed 
                ? 'Payment successful! Your booking is confirmed (processed automatically).'
                : 'Payment successful! Your booking is confirmed.';
                
            Swal.fire({
                icon: 'success',
                title: 'Payment Successful!',
                text: message,
                confirmButtonText: 'Go to Dashboard'
            }).then(() => {
                window.location.href = "{{ route('student.dashboard') }}";
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Payment Verification Failed',
                text: result.message || 'Payment verification failed. Please contact support.',
                confirmButtonText: 'Contact Support'
            });
        }
    })
    .catch((error) => {
        console.error('Verification error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Verification Error',
            text: 'Payment verification failed due to network error. Please contact support.',
            confirmButtonText: 'Contact Support'
        });
    });
}

    // ✅ Handle payment failure
    // Update the handlePaymentFailure function

function handlePaymentFailure(response, bookingId) {
    console.error('Payment failed:', response.error);
    
    // Extract payment ID if available
    let paymentId = null;
    if (response.error && response.error.metadata && response.error.metadata.payment_id) {
        paymentId = response.error.metadata.payment_id;
    }
    
    // Log failure on server with payment ID
    fetch(`{{ route('student.payment.failure') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            booking_id: bookingId,
            error_code: response.error.code,
            error_description: response.error.description,
            razorpay_payment_id: paymentId, // ✅ Include payment ID if available
            razorpay_order_id: response.error.metadata?.order_id || null
        })
    });
    
    Swal.fire({
        icon: 'error',
        title: 'Payment Failed',
        text: response.error.description || 'Your payment could not be processed. Please try again.',
        confirmButtonText: 'Try Again'
    });
}

// Update your booking form submission
function submitBookingForm() {
    const formData = new FormData(document.getElementById('transportBookingForm'));
    
    fetch('{{ route("student.payment.process") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success === 'retry_payment') {
            // ✅ Show retry payment option
            Swal.fire({
                title: 'Existing Unpaid Booking Found',
                text: data.message,
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Pay Now',
                cancelButtonText: 'Cancel',
                html: `
                    <p>${data.message}</p>
                    <div class="mt-3">
                        <strong>Booking Details:</strong><br>
                        Amount: ₹${data.existing_booking.fee}<br>
                        Status: ${data.existing_booking.status}
                    </div>
                `
            }).then((result) => {
                if (result.isConfirmed) {
                    // ✅ Proceed with retry payment
                    retryPaymentForBooking(data.existing_booking_id);
                }
            });
            
        } else if (data.success === true) {
            // ✅ New booking created, proceed with payment
            initiateRazorpayPayment(data);
            
        } else {
            // ✅ Show error
            Swal.fire('Error', data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'Something went wrong. Please try again.', 'error');
    });
}

// ✅ New function for retry payment
function retryPaymentForBooking(bookingId) {
    fetch('{{ route("student.retry-payment") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            booking_id: bookingId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success === true) {
            initiateRazorpayPayment(data);
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    });
}
});
</script>
@endsection