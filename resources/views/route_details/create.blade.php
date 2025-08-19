@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Configuration /</span> Add Route Detail
    </h4>

    <div class="card">
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('admin.route-details.store') }}" method="POST" class="w-100" style="max-width: 600px;">
                @csrf

                <div class="mb-3">
                    <label for="route_id" class="form-label">Route</label>
                    <select name="route_id" id="route_id" class="form-select" required>
                        <option value="">Select Route</option>
                        @foreach($routes as $route)
                            <option value="{{ $route->id }}" {{ old('route_id') == $route->id ? 'selected' : '' }}>
                                {{ $route->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="boarding_point_id" class="form-label">Boarding Point</label>
                    <select name="boarding_point_id" id="boarding_point_id" class="form-select" required>
                        <option value="">Select Boarding Point</option>
                        @foreach($boardingPoints as $bp)
                            <option value="{{ $bp->id }}" {{ old('boarding_point_id') == $bp->id ? 'selected' : '' }}>
                                {{ $bp->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('admin.route-details.index') }}" class="btn btn-secondary">Back</a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
