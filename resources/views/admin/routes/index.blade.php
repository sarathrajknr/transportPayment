@extends('layouts.admin.app')

@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="row align-items-center mb-4">
      <div class="col-md-6 col-sm-12">
        <h4 class="mb-0"><span class="text-muted fw-light">Configuration /</span> Bus Routes</h4>
      </div>
      <div class="col-md-6 col-sm-12 text-md-end text-sm-start mt-sm-2 mt-md-0">
        <a href="{{ url('admin/routes/create') }}" class="btn btn-primary glow-action-button">+ Add New</a>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="card">
      <h5 class="card-header">Bus Routes</h5>
      <div class="table-responsive text-nowrap">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>Route Title</th>
              <!-- <th>Boarding Points</th> -->
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody class="table-border-bottom-0">
            @forelse($routes as $route)
              <tr>
                <td>
                  <i class="ti ti-map-pin ti-sm text-primary me-2"></i>
                  <strong>{{ $route->title }}</strong>
                </td>
                <!-- <td>
                  @if($route->boardingPoints->count())
                    <div class="dropdown">
                      <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        View Points ({{ $route->boardingPoints->count() }})
                      </button>
                      <ul class="dropdown-menu">
                        @foreach($route->boardingPoints as $point)
                          <li><span class="dropdown-item text-wrap">{{ $point->title }}</span></li>
                        @endforeach
                      </ul>
                    </div>
                  @else
                    <span class="text-muted small">No Boarding Points</span>
                  @endif
                </td> -->
                <td>
                  @if ($route->status == 1)
                    <span class="badge bg-label-success">Active</span>
                  @else
                    <span class="badge bg-label-secondary">Inactive</span>
                  @endif
                </td>
                <td>
                  <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                      <i class="ti ti-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu">
                      <a class="dropdown-item" href="{{ route('admin.routes.edit', $route->id) }}">
                        <i class="ti ti-pencil me-2"></i> Edit
                      </a>
                      <form action="{{ route('admin.routes.destroy', $route->id) }}" method="POST" onsubmit="return confirm('Delete this route?')">
                        @csrf
                        @method('DELETE')
                        <button class="dropdown-item text-danger" type="submit">
                          <i class="ti ti-trash me-2"></i> Delete
                        </button>
                      </form>
                      <a class="dropdown-item" href="{{ route('admin.routes.show', $route->id) }}">
                          <i class="ti ti-info-circle me-2"></i> View More
                      </a>

                    </div>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-center text-muted py-4">No Bus Routes Found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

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
