@csrf

<div class="mb-3">
    <label for="type" class="form-label">Vehicle Type</label>
    <select name="type" class="form-select" required>
        <option value="Bus" {{ old('type', $vehicle->type ?? '') == 'Bus' ? 'selected' : '' }}>Bus</option>
        <option value="Car" {{ old('type', $vehicle->type ?? '') == 'Car' ? 'selected' : '' }}>Car</option>
    </select>
</div>

<div class="mb-3">
    <label for="busNo" class="form-label">Bus No</label>
    <input type="text" name="busNo" class="form-control" value="{{ old('busNo', $vehicle->busNo ?? '') }}">
</div>

<div class="mb-3">
    <label for="registrationNo" class="form-label">Registration No</label>
    <input type="text" name="registrationNo" class="form-control" value="{{ old('registrationNo', $vehicle->registrationNo ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="capacity" class="form-label">Capacity</label>
    <input type="number" name="capacity" class="form-control" value="{{ old('capacity', $vehicle->capacity ?? '') }}">
</div>

<div class="mb-3">
    <label for="driver_name" class="form-label">Driver Name</label>
    <input type="text" name="driver_name" class="form-control" value="{{ old('driver_name', $vehicle->driver_name ?? '') }}">
</div>

<div class="mb-3">
    <label for="driver_phone_number" class="form-label">Driver Phone Number</label>
    <input type="text" name="driver_phone_number" class="form-control" value="{{ old('driver_phone_number', $vehicle->driver_phone_number ?? '') }}">
</div>

<div class="mb-3">
    <label for="driver_email" class="form-label">Driver Email (optional)</label>
    <input type="email" name="driver_email" class="form-control" value="{{ old('driver_email', $vehicle->driver_email ?? '') }}">
</div>

<div class="mb-3">
    <label for="bus_coordinator_name" class="form-label">Bus Coordinator Name</label>
    <input type="text" name="bus_coordinator_name" class="form-control" value="{{ old('bus_coordinator_name', $vehicle->bus_coordinator_name ?? '') }}">
</div>

<div class="mb-3">
    <label for="bus_coordinator_phone_number" class="form-label">Bus Coordinator Phone Number</label>
    <input type="text" name="bus_coordinator_phone_number" class="form-control" value="{{ old('bus_coordinator_phone_number', $vehicle->bus_coordinator_phone_number ?? '') }}">
</div>

<div class="mb-3">
    <label for="bus_coordinator_email" class="form-label">Bus Coordinator Email</label>
    <input type="email" name="bus_coordinator_email" class="form-control" value="{{ old('bus_coordinator_email', $vehicle->bus_coordinator_email ?? '') }}">
</div>

<div class="mb-3">
    <label for="route_id" class="form-label">Bus Route</label>
    <select name="route_id" class="form-select">
        <option value="">Select Route</option>
        @foreach($routes as $route)
            <option value="{{ $route->id }}" {{ old('route_id', $vehicle->route_id ?? '') == $route->id ? 'selected' : '' }}>{{ $route->title }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="otherDetails" class="form-label">Other Details</label>
    <textarea name="otherDetails" class="form-control">{{ old('otherDetails', $vehicle->otherDetails ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="vehicleMaker" class="form-label">Vehicle Maker</label>
    <input type="text" name="vehicleMaker" class="form-control" value="{{ old('vehicleMaker', $vehicle->vehicleMaker ?? '') }}" required>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="insuranceFromDate" class="form-label">Insurance From</label>
        <input type="date" name="insuranceFromDate" class="form-control" value="{{ old('insuranceFromDate', $vehicle->insuranceFromDate ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label for="insuranceToDate" class="form-label">Insurance To</label>
        <input type="date" name="insuranceToDate" class="form-control" value="{{ old('insuranceToDate', $vehicle->insuranceToDate ?? '') }}" required>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="fitnessFromDate" class="form-label">Fitness From</label>
        <input type="date" name="fitnessFromDate" class="form-control" value="{{ old('fitnessFromDate', $vehicle->fitnessFromDate ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label for="fitnessToDate" class="form-label">Fitness To</label>
        <input type="date" name="fitnessToDate" class="form-control" value="{{ old('fitnessToDate', $vehicle->fitnessToDate ?? '') }}" required>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="taxFromDate" class="form-label">Tax From</label>
    <input type="date" name="taxFromDate" class="form-control" value="{{ old('taxFromDate', $vehicle->taxFromDate ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
         <label for="taxToDate" class="form-label">Tax To Date</label>
    <input type="date" name="taxToDate" class="form-control" value="{{ old('taxToDate', $vehicle->taxToDate ?? '') }}" required>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="permitFromDate" class="form-label">Permit From</label>
        <input type="date" name="permitFromDate" class="form-control" value="{{ old('permitFromDate', $vehicle->permitFromDate ?? '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label for="permitToDate" class="form-label">Permit To</label>
        <input type="date" name="permitToDate" class="form-control" value="{{ old('permitToDate', $vehicle->permitToDate ?? '') }}">
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="pollutionFromDate" class="form-label">Pollution From</label>
        <input type="date" name="pollutionFromDate" class="form-control" value="{{ old('pollutionFromDate', $vehicle->pollutionFromDate ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label for="pollutionToDate" class="form-label">Pollution To</label>
        <input type="date" name="pollutionToDate" class="form-control" value="{{ old('pollutionToDate', $vehicle->pollutionToDate ?? '') }}" required>
    </div>
</div>

<div class="mb-3">
    <label for="taxType" class="form-label">Tax Type</label>
    <input type="text" name="taxType" class="form-control" value="{{ old('taxType', $vehicle->taxType ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="hasRC" class="form-label">Has RC</label>
    <select name="hasRC" class="form-select">
        <option value="1" {{ old('hasRC', $vehicle->hasRC ?? '') == 1 ? 'selected' : '' }}>Yes</option>
        <option value="0" {{ old('hasRC', $vehicle->hasRC ?? '') == 0 ? 'selected' : '' }}>No</option>
    </select>
</div>

<div class="mb-3">
    <label for="rcBook" class="form-label">RC Book</label>
    <input type="text" name="rcBook" class="form-control" value="{{ old('rcBook', $vehicle->rcBook ?? '') }}" required>
</div>

<!--Gps-->
<div class="mb-3">
    <label for="gps" class="form-label">Gps Devide Id</label>
    <input type="text" name="device_id" class="form-control" value="{{ old('device_id', $vehicle->device_id ?? '') }}" required id="gps">
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="active" {{ old('status', $vehicle->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
        <option value="deactive" {{ old('status', $vehicle->status ?? '') == 'deactive' ? 'selected' : '' }}>Deactive</option>
        <option value="maintenance" {{ old('status', $vehicle->status ?? '') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
    </select>
</div>

<div class="mb-3">
    <label for="rc_file" class="form-label">RC File (PDF, JPG, PNG)</label>
    <input type="file" class="form-control" name="rc_file" id="rc_file">
    @if (!empty($vehicle->rc_file))
        <div class="mt-2">
            Current RC File:
            <a href="{{ route('admin.vehicles.download-rc', $vehicle->id) }}" target="_blank">
                Download RC
            </a>
        </div>
    @endif
</div>
