@extends('layouts.supervisor.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Fuel Logs</h4>

  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Fuel Logs List</h5>
      <a href="{{ route('bussupervisor.fuels.create') }}" class="btn btn-primary">Add New</a>
    </div>

    <div class="table-responsive text-nowrap">
      <table class="table">
        <thead class="table-light">
          <tr>
            <th>Date</th>
            <th>Vehicle</th>
            <th>Fuel Type</th>
            <th>Quantity</th>
            <th>Amount</th>
            <th>Done By</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($fuelLogs as $fuel)
          <tr>
            <td>{{ $fuel->date }}</td>
            <td>{{ $fuel->vehicle?->busNo ?? 'N/A' }}</td>
            <td>{{ $fuel->fuelType }}</td>
            <td>{{ $fuel->quantity }}</td>
            <td>{{ $fuel->amount }}</td>
            <td>{{ $fuel->doneBy }}</td>
            <td>
              <div class="dropdown">
                <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                  <i class="ti ti-dots-vertical"></i>
                </button>
                <div class="dropdown-menu">
                  <a class="dropdown-item" href="{{ route('bussupervisor.fuels.edit', $fuel->id) }}">
                    <i class="ti ti-pencil me-1"></i> Edit
                  </a>
                  <form action="{{ route('bussupervisor.fuels.destroy', $fuel->id) }}" method="POST" onsubmit="return confirm('Delete this record?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dropdown-item text-danger">
                      <i class="ti ti-trash me-1"></i> Delete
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
@endsection
