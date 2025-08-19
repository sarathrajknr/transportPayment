@extends('layouts.admin.app')

@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="mb-0">
        <span class="text-muted fw-light">Dashboard / Transport Students /</span> Details
      </h4>
      <a href="{{ route('admin.transport-students.index') }}" class="btn btn-outline-secondary">
        ← Back
      </a>
    </div>
    @if(session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    {{-- Student Details Card --}}
    <div class="card">
      <h5 class="card-header">Student Details</h5>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered mb-0">
            <tr>
              <td>Name</td>
              <td>{{ $student->name }}</td>
            </tr>
            <tr>
              <td>Admission No</td>
              <td>{{ $student->admission_no ?? '-' }}</td>
            </tr>
            <tr>
              <td>Email</td>
              <td>{{ $student->email }}</td>
            </tr>
            <tr>
              <td>Phone</td>
              <td>{{ $student->phone ?? '-' }}</td>
            </tr>
            <tr>
              <td>Address</td>
              <td>{{ $student->address ?? '-' }}</td>
            </tr>
            <tr>
              <td>Branch</td>
              <td>{{ $student->branch }}</td>
            </tr>
            <tr>
              <td>Course</td>
              <td>{{ $student->course ?? '-' }}</td>
            </tr>
          </table>
        </div>
        {{-- Register Button --}}
        @if(!$student->busBookingRequest)
          <div class="mt-3 d-flex justify-content-end">
            <button class="btn btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#registerModal">Register</button>
          </div>
        @endif
      </div>
    </div>

    {{-- Booking Details --}}
    @if($student->busBookingRequest)
      <div class="card mt-3">
        <h5 class="card-header d-flex justify-content-between align-items-center">
  <span>Booking Details</span>
  @php
    $bookingRequest = $student->busBookingRequest;
    $paymentStatus = $bookingRequest->payment_status;
    
    // Check if there's a refund given
    $hasRefund = false;
    if($bookingRequest->payment_id) {
      $payment = \App\Models\Payment::find($bookingRequest->payment_id);
      $hasRefund = $payment && ($payment->refund_status === 'refunded' || $paymentStatus === 'refunded');
    }
  @endphp
  
  @if($hasRefund || $paymentStatus === 'refunded')
    <span class="badge bg-info">Refunded</span>
  @elseif($paymentStatus === 'paid')
    <span class="badge bg-success">Paid</span>
  @else
    <span class="badge bg-warning text-dark">Unpaid</span>
  @endif
</h5>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered mb-0">
              <tr>
                <td>Route</td>
                <td>{{ $student->busBookingRequest->route->title ?? '-' }}</td>
              </tr>
              <tr>
                <td>Boarding Point</td>
                <td>{{ $student->busBookingRequest->boardingPoint->title ?? '-' }}</td>
              </tr>
              <tr>
                <td>Fee</td>
                <td>₹{{ number_format($student->busBookingRequest->fee, 2) }}</td>
              </tr>
              <tr>
                <td>Paid Fee</td>
                <td>₹{{ number_format($student->busBookingRequest->paid_fee, 2) }}</td>
              </tr>
              <tr>
                <td>Reduction</td>
                <td>₹{{ number_format($student->busBookingRequest->feeReduction->reduction_amount ?? 0, 2) }}</td>
              </tr>
              <tr>
                <td>Reason for Reduction</td>
                <td>{{ $student->busBookingRequest->feeReduction->reason ?? '-' }}</td>
              </tr>
              <tr>
                <td>Payment Status</td>
                <td>{{ ucfirst($student->busBookingRequest->payment_status) }}</td>
              </tr>
            </table>
          </div>
          {{-- Assign Bus Button --}}
          @if($student->busBookingRequest->payment_status === 'paid' && !$student->busBookingRequest->vehicle)
            <div class="mt-3 d-flex justify-content-end">
              <button class="btn btn-info ms-2" data-bs-toggle="modal" data-bs-target="#assignBusModal">Assign Bus</button>
            </div>
          @endif
        </div>
      </div>

      {{-- Vehicle Details --}}
      @if($student->busBookingRequest->vehicle)
        <div class="card mt-3">
          <h5 class="card-header d-flex justify-content-between align-items-center">
            <span>Vehicle Details</span>
            @if($student->busBookingRequest->payment_status === 'paid')
              <span class="badge bg-info">Assigned Bus No: {{ $student->busBookingRequest->vehicle->busNo ?? '-' }}</span>
            @endif
          </h5>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered mb-0">
                <tr>
                  <td>Bus No</td>
                  <td>{{ $student->busBookingRequest->vehicle->busNo ?? $student->busBookingRequest->vehicle->registrationNo ?? '-' }}</td>
                </tr>
                <tr>
                  <td>Driver Name</td>
                  <td>{{ $student->busBookingRequest->vehicle->driver_name ?? '-' }}</td>
                </tr>
                <tr>
                  <td>Driver Phone</td>
                  <td>{{ $student->busBookingRequest->vehicle->driver_phone_number ?? '-' }}</td>
                </tr>
                <tr>
                  <td>Vehicle Status</td>
                  <td>{{ $student->busBookingRequest->vehicle->status ?? '-' }}</td>
                </tr>
              </table>
            </div>
          </div>
        </div>
      @endif
    @else
      <p class="mt-3 text-center fw-bold text-danger">No transport booking found for this student.</p>
    @endif
  </div>
</div>

<!-- Register Modal -->
<!-- Register Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="registerModalLabel">Register Transport Student</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        {{-- Student Details --}}
        <div class="card mb-4">
          <div class="card-body">
            <h5>Student Details</h5>
            <p><strong>Name:</strong> {{ $student->name }}</p>
            <p><strong>Email:</strong> {{ $student->email }}</p>
            <p><strong>Phone:</strong> {{ $student->phone }}</p>
            <p><strong>Branch:</strong> {{ $student->branch }}</p>
            <p><strong>Course:</strong> {{ $student->course }}</p>
          </div>
        </div>
        {{-- Terms and Conditions --}}
        {{-- <div class="card mb-4">
          <div class="card-body" style="max-height: 300px; overflow-y: auto;">
            @php
              $terms = App\Models\TermAndCondition::where('course', $student->course)->first();
            @endphp
            @if($terms)
                <h5>{{ $terms->title }}</h5>
                <p>{!! $terms->description !!}</p>
            @else
                No Terms & Conditions found for this course.
            @endif
          </div>
          <div class="card-footer">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="declarationCheckModal">
                <label class="form-check-label" for="declarationCheckModal">
                    I have read and agree to the Terms and Conditions.
                </label>
            </div>
          </div>
        </div> --}}
        {{-- <div id="transportBookingSectionModal" style="display: none;"> --}}
          <div id="transportBookingSectionModal">
          <form id="transportBookingFormModal" method="POST" action="{{ route('admin.transport-students.verify') }}">
            @csrf
            <input type="hidden" name="student_id" value="{{ $student->id }}">
            <div class="mb-3">
              <label for="routeModal" class="form-label">Select Route</label>
              <select name="route" id="routeModal" class="form-select" required>
                <option value="">--Select Route--</option>
                @foreach(App\Models\BusRoute::all() as $route)
                  <option value="{{ $route->id }}">{{ $route->title }}</option>
                @endforeach
              </select>
            </div>
            <div id="seatAvailabilityMessageModal" class="mt-2"></div>
            <div class="mb-3">
              <label for="boarding_pointModal" class="form-label">Select Boarding Point</label>
              <select name="boarding_point" id="boarding_pointModal" class="form-select" required>
                <option value="">--Select Boarding Point--</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="feeModal" class="form-label">Original Fee Amount</label>
              <input type="text" name="fee" id="feeModal" class="form-control" readonly>
            </div>
            <div class="mb-3">
              <label for="paid_feeModal" class="form-label">Final Fee Amount</label>
              <input type="text" name="paid_fee" id="paid_feeModal" class="form-control" readonly>
            </div>
            <div class="mb-3">
              <label for="reduction_amountModal" class="form-label">Fee Reduction Amount (if any)</label>
              <input type="number" name="reduction_amount" id="reduction_amountModal" class="form-control" min="0" step="0.01">
            </div>
            <div class="mb-3" id="reasonReductionDivModal" style="display: none;">
              <label for="reasonModal" class="form-label">Reason for Reduction</label>
              <textarea name="reason" id="reasonModal" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary waves-effect waves-light">Verify Details</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Assign Bus Modal -->
@if($student->busBookingRequest && $student->busBookingRequest->payment_status === 'paid' && !$student->busBookingRequest->vehicle)
<div class="modal fade" id="assignBusModal" tabindex="-1" aria-labelledby="assignBusModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="assignBusModalLabel">Assign Bus</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{ route('admin.bus-booking-requests.assign-vehicle', $student->busBookingRequest->id) }}">
          @csrf
          <div class="mb-3">
            <label for="vehicle_id" class="form-label">Select Vehicle</label>
            <select name="vehicle_id" id="vehicle_id" class="form-select" required>
              <option value="">-- Select Vehicle --</option>
              @foreach(App\Models\Vehicle::where('route_id', $student->busBookingRequest->route_id)->get() as $vehicle)
                <option value="{{ $vehicle->id }}">
                  Bus No: {{ $vehicle->busNo }} (Vacancy: {{ $vehicle->capacity - $vehicle->bookings()->where('status','bus_assigned')->count() }})
                </option>
              @endforeach
            </select>
          </div>
          <button type="submit" class="btn btn-success">Assign Bus</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Terms and conditions toggle
    // const declarationCheckModal = document.getElementById('declarationCheckModal');
    // const transportBookingSectionModal = document.getElementById('transportBookingSectionModal');
    // if (declarationCheckModal && transportBookingSectionModal) {
    //     declarationCheckModal.addEventListener('change', function () {
    //         transportBookingSectionModal.style.display = this.checked ? 'block' : 'none';
    //     });
    // }

    // Dynamic dropdowns and fee logic
    const routeDropdown = document.getElementById('routeModal');
    const boardingDropdown = document.getElementById('boarding_pointModal');
    const feeField = document.getElementById('feeModal');
    const finalFeeField = document.getElementById('paid_feeModal');
    const reductionField = document.getElementById('reduction_amountModal');
    const reasonDiv = document.getElementById('reasonReductionDivModal');

    routeDropdown.addEventListener('change', function () {
      const routeId = this.value;
      boardingDropdown.innerHTML = '<option value=\"\">--Select Boarding Point--</option>';
      feeField.value = '';
      finalFeeField.value = '';
      if (routeId) {
        fetch(`/admin/get-boarding-points/${routeId}`)
          .then(response => response.json())
          .then(data => {
            if (Array.isArray(data)) {
              data.forEach(point => {
                const opt = document.createElement('option');
                opt.value = point.id;
                opt.text = point.title;
                boardingDropdown.appendChild(opt);
              });
            }
          })
          .catch(error => {
            console.error('Error fetching boarding points:', error);
          });
      }
      // Check seat availability
      if (routeId) {
        fetch(`/admin/check-seat-availability/${routeId}`)
          .then(response => {
            if (response.headers.get('content-type').includes('application/json')) {
              return response.json();
            } else {
              throw new Error('Not JSON');
            }
          })
          .then(data => {
            const seatMessageDiv = document.getElementById('seatAvailabilityMessageModal');
            seatMessageDiv.innerHTML = `<div class=\"${data.status === 'available' ? 'text-success' : 'text-danger'} fw-bold\">${data.message}</div>`;
          })
          .catch(error => {
            console.error('Error checking seat availability:', error);
          });
      }
    });

    boardingDropdown.addEventListener('change', function () {
      const pointId = this.value;
      feeField.value = '';
      finalFeeField.value = '';
      if (pointId) {
        fetch(`/admin/get-fee-group/${pointId}`)
          .then(response => response.json())
          .then(data => {
            if (data.fee) {
              feeField.value = data.fee;
              updateFinalFee();
            }
          })
          .catch(error => {
            console.error('Error fetching fee:', error);
          });
      }
    });

    function updateFinalFee() {
      let fee = parseFloat(feeField.value.replace(/[^\d.]/g, '')) || 0;
      let reduction = parseFloat(reductionField.value) || 0;
      let finalFee = Math.max(0, fee - reduction);
      finalFeeField.value = '₹' + finalFee.toFixed(2);
      if (reduction > 0) {
        reasonDiv.style.display = 'block';
      } else {
        reasonDiv.style.display = 'none';
      }
    }
    reductionField.addEventListener('input', updateFinalFee);
    feeField.addEventListener('input', updateFinalFee);
});
</script>
@endpush
@endsection