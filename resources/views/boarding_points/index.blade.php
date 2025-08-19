@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

  <!-- Title and Add Button Row -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
      <span class="text-muted fw-light">Configuration /</span> Boarding Points
    </h4>
    <a href="{{ route('admin.boarding-points.create') }}" class="btn btn-primary glow-action-button">
      <i class="ti ti-plus"></i> Add New
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- Table -->
  <div class="card">
    <h5 class="card-header">Boarding Points</h5>
    <div class="table-responsive text-nowrap">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>Title</th>
            <th>Fee Group</th>
            <th>Academic Year</th>
            <th>Amount</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse($boardingPoints as $boardingPoint)
            <tr>
              <td>
                <i class="ti ti-map-pin text-primary me-2"></i>
                <span class="fw-medium">{{ $boardingPoint->title }}</span>
              </td>

              <td>{{ $boardingPoint->feeGroup->title ?? '-' }}</td>
              <td>{{ $boardingPoint->academicYear->title ?? '-' }}</td>
              <td>₹{{ number_format($boardingPoint->feeGroup->total_amount ?? 0, 2) }}</td>

              <!-- Routes Dropdown -->
              <!-- <td>
                @if($boardingPoint->routes && $boardingPoint->routes->count())
                  <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                      View Routes
                    </button>
                    <ul class="dropdown-menu">
                      @foreach($boardingPoint->routes as $route)
                        <li><span class="dropdown-item text-wrap">{{ $route->title }}</span></li>
                      @endforeach
                    </ul>
                  </div>
                @else
                  <span class="text-muted">No Routes</span>
                @endif
              </td> -->

              <!-- Actions -->
              <td class="text-center">
                <div class="dropdown">
                  <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="ti ti-dots-vertical"></i>
                  </button>
                  <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="{{ route('admin.boarding-points.edit', $boardingPoint->id) }}">
                      <i class="ti ti-pencil me-2"></i> Edit
                    </a>
                    <form action="{{ route('admin.boarding-points.destroy', $boardingPoint->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="dropdown-item text-danger">
                        <i class="ti ti-trash me-2"></i> Delete
                      </button>
                    </form>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-4">No Boarding Points Found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Optional: Button Glow + Scroll Styles -->
<style>
  .glow-action-button {
    transition: all 0.3s ease;
    box-shadow: 0 4px 8px rgba(0, 123, 255, 0.2);
  }

  .glow-action-button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px rgba(0, 123, 255, 0.6);
  }

  .dropdown-menu {
    max-height: 200px;
    overflow-y: auto;
  }

  .dropdown-item {
    white-space: normal;
  }
</style>
@endsection
