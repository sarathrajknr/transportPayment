@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="mb-4"><span class="text-muted fw-light">Configuration /</span> Add Route</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.routes.store') }}">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Route Title <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" class="form-control" required value="{{ old('title') }}">
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select">
                <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        {{-- Assign Boarding Points --}}
        <div class="mb-3">
            <label for="boarding_points" class="form-label">Assign Boarding Points</label>
            <select name="boarding_points[]" id="boarding_points" class="form-select" multiple required>
                @foreach($boardingPoints as $bp)
                    <option value="{{ $bp->id }}">{{ $bp->title }}</option>
                @endforeach
            </select>
        </div>

        @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#boarding_points').select2({
                    placeholder: "-- Select Boarding Points --",
                    allowClear: true,
                    width: '100%'
                });
            });
        </script>
        @endpush

        @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        @endpush


        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.routes.index') }}" class="btn btn-outline-secondary">Back</a>
            <button type="submit" class="btn btn-success">Create Route</button>
        </div>
    </form>
</div>
@endsection
