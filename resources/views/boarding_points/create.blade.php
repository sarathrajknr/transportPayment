@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Boarding Points /</span> Create
    </h4>

    <div class="card">
        <h5 class="card-header bg-primary text-white">Add New Boarding Point</h5>
        <div class="card-body p-4">
            {{-- Show Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <strong>Validation Errors:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Form Start --}}
            <form action="{{ route('admin.boarding-points.store') }}" method="POST">
                @csrf

                {{-- Title --}}
                <div class="mb-3">
                    <label for="title" class="form-label">Boarding Point Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" class="form-control" required value="{{ old('title') }}" placeholder="Enter boarding point title">
                    @error('title')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Latitude --}}
                <!-- <div class="mb-3">
                    <label for="latitude" class="form-label">Latitude</label>
                    <input type="text" name="latitude" id="latitude" class="form-control" value="{{ old('latitude') }}" placeholder="e.g. 12.3456789">
                    @error('latitude')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div> -->

                {{-- Longitude --}}
                <!-- <div class="mb-3">
                    <label for="longitude" class="form-label">Longitude</label>
                    <input type="text" name="longitude" id="longitude" class="form-control" value="{{ old('longitude') }}" placeholder="e.g. 75.6789012">
                    @error('longitude')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div> -->

                {{-- Routes (Native Multi-Select) --}}
               <!-- <div class="mb-3"> -->
                    <!-- <label for="route_id" class="form-label">Routes <span class="text-danger">*</span></label>
                    <select name="route_id" id="route_id" class="form-select" required>
                        <option value="">-- Select Route --</option>
                        @foreach($routes as $route)
                            <option value="{{ $route->id }}">{{ $route->title }}</option>
                        @endforeach
                    </select>
                </div> -->


                {{-- Fee Group --}}
                <div class="mb-3">
                    <label for="fee_group_id" class="form-label">Fee Group <span class="text-danger">*</span></label>
                    <select name="fee_group_id" id="fee_group_id" class="form-select" required>
                        <option value="">-- Select Fee Group --</option>
                        @foreach($feeGroups as $group)
                            <option value="{{ $group->id }}" {{ old('fee_group_id') == $group->id ? 'selected' : '' }}>
                                {{ $group->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('fee_group_id')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Academic Year --}}
                <div class="mb-3">
                    <label for="academic_year_id" class="form-label">Academic Year <span class="text-danger">*</span></label>
                    <select name="academic_year_id" id="academic_year_id" class="form-select" required>
                        <option value="">-- Select Academic Year --</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}" {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>
                                {{ $year->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('academic_year_id')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Assigned Date --}}
                <div class="mb-3">
                    <label for="assigned_date" class="form-label">Assigned Date <span class="text-danger">*</span></label>
                    <input type="date" name="assigned_date" id="assigned_date" class="form-control" required value="{{ old('assigned_date') }}">
                    @error('assigned_date')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Submit Buttons --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.boarding-points.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
