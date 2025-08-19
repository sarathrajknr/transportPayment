@extends('layouts.admin.app')

@section('content')

@php
    // Clear old input manually if not from verify
    if (!session()->has('from_verification')) {
        session()->forget('_old_input');
    }
@endphp


<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
      <span class="text-muted fw-light">Dashboard / Transport Students /</span> Register
    </h4>
    <a href="{{ route('admin.transport-students.index') }}" class="btn btn-outline-secondary">
        ← Back</a>
  </div>
<div class="row justify-content-center align-items-center py-5">
  <div class="col-md-10">
    <div class="card shadow">
      <div class="card-body">
        <!-- Back to List button moved to top right -->
        <h4 class="mb-4 text-center">Register Transport Student</h4>

        {{-- Selected Student Details --}}
        <div class="card mb-4">
          <div class="card-body">
            <h5>Student Details</h5>
            @if($selectedStudent)
              <p><strong>Name:</strong> {{ $selectedStudent->name }}</p>
              <p><strong>Email:</strong> {{ $selectedStudent->email }}</p>
              <p><strong>Phone:</strong> {{ $selectedStudent->phone }}</p>
              <p><strong>Branch:</strong> {{ $selectedStudent->branch }}</p>
              <p><strong>Course:</strong> {{ $selectedStudent->course }}</p>
            @else
              <p class="text-danger">No student selected.</p>
            @endif
          </div>
        </div>

        {{-- Terms and Conditions --}}
        <div class="card mb-4">
          <div class="card-body" style="max-height: 300px; overflow-y: auto;">
            @if($terms)
                <h5>{{ $terms->title }}</h5>
                <p>{!! $terms->description !!}</p>
            @else
                No Terms & Conditions found for this course.
            @endif
          </div>
          <div class="card-footer">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="declarationCheck" {{ $previousData['terms_accepted'] ? 'checked' : '' }}>
                <label class="form-check-label" for="declarationCheck">
                    I have read and agree to the Terms and Conditions.
                </label>
            </div>
          </div>
        </div>

        <div id="transportBookingSection" style="display: {{ $previousData['terms_accepted'] ? 'block' : 'none' }};">
          <form id="transportBookingForm" method="POST" action="{{ route('admin.transport-students.verify') }}">
            @csrf
            <input type="hidden" name="student_id" value="{{ $selectedStudent->id ?? '' }}">

            <div class="mb-3">
              <label for="route" class="form-label">Select Route</label>
              <select name="route" id="route" class="form-select" required>
                <option value="">--Select Route--</option>
                @foreach($routes as $route)
                  <option value="{{ $route->id }}" {{ $previousData['route'] == $route->id ? 'selected' : '' }}>{{ $route->title }}</option>
                @endforeach
              </select>
            </div>

            <div id="seatAvailabilityMessage" class="mt-2"></div>


            <div class="mb-3">
              <label for="boarding_point" class="form-label">Select Boarding Point</label>
              <select name="boarding_point" id="boarding_point" class="form-select" required>
                <option value="">--Select Boarding Point--</option>
                @foreach($boardingPoints as $boardingPoint)
                  <option value="{{ $boardingPoint->id }}" {{ $previousData['boarding_point'] == $boardingPoint->id ? 'selected' : '' }}>{{ $boardingPoint->title }}</option>
                @endforeach
              </select>
            </div>

            <div class="mb-3">
              <label for="fee" class="form-label">Original Fee Amount</label>
              <input type="text" name="fee" id="fee" class="form-control" readonly value="{{ old('fee', $previousData['fee'] ?? '') }}">
            </div>
            <div class="mb-3">
              <label for="payment_status" class="form-label">Final Fee Amount</label>
              <input type="text" name="paid_fee" id="paid_fee" class="form-control" readonly value="{{ old('paid_fee', $previousData['paid_fee'] ?? '') }}">
            </div>
            <div class="mb-3">
              <label for="reduction_amount" class="form-label">Fee Reduction Amount (if any)</label>
              <input type="number" name="reduction_amount" id="reduction_amount" class="form-control" min="0" step="0.01" value="{{ old('reduction_amount', $previousData['reduction_amount'] ?? 0) }}">
            </div>
            <div class="mb-3" id="reasonReductionDiv" style="display: {{ $previousData['reduction_amount'] > 0 ? 'block' : 'none' }};">
              <label for="reason" class="form-label">Reason for Reduction</label>
              <textarea name="reason" id="reason" class="form-control" rows="3">{{ old('reason', $previousData['reason'] ?? '') }}</textarea>
            </div>
            

            <button type="submit" class="btn btn-primary waves-effect waves-light">Verify Details</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const boardingSelect = document.getElementById('boarding_point');
    const hiddenBoardingInput = document.getElementById('boarding_point_hidden');

    if (boardingSelect && hiddenBoardingInput) {
        boardingSelect.addEventListener('change', function () {
            hiddenBoardingInput.value = this.value;
        });
    }

    // Toggle booking form when terms checkbox is checked
    const declarationCheck = document.getElementById('declarationCheck');
    const transportBookingSection = document.getElementById('transportBookingSection');

    if (declarationCheck && transportBookingSection) {
        declarationCheck.addEventListener('change', function () {
            transportBookingSection.style.display = this.checked ? 'block' : 'none';
        });
    }

    // Dropdown and Fee logic
    const routeDropdown = document.getElementById('route');
    const boardingDropdown = document.getElementById('boarding_point');
    const feeField = document.getElementById('fee');

    routeDropdown.addEventListener('change', function () {
      const routeId = this.value;
      boardingDropdown.innerHTML = '<option value="">--Select Boarding Point--</option>';
      feeField.value = '';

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

              // If previous boarding point exists, select it
              const previousBoardingPoint = '{{ $previousData['boarding_point'] }}';
              if (previousBoardingPoint) {
                boardingDropdown.value = previousBoardingPoint;
                boardingDropdown.dispatchEvent(new Event('change'));
              }
            }
          })
          .catch(error => {
            console.error('Error fetching boarding points:', error);
          });
      }

      // Check seat availability when route is selected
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
            const seatMessageDiv = document.getElementById('seatAvailabilityMessage');
            seatMessageDiv.innerHTML = `<div class="${data.status === 'available' ? 'text-success' : 'text-danger'} fw-bold">${data.message}</div>`;
        })
        .catch(error => {
            console.error('Error checking seat availability:', error);
        });
}

    });

    boardingDropdown.addEventListener('change', function () {
      const pointId = this.value;
      feeField.value = '';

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

    // Calculate final fee when reduction changes
    const reductionField = document.getElementById('reduction_amount');
    const finalFeeField = document.getElementById('paid_fee');

    function updateFinalFee() {
      let fee = parseFloat(feeField.value.replace(/[^\d.]/g, '')) || 0;
      let reduction = parseFloat(reductionField.value) || 0;
      let finalFee = Math.max(0, fee - reduction);
      finalFeeField.value = '₹' + finalFee.toFixed(2);

      // Show/hide reason for reduction
      const reasonDiv = document.getElementById('reasonReductionDiv');
      if (reduction > 0) {
        reasonDiv.style.display = 'block';
      } else {
        reasonDiv.style.display = 'none';
      }
    }

    reductionField.addEventListener('input', updateFinalFee);
    feeField.addEventListener('input', updateFinalFee);

    // Trigger route change to load boarding points if a previous route is selected
    const previousRoute = '{{ $previousData['route'] }}';
    if (previousRoute) {
      routeDropdown.value = previousRoute;
      routeDropdown.dispatchEvent(new Event('change'));
    }
});
</script>
@endpush
@endsection