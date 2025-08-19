@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="mb-4">
        <span class="text-muted fw-light">Routes /</span> {{ $route->title }}
    </h4>

    <div class="row">
        <!-- LEFT: Assigned Boarding Points -->
        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Assigned Boarding Points</h5>
                <div class="card-body">
                    @forelse($assignedPoints as $point)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>{{ $point->title }}</span>
                            <form action="{{ route('admin.routes.unassignBoardingPoint', [$route->id, $point->id]) }}" method="POST" onsubmit="return confirm('Remove this boarding point?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted">No boarding points assigned.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- RIGHT: Unassigned Boarding Points -->
        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Assign Boarding Points</h5>
                <div class="card-body">
                    <form action="{{ route('admin.routes.assignBoardingPoint', $route->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Select Boarding Point</label>
                            <select name="boarding_point_id" class="form-select">
                                @forelse($unassignedPoints as $point)
                                    <option value="{{ $point->id }}">{{ $point->title }}</option>
                                @empty
                                    <option disabled>No unassigned boarding points</option>
                                @endforelse
                            </select>
                        </div>
                        <button class="btn btn-primary" type="submit">Assign</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
