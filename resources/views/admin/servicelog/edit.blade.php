@extends('layouts.admin.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Add Service Log</h2>

    {{-- Form to choose service type --}}
    <form method="GET" action="{{ route('admin.servicelog.create') }}">
        <div class="mb-3">
            <label for="type" class="form-label">Service Type</label>
            <select name="type" id="type" class="form-select" onchange="this.form.submit()">
                <option value="">Select Type</option>
                @foreach($types as $typeOption)
                    <option value="{{ $typeOption }}" {{ request('type') == $typeOption ? 'selected' : '' }}>
                        {{ $typeOption }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

    {{-- Actual service log submission --}}
    <form method="POST" action="{{ route('admin.servicelog.store') }}" enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="type" value="{{ request('type') }}">

        <!-- Date -->
        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" name="date" id="date" class="form-control" required value="{{ old('date') }}">
        </div>

        <!-- Vehicle -->
        <div class="mb-3">
            <label for="vehicle_id" class="form-label">Vehicle Number</label>
            <select name="vehicle_id" id="vehicle_id" class="form-select" required>
                <option value="">Select Vehicle</option>
                @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                        {{ $vehicle->registrationNo }}
                    </option>
                @endforeach
            </select>
        </div>

        @if(request('type') === 'Maintenance')
            <!-- Issue -->
            <div class="mb-3">
                <label for="issues" class="form-label">Issue</label>
                <textarea name="issues" id="issues" class="form-control" required>{{ old('issues') }}</textarea>
            </div>
        @elseif(request('type') === 'Fuel')
            <!-- Fuel Type -->
            <div class="mb-3">
                <label for="fuelType" class="form-label">Fuel Type</label>
                <select name="fuelType" id="fuelType" class="form-select" required>
                    <option value="">Select Fuel Type</option>
                    @foreach($fueltypes as $fuel)
                        <option value="{{ $fuel }}" {{ old('fuelType') == $fuel ? 'selected' : '' }}>
                            {{ $fuel }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Quantity -->
            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" step="0.01" name="quantity" id="quantity" class="form-control" required value="{{ old('quantity') }}">
            </div>

            <!-- Payment Record -->
            <div class="mb-3">
                <label for="paymentrecord" class="form-label">Payment Record</label>
                <textarea name="paymentrecord" id="paymentrecord" class="form-control">{{ old('paymentrecord') }}</textarea>
            </div>
        @endif

        <!-- Amount -->
        <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" step="0.01" name="amount" id="amount" class="form-control" required value="{{ old('amount') }}">
        </div>

        <!-- Place -->
        <div class="mb-3">
            <label for="place" class="form-label">Place</label>
            <input type="text" name="place" id="place" class="form-control" required value="{{ old('place') }}">
        </div>

        <!-- Done By -->
        <div class="mb-3">
            <label for="doneBy" class="form-label">Done By</label>
            <input type="text" name="doneBy" id="doneBy" class="form-control" required value="{{ old('doneBy') }}">
        </div>

        <!-- Opinion -->
        <div class="mb-3">
            <label for="opinion" class="form-label">Opinion</label>
            <input type="text" name="opinion" id="opinion" class="form-control" value="{{ old('opinion') }}">
        </div>

        <!-- Invoice Upload -->
        <div class="mb-3">
            <label for="invoice" class="form-label">Upload Invoice <span class="text-danger">*</span></label>
            <input type="file" name="invoice" id="invoice" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
        </div>

        <!-- Submit Button -->
        <div class="mb-3">
            <button type="submit" class="btn btn-success">Submit Service Log</button>
            <a href="{{ route('admin.servicelog.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>
@endsection
