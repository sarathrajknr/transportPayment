@extends('layouts.busmanager.app')

@section('content')
<div class="container mt-5">

    <h3>Assign Bus</h3>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($vehicles->count() > 0)
        <form method="POST" action="{{ route('admin.bus-booking-requests.assign-vehicle', $booking->id) }}">
            @csrf

            <div class="mb-3">
                <label for="vehicle_id" class="form-label">Select Vehicle</label>
                <select name="vehicle_id" id="vehicle_id" class="form-select" required>
                    <option value="">-- Select Vehicle --</option>
                    @foreach ($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}">
                            Bus No: {{ $vehicle->busNo }} 
                            (Vacancy: {{ $vehicle->capacity - $vehicle->bookings()->where('status','bus_assigned')->count() }})
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">Assign Bus</button>
        </form>
    @else
        <div class="alert alert-danger">
            All vehicles on this route are fully occupied!
        </div>
    @endif

</div>
@endsection
