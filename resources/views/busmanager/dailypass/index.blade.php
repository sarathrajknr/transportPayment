@extends('layouts.busmanager.app')

@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="row align-items-center mb-4">
      <div class="col-md-6 col-sm-12">
        <h4 class="mb-0">
          <span class="text-muted fw-light">Daily /</span> Pass
        </h4>
      </div>
      <div class="col-md-6 col-sm-12 text-md-end text-sm-start mt-sm-2 mt-md-0">
        <a href="{{ route('busmanager.dailypass.create') }}" class="btn btn-primary">+ Add Vacancy</a>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
      <h5 class="card-header">Daily Pass</h5>
      <div class="table-responsive text-nowrap">
        <table class="table">
          <thead>
            <tr>
              
              <th>Passenger Name</th>
              <th>Phone Number</th>
              <th>Date</th>
              <th>Vehicle id</th>
              <th>Route id</th>
              <th>Destination</th>
              <th>Remarks</th>
              <th>Action</th>

            </tr>
          </thead>
          <tbody>
            @foreach($dailypass as $pass)
              <tr>
                <td>{{ $pass->passenger_name }}</td>
                <td>{{ $pass->phone_number }}</td>
                <td>{{ $pass->date }}</td>
                <td>{{ $pass->vehicle->registrationNo ?? 'N/A' }}</td>
                <td>{{ $pass->route->title ?? 'N/A' }}</td>
                <td>{{ $pass->destination }}</td>
                <td>{{ $pass->remarks }}</td>
                
                
                <td>
                  <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                      <i class="ti ti-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu">
                      <!-- <a class="dropdown-item" href="{{ route('busmanager.dailypass.edit', $pass->id) }}">
                        <i class="ti ti-pencil me-2"></i> Edit
                      </a> -->
                      <form action="{{ route('busmanager.dailypass.destroy', $pass->id) }}" method="POST" onsubmit="return confirm('Delete this pass?')">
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
