@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
      <span class="text-muted fw-light">Dashboard / Transport Students /</span> Verify
    </h4>
    <a href="{{ route('admin.transport-students.index') }}" class="btn btn-outline-secondary">
        ← Back</a>
  </div>
<div class="row justify-content-center align-items-center py-5">
  <div class="col-md-8">
    <div class="card shadow">
      <div class="card-body">
        <!-- Back to List button moved to top right -->
        <h4 class="mb-4 text-center">Verify Transport Details of {{ $selectedStudent->name}}</h4>

        <div class="card mb-4">
          
          <div class="card-body">
            <h5>Student Details</h5>
            <p><strong>Name:</strong> {{ $selectedStudent->name  }}</p>
            <p><strong>Email:</strong> {{ $selectedStudent->email }}</p>
            <p><strong>Phone:</strong> {{ $selectedStudent->phone }}</p>
            <p><strong>Branch:</strong> {{ $selectedStudent->branch }}</p>
            <p><strong>Course:</strong> {{ $selectedStudent->course }}</p>
          </div>
        </div>

        <div class="card mb-4">
          <div class="card-body">
            <h5>Booking Details</h5>
            <p><strong>Route:</strong> {{ $route->title ?? '-' }}</p>
            <p><strong>Boarding Point:</strong> {{ $boardingPoint->title ?? '-' }}</p>
            <p><strong>Original Fee:</strong> ₹{{ number_format($fee ?? 0, 2) }}</p>
            <p><strong>Fee Reduction:</strong> ₹{{ number_format($reduction_amount ?? 0, 2) }}</p>
            @if(!empty($reduction_amount) && $reduction_amount > 0)
              <p><strong>Reason for Reduction:</strong> {{ $reason ?? '-' }}</p>
            @endif
            <p><strong>Final Fee:</strong> ₹{{ number_format($paid_fee ?? $fee, 2) }}</p>
          </div>
        </div>

        @if($errors->any())
          <div class="alert alert-danger">
            <ul>
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        <form method="POST" action="{{ route('admin.transport-students.store') }}">
  @csrf
  <input type="hidden" name="student_id" value="{{ $selectedStudent->id ?? '' }}">
  <input type="hidden" name="route" value="{{ $route->id ?? '' }}">
  <input type="hidden" name="boarding_point" value="{{ $boardingPoint->id ?? '' }}">
  <input type="hidden" name="fee" value="{{ $fee ?? 0 }}">
  <input type="hidden" name="reduction_amount" value="{{ $reduction_amount ?? 0 }}">
  <input type="hidden" name="reason" value="{{ $reason ?? '' }}">
  <input type="hidden" name="final_fee" value="{{ $paid_fee ?? ($fee - $reduction_amount) }}">
  <div class="mb-3">
    <label for="type" class="form-label">Choose Payment Type:</label>
      <select name="type" id="payment_type" class="form-select" required>
      <option value="online">Online</option>
      <option value="offline">Offline</option>
    </select>
  </div>
  <div class="mb-3" id="offline_options" style="display: none;">
    <label class="form-check-label">
        <input type="checkbox" name="mark_received" class="form-check-input">
        Mark offline payment as received
    </label>
 </div>
  <button type="submit" class="btn btn-primary waves-effect waves-light" id="payBtn">Confirm & Pay</button>
</form>
          <div class="mt-3">
            {{-- <a href="{{route('admin.transport-students.create', $selectedStudent->id)}}" class="btn btn-secondary w-100 mt-2">Go Back & Edit</a> --}}
            <a href="{{ route('admin.transport-students.create', $selectedStudent->id) }}" 
              class="btn btn-secondary waves-effect waves-light">Go Back & Edit</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const paymentType = document.getElementById('payment_type');
    const offlineOptions = document.getElementById('offline_options');
    const payBtn = document.getElementById('payBtn');
    const form = payBtn.closest('form');

    function toggleOfflineOptions() {
        if (paymentType.value === 'offline') {
            offlineOptions.style.display = 'block';
        } else {
            offlineOptions.style.display = 'none';
        }
    }
    paymentType.addEventListener('change', toggleOfflineOptions);
    toggleOfflineOptions();

    form.addEventListener('submit', function(e) {
        if (paymentType.value === 'offline') {
            // Allow normal form submit for offline
            return;
        }
        e.preventDefault();
        // Prepare form data
        const formData = new FormData(form);
        fetch(`{{ route('admin.transport-students.store') }}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(async res => {
            if (res.headers.get('content-type')?.includes('application/json')) {
                return res.json();
            } else {
                const text = await res.text();
                alert('Unexpected server response.');
                throw new Error(text);
            }
        })
        .then(data => {
            if (data.success) {
                const options = {
                    key: data.key,
                    amount: data.amount * 100,
                    currency: 'INR',
                    name: 'Transport Payment',
                    description: 'Fee Payment',
                    order_id: data.order_id,
                    // Add these options to ensure UPI is available
                    prefill: {
                        name: '{{ $selectedStudent->name ?? "Student" }}',
                        email: '{{ $selectedStudent->email ?? "" }}',
                        contact: '{{ $selectedStudent->phone ?? "" }}'
                    },
    
                    handler: function (response) {
                        // Send payment success to backend
                        fetch(`{{ route('admin.razorpay.payment.success') }}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_signature: response.razorpay_signature
                            })
                        })
                        .then(res => {
                            if (res.redirected) {
                                window.location.href = res.url;
                                return;
                            }
                            return res.json();
                        })
                        .then(data => {
                            if (!data) return; // already redirected
                            if (data && data.success && data.redirect_url) {
                                window.location.href = data.redirect_url;
                            } else if (data && data.success) {
                                alert('Payment successful!');
                            } else if (data) {
                                alert('Payment verification failed.');
                            }
                        })
                        .catch(err => {
                            alert('Payment verification failed.');
                            console.error(err);
                        });
                    },
                    theme: { color: '#3399cc' }
                };
                const rzp = new Razorpay(options);
                rzp.open();
            } else {
                alert(data.message || 'Failed to create Razorpay order.');
            }
        })
        .catch(err => {
            alert('Payment initiation failed.');
            console.error(err);
        });
    });
});
</script>
@endpush

@endsection
