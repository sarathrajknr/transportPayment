@extends('layouts.admin.app')

@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">

    {{-- Breadcrumb & Back --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="fw-bold mb-0">
        <span class="text-muted fw-light">Dashboard / Vehicles /</span> Vehicle Details
      </h4>
      <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline-secondary">
        ← Back
      </a>
    </div>

    {{-- Header Card --}}
    <div class="card mb-4 border-0 shadow-sm" style="background-color: #8c6dff;">
        <div class="card-body py-3 px-4">
            <h5 class="mb-0 text-white fw-bold">Vehicle: {{ $vehicle->busNo ?? 'N/A' }}</h5>
        </div>
    </div>


    {{-- General Info --}}
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <h6 class="text-uppercase text-muted small mb-3">General Information</h6>
        <div class="row">
          <div class="col-md-6 mb-2"><strong>Type:</strong> {{ $vehicle->type }}</div>
          <div class="col-md-6 mb-2"><strong>Registration No:</strong> {{ $vehicle->registrationNo }}</div>
          <div class="col-md-6 mb-2"><strong>Bus No:</strong> {{ $vehicle->busNo ?? 'N/A' }}</div>
          <div class="col-md-6 mb-2"><strong>Capacity:</strong> {{ $vehicle->capacity ?? 'N/A' }}</div>
          <div class="col-md-6 mb-2"><strong>Maker:</strong> {{ $vehicle->vehicleMaker }}</div>
          <div class="col-md-6 mb-2">
            <strong>Status:</strong>
            <span class="badge bg-label-{{ $vehicle->status === 'active' ? 'success' : ($vehicle->status === 'maintenance' ? 'warning' : 'secondary') }}">
              {{ ucfirst($vehicle->status) }}
            </span>
          </div>
        </div>
      </div>
    </div>

    {{-- Personnel --}}
 <div class="card mb-4 shadow-sm">
  <div class="card-body">
    <h6 class="text-uppercase text-muted small mb-3">Personnel</h6>
    <div class="row">
      <div class="col-md-6 mb-3">
        <strong>Driver:</strong><br>
        Mr. {{ $vehicle->driver_name ?? 'N/A' }}<br>
        @if($vehicle->driver_phone)
            <a href="tel:{{ $vehicle->driver_phone }}" class="ms-2 text-decoration-none">
              <i class="fas fa-phone-alt"></i> {{ $vehicle->driver_phone }}
            </a><br>
        @endif
        <small class="text-muted">{{ $vehicle->driver_email ?? '-' }}</small>
      </div>
      <div class="col-md-6 mb-3">
        <strong>Bus Coordinator:</strong><br>
        {{ $vehicle->bus_coordinator_name ?? 'N/A' }}<br>
        @if($vehicle->bus_coordinator_phone_number)
            <a href="tel:{{ $vehicle->bus_coordinator_phone_number }}" class="ms-2 text-decoration-none">
              <i class="fas fa-phone-alt"></i> {{ $vehicle->bus_coordinator_phone_number }}
            </a><br>
        @endif
        <small class="text-muted">{{ $vehicle->bus_coordinator_email ?? '-' }}</small>
      </div>
    </div>
  </div>
</div>


    {{-- Route Info --}}
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <h6 class="text-uppercase text-muted small mb-3">Route Details</h6>
        <div class="row">
          <div class="col-md-6 mb-2"><strong>Assigned Route:</strong> {{ $vehicle->route->title ?? 'Not Assigned' }}</div>
          <div class="col-md-6 mb-2">
            <strong>Boarding Points:</strong><br>
            @if($vehicle->route && $vehicle->route->boardingPoints->count())
              <ul class="mb-0 ps-3">
                @foreach($vehicle->route->boardingPoints as $point)
                  <li>{{ $point->title }}</li>
                @endforeach
              </ul>
            @else
              <span class="text-muted">No boarding points assigned</span>
            @endif
          </div>
        </div>
      </div>
    </div>

    {{-- Validity Dates --}}
    <div class="card mb-4 shadow-sm">
    <div class="card-body">
        <h6 class="text-uppercase text-muted small mb-3">Validity Periods</h6>
        <div class="row">
        <div class="col-md-6 mb-2">
            <strong>Insurance:</strong>
            {{ \Carbon\Carbon::parse($vehicle->insuranceFromDate)->format('d M Y') }}
            →
            {{ \Carbon\Carbon::parse($vehicle->insuranceToDate)->format('d M Y') }}
        </div>
        <div class="col-md-6 mb-2">
            <strong>Fitness:</strong>
            {{ \Carbon\Carbon::parse($vehicle->fitnessFromDate)->format('d M Y') }}
            →
            {{ \Carbon\Carbon::parse($vehicle->fitnessToDate)->format('d M Y') }}
        </div>
        <div class="col-md-6 mb-2">
            <strong>Pollution:</strong>
            {{ \Carbon\Carbon::parse($vehicle->pollutionFromDate)->format('d M Y') }}
            →
            {{ \Carbon\Carbon::parse($vehicle->pollutionToDate)->format('d M Y') }}
        </div>
        <div class="col-md-6 mb-2">
            <strong>Tax:</strong>
            {{ \Carbon\Carbon::parse($vehicle->taxFromDate)->format('d M Y') }}
            →
            {{ \Carbon\Carbon::parse($vehicle->taxToDate)->format('d M Y') }}
        </div>
        <div class="col-md-6 mb-2">
            <strong>Permit:</strong>
            {{ $vehicle->permitFromDate ? \Carbon\Carbon::parse($vehicle->permitFromDate)->format('d M Y') : '-' }}
            →
            {{ $vehicle->permitToDate ? \Carbon\Carbon::parse($vehicle->permitToDate)->format('d M Y') : '-' }}
        </div>
        </div>
    </div>
    </div>


    {{-- Other Info --}}
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <h6 class="text-uppercase text-muted small mb-3">Other Details</h6>
        <div class="row">
          <div class="col-md-6 mb-2"><strong>Tax Type:</strong> {{ $vehicle->taxType }}</div>
          <div class="col-md-6 mb-2">
            <strong>RC Book:</strong>
            @if($vehicle->hasRC)
              <span class="badge bg-label-success">Yes</span>
              @if($vehicle->rcBook)
                <br><a href="{{ route('admin.vehicles.download-rc', $vehicle->id) }}"
                        class="btn btn-sm btn-primary mt-2">
                          <i class="fa fa-download me-1"></i> View RC Book
                      </a>
              @endif
            @else
              <span class="badge bg-label-danger">No</span>
            @endif
          </div>
          <div class="col-md-12 mt-3">
            <strong>Remarks / Additional Notes:</strong><br>
            <p class="text-muted">{{ $vehicle->otherDetails ?? 'N/A' }}</p>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
