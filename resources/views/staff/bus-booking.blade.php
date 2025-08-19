@extends('layouts.staff.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold mb-4">Staff Bus Booking</h4>

    <div class="d-flex justify-content-center">
    <div class="card mb-4" style="min-width: 500px; max-width: 600px; width: 100%;">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

            <form action="{{ route('staff.bus.booking.store') }}" method="POST" id="busBookingForm">
                @csrf

                <div class="mb-3">
                    <label for="route_id" class="form-label">Select Bus Route</label>
                    <select name="route_id" id="route_id" class="form-select" required>
                        <option value="">-- Choose Route --</option>
                        @foreach($routes as $route)
                            <option value="{{ $route->id }}">{{ $route->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="boarding_point_id" class="form-label">Select Boarding Point</label>
                    <select name="boarding_point_id" id="boarding_point_id" class="form-select" required>
                        <option value="">-- Choose Boarding Point --</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Total Fee</label>
                    <input type="text" class="form-control" id="total_amount" >
                    <input type="hidden" name="fee" id="fee" value="">

                </div>

                <button type="submit" class="btn btn-primary w-100">Book Now</button>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const routeSelect = document.getElementById('route_id');
        const boardingPointSelect = document.getElementById('boarding_point_id');
        const totalAmountInput = document.getElementById('total_amount');

        routeSelect.addEventListener('change', function () {
            const routeId = this.value;

            // Reset fields
            boardingPointSelect.innerHTML = '<option value="">-- Choose Boarding Point --</option>';
            totalAmountInput.value = '';

            if (routeId) {
                fetch(`/staff/get-boarding-points/${routeId}`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(point => {
                            const option = document.createElement('option');
                            option.value = point.id;
                            option.text = point.title;
                            boardingPointSelect.appendChild(option);
                        });
                    });
            }
        });

        boardingPointSelect.addEventListener('change', function () {
            const boardingPointId = this.value;

            if (boardingPointId) {
                fetch(`/staff/get-fee-group/${boardingPointId}`)
                    .then(response => response.json())
                    .then(data => {
                        totalAmountInput.value = data.total_amount;
                        document.getElementById('fee').value = data.total_amount;
                    });
            } else {
                totalAmountInput.value = '';
            }
        });
    });
</script>
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: '{{ session("success") }}',
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif

@endsection
