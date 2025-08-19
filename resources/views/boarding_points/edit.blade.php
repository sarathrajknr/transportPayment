@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Boarding Points /</span> Edit
    </h4>

    <div class="card">
        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.boarding-points.update', $boardingPoint->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="title" class="form-label">Boarding Point Title</label>
                    <input type="text" name="title" id="title" class="form-control" required
                        value="{{ old('title', $boardingPoint->title) }}">
                </div>

                <!-- <div class="mb-3">
                    <label for="latitude" class="form-label">Latitude</label>
                    <input type="text" name="latitude" id="latitude" class="form-control"
                        value="{{ old('latitude', $boardingPoint->latitude) }}" placeholder="e.g. 12.3456789">
                    @error('latitude')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div> -->

                <!-- <div class="mb-3">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="text" name="longitude" id="longitude" class="form-control"
                        value="{{ old('longitude', $boardingPoint->longitude) }}" placeholder="e.g. 75.6789012">
                    @error('longitude')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div> -->


                <div class="mb-3">
                    <label for="fee_group_id" class="form-label">Fee Group</label>
                    <select name="fee_group_id" id="fee_group_id" class="form-select" required>
                        <option value="">-- Select Fee Group --</option>
                        @foreach($feeGroups as $group)
                            <option value="{{ $group->id }}"
                                {{ old('fee_group_id', $boardingPoint->fee_group_id) == $group->id ? 'selected' : '' }}>
                                {{ $group->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="academic_year_id" class="form-label">Academic Year</label>
                    <select name="academic_year_id" id="academic_year_id" class="form-select" required>
                        <option value="">-- Select Academic Year --</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}"
                                {{ old('academic_year_id', $boardingPoint->academic_year_id) == $year->id ? 'selected' : '' }}>
                                {{ $year->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- <div class="mb-3">
                    <label for="route_id" class="form-label">Routes <span class="text-danger">*</span></label>
                    <select name="route_id" id="route_id" class="form-select" required>
                        <option value="">-- Select Route --</option>
                        @foreach($routes as $route)
                            <option value="{{ $route->id }}">{{ $route->title }}</option>
                        @endforeach
                    </select>
                </div> -->



                <div class="mb-3">
                    <label for="assigned_date" class="form-label">Assigned Date</label>
                    <input type="date" name="assigned_date" id="assigned_date" class="form-control" required
                        value="{{ old('assigned_date', $boardingPoint->assigned_date) }}">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.boarding-points.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
