@extends('layouts.passissuer.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Create Daily Pass</h2>

    {{-- Display Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('passissuer.dailypass.store') }}">
        @csrf

        <div class="mb-3">
            <label for="passenger_name" class="form-label">Passenger Name</label>
            <input type="text" name="passenger_name" id="passenger_name" class="form-control" value="{{ old('passenger_name') }}" required>
        </div>

        <div class="mb-3">
            <label for="phone_number" class="form-label">Phone Number</label>
            <input type="text" name="phone_number" id="phone_number" class="form-control" value="{{ old('phone_number') }}" required>
        </div>

        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" name="date" id="date" class="form-control" value="{{ old('date') }}" required>
        </div>

        <div class="mb-3">
            <label for="vehicle_id" class="form-label">Vehicle</label>
            <select name="vehicle_id" id="vehicle_id" class="form-select" required>
                <option value="">Select Vehicle</option>
                @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                        {{ $vehicle->registrationNo }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="route_id" class="form-label">Bus Route</label>
            <select name="route_id" id="route_id" class="form-select">
                <option value="">Select Route</option>
                @foreach($routes as $route)
                    <option value="{{ $route->id }}" {{ old('route_id') == $route->id ? 'selected' : '' }}>
                        {{ $route->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="destination" class="form-label">Destination</label>
            <input type="text" name="destination" id="destination" class="form-control" value="{{ old('destination') }}" required>
        </div>

        <div class="mb-3">
            <label for="remarks" class="form-label">Remarks</label>
            <input type="text" name="remarks" id="remarks" class="form-control" value="{{ old('remarks') }}" required>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success">Create Daily Pass</button>
            <a href="{{ route('passissuer.dailypass.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>
@endsection
