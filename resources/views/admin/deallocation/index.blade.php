@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold mb-4">Bus Deallocation</h4>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card">
    <div class="table-responsive text-nowrap">
      <table class="table">
        <thead class="table-light">
          <tr>
            <th>Student Name</th>
            <th>Route</th>
            <th>Boarding Point</th>
            <th>Assigned Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($students as $booking)
          <tr>
            <td>{{ $booking->student->name }}</td>
            <td>{{ $booking->route->title }}</td>
            <td>{{ $booking->boardingPoint->title }}</td>
            <td>{{ \Carbon\Carbon::parse($booking->assigned_date)->format('d M Y') }}</td>
            <td>
              <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deallocateModal{{ $booking->id }}">
                Deallocate
              </button>

              <!-- Modal -->
              <div class="modal fade" id="deallocateModal{{ $booking->id }}" tabindex="-1">
                <div class="modal-dialog">
                  <form method="POST" action="{{ route('admin.bus-deallocation.store') }}">
                    @csrf
                    <input type="hidden" name="student_id" value="{{ $booking->student_id }}">
                    <input type="hidden" name="route_id" value="{{ $booking->route_id }}">
                    <input type="hidden" name="boarding_point_id" value="{{ $booking->boarding_point_id }}">
                    <input type="hidden" name="from_date" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">

                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Deallocate Student</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <label for="reason">Reason for deallocation</label>
                        <select name="reason" class="form-select reason-select" onchange="toggleOtherReason(this, '{{ $booking->id }}')" required>
                          <option value="">Select Reason</option>
                          <option value="Cancelling Transport">Cancelling Transport</option>
                          <option value="Changing Boarding Point">Changing Boarding Point</option>
                          <option value="Shifting to Hostel">Shifting to Hostel</option>
                          <option value="Others">Others</option>
                        </select>
                        <div class="mt-3 d-none" id="otherReasonBox{{ $booking->id }}">
                          <label>Enter reason</label>
                          <input type="text" name="reason" class="form-control">
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
              <!-- End Modal -->

            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  function toggleOtherReason(selectElement, id) {
    const otherBox = document.getElementById('otherReasonBox' + id);
    if (selectElement.value === 'Others') {
      otherBox.classList.remove('d-none');
    } else {
      otherBox.classList.add('d-none');
      otherBox.querySelector('input').value = '';
    }
  }
</script>
@endsection
