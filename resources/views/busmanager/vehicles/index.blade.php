@extends('layouts.busmanager.app')

@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="row align-items-center mb-4">
      <div class="col-md-6 col-sm-12">
        <h4 class="mb-0">
          <span class="text-muted fw-light">Configuration /</span> Vehicles
        </h4>
      </div>
      <!-- <div class="col-md-6 col-sm-12 text-md-end text-sm-start mt-sm-2 mt-md-0">
        <a href="{{ route('busmanager.vehicles.create') }}" class="btn btn-primary">+ Add New</a>
      </div> -->
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
      <h5 class="card-header">Vehicles</h5>
      <div class="table-responsive text-nowrap">
        <table class="table">
          <thead>
            <tr>
              <th>Serial</th> <!-- New Index Column -->
              <th>Type</th>
              <th>Bus No</th>
              <th>Registration No</th>
              <th>Driver</th>
              <th>Coordinator</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($vehicles as $vehicle)
              <tr>
                <td>{{ $loop->iteration }}</td> <!-- Loop index -->
                <td>{{ $vehicle->type }}</td>
                <td>{{ $vehicle->busNo }}</td>
                <td>{{ $vehicle->registrationNo }}</td>
                <td>{{ $vehicle->{'driver_name'} }}<br>{{ $vehicle->driver_phone_number}}</td>
                <td>{{ $vehicle->{'bus_coordinator_name'} }}<br>{{ $vehicle->bus_coordinator_phone_number}}</td>
                <td>
                  <span class="badge bg-label-{{ $vehicle->status == 'active' ? 'success' : ($vehicle->status == 'maintenance' ? 'warning' : 'secondary') }}">
                    {{ ucfirst($vehicle->status) }}
                  </span>
                </td>
                <td>
                  <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                      <i class="ti ti-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu">
                      <a class="dropdown-item" href="{{ route('busmanager.vehicles.edit', $vehicle->id) }}">
                        <i class="ti ti-pencil me-2"></i> Edit
                      </a>
                      <form action="{{ route('busmanager.vehicles.destroy', $vehicle->id) }}" method="POST" onsubmit="return confirm('Delete this vehicle?')">
                        @csrf
                        @method('DELETE')
                        <button class="dropdown-item text-danger" type="submit">
                          <i class="ti ti-trash me-2"></i> Delete
                        </button>
                      </form>
                    </div>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
