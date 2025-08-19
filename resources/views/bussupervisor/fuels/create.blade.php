@extends('layouts.supervisor.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">Add Fuel Log</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('bussupervisor.fuels.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" value="{{ old('date') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Vehicle</label>
                    <select name="vehicle_id" class="form-select" required>
                        <option value="">Select Vehicle</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->type }} - {{ $vehicle->busNo }} ({{ $vehicle->registrationNo }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fuel Type</label>
                    <select name="fuelType" class="form-select" required>
                        <option value="Diesel" {{ old('fuelType') == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                        <option value="Petrol" {{ old('fuelType') == 'Petrol' ? 'selected' : '' }}>Petrol</option>
                        <!-- <option value="Electric" {{ old('fuelType') == 'Electric' ? 'selected' : '' }}>Electric</option> -->
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity (L)</label>
                    <input type="number" name="quantity" class="form-control" value="{{ old('quantity') }}" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Amount (₹)</label>
                    <input type="number" name="amount" class="form-control" value="{{ old('amount') }}" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Done By</label>
                    <input type="text" name="doneBy" class="form-control" value="{{ old('doneBy') }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </div>
    </div>
</div>
@endsection
