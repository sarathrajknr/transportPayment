@extends('layouts.employee.app')

@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">

    <div class="row">
      <!-- Dashboard Title -->
      <div class="col-12 mb-0">
        <h4 class="fw-bold py-3 mb-4">Employee Dashboard</h4>
      </div>

      <!-- Card 1: View Assigned Routes -->
      <div class="col-12 col-xl-4 col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-body">
            <div class="bg-label-info rounded-3 text-center mb-3 pt-4">
              <img class="img-fluid" src="{{ asset('assets/img/illustrations/route.png') }}" alt="Routes" width="120" />
            </div>
            <h4 class="mb-2 pb-1">Assigned Bus Routes</h4>
            <p class="small">View your assigned or available bus routes.</p>
            <a href="{{ route('employee.routes.index') }}" class="btn btn-sm btn-outline-primary">View Routes</a>
          </div>
        </div>
      </div>

      <!-- Card 2: View Vehicles -->
      <div class="col-12 col-xl-4 col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-body">
            <div class="bg-label-success rounded-3 text-center mb-3 pt-4">
              <img class="img-fluid" src="{{ asset('assets/img/illustrations/vehicles.png') }}" alt="Vehicles" width="120" />
            </div>
            <h4 class="mb-2 pb-1">Vehicles Info</h4>
            <p class="small">Check vehicle details and their status.</p>
            <a href="{{ route('admin.vehicles.index') }}" class="btn btn-sm btn-outline-success">Browse Vehicles</a>
          </div>
        </div>
      </div>

      <!-- Card 3: Notifications -->
      <div class="col-12 col-xl-4 col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-body">
            <div class="bg-label-warning rounded-3 text-center mb-3 pt-4">
              <img class="img-fluid" src="{{ asset('assets/img/illustrations/notification.png') }}" alt="Notifications" width="120" />
            </div>
            <h4 class="mb-2 pb-1">Notifications</h4>
            <p class="small">Stay updated on vehicle expiry alerts.</p>
            <a href="#" class="btn btn-sm btn-outline-warning">Check Alerts</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
