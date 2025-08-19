@extends('layouts.supervisor.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Add Service Log</h2>

    <form method="POST" action="{{ route('bussupervisor.servicelog.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- Service Type -->
        <div class="mb-3">
            <label for="type" class="form-label">Service Type</label>
            <select name="type" id="type" class="form-select" required>
                <option value="">Select Type</option>
                <option value="Fuel" {{ old('type') == 'Fuel' ? 'selected' : '' }}>Fuel</option>
                <option value="Maintenance" {{ old('type') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
        </div>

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

        <!-- Issues -->
        <div class="mb-3" id="issuesGroup" style="display: none;">
            <label for="issues" class="form-label">Issue</label>
            <textarea name="issues" id="issues" class="form-control">{{ old('issues') }}</textarea>
        </div>

        <!-- Fuel Type -->
        <div class="mb-3" id="fuelTypeDiv" style="display: none;">
            <label for="fuelType" class="form-label">Fuel Type</label>
            <select name="fuelType" id="fuelType" class="form-select">
                <option value="">Select Type</option>
                @foreach($fueltypes as $fuel)
                <option value="{{ $fuel }}" {{ old('fuelType') == $fuel ? 'selected' : '' }}>
                    {{ $fuel }}
                </option>
                @endforeach
            </select>
        </div>

        <!-- Quantity -->
        <div class="mb-3" id="quantityGroup" style="display: none;">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity') }}">
        </div>

        <!-- Amount -->
        <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" name="amount" id="amount" class="form-control" required value="{{ old('amount') }}">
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

        <!-- Comments -->
        <div class="mb-3">
            <label for="supervisorcomments" class="form-label">Supervisor Comments</label>
            <textarea name="supervisorcomments" id="supervisorcomments" class="form-control">{{ old('supervisorcomments') }}</textarea>
        </div>

        <!-- Invoice Upload -->
        <div class="mb-3">
            <label for="invoice" class="form-label">Upload Invoice <span class="text-danger">*</span></label>
            <input type="file" name="invoice" id="invoice" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
            <small class="text-muted">Accepted formats: pdf, jpg, jpeg, png</small>
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-success">Submit Service Log</button>
        <a href="{{ route('bussupervisor.servicelog.index') }}" class="btn btn-secondary">Back</a>
    </form>

    <!-- JavaScript to toggle conditional fields -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeSelect = document.getElementById('type');
            const issuesGroup = document.getElementById('issuesGroup');
            const fuelTypeDiv = document.getElementById('fuelTypeDiv');
            const quantityGroup = document.getElementById('quantityGroup');

            function toggleFields() {
                const selectedType = typeSelect.value;

                if (selectedType === 'Fuel') {
                    fuelTypeDiv.style.display = 'block';
                    quantityGroup.style.display = 'block';
                    issuesGroup.style.display = 'none';
                } else if (selectedType === 'Maintenance') {
                    fuelTypeDiv.style.display = 'none';
                    quantityGroup.style.display = 'none';
                    issuesGroup.style.display = 'block';
                } else {
                    fuelTypeDiv.style.display = 'none';
                    quantityGroup.style.display = 'none';
                    issuesGroup.style.display = 'none';
                }
            }

            toggleFields();
            typeSelect.addEventListener('change', toggleFields);
        });
    </script>
</div>
@endsection
