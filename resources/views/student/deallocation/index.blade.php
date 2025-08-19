@extends('layouts.student.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold mb-4">Deallocation Request</h4>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($booking)
  <div class="card">
    <div class="card-body">
      <p><strong>Route:</strong> {{ $booking->route->title }}</p>
      <p><strong>Boarding Point:</strong> {{ $booking->boardingPoint->title }}</p>
      <p><strong>Assigned Date:</strong> {{ \Carbon\Carbon::parse($booking->assigned_date)->format('d M Y') }}</p>

      <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deallocateModal">
        Request Deallocation
      </button>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="deallocateModal" tabindex="-1">
    <div class="modal-dialog">
      <form method="POST" action="{{ route('student.deallocation.store') }}">
        @csrf
        <input type="hidden" name="route_id" value="{{ $booking->route_id }}">
        <input type="hidden" name="boarding_point_id" value="{{ $booking->boarding_point_id }}">
        <input type="hidden" name="from_date" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">

        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Reason for Deallocation</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <label for="reason">Reason</label>
            <select name="reason" class="form-select" onchange="toggleOtherReason(this)" required>
              <option value="">Select</option>
              <option value="Cancelling Transport">Cancelling Transport</option>
              <option value="Changing Boarding Point">Changing Boarding Point</option>
              <option value="Shifting to Hostel">Shifting to Hostel</option>
              <option value="Others">Others</option>
            </select>
            <div class="mt-3 d-none" id="otherReasonBox">
              <label>Enter Reason</label>
              <input type="text" name="reason" class="form-control">
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Submit Request</button>
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script>
    function toggleOtherReason(selectElement) {
      const otherBox = document.getElementById('otherReasonBox');
      if (selectElement.value === 'Others') {
        otherBox.classList.remove('d-none');
      } else {
        otherBox.classList.add('d-none');
        otherBox.querySelector('input').value = '';
      }
    }
  </script>

  @else
    <div class="alert alert-info">You have no assigned bus at the moment.</div>
  @endif

</div>
@endsection
