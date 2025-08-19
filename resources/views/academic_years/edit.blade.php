@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4 fs-3 fw-bold">
        <span class="text-muted fw-light">Academic Year /</span> Edit
    </h4>

    <div class="card shadow-sm">
        <h5 class="card-header fs-4 fw-semibold">Edit Academic Year</h5>
        <div class="card-body p-4">

            @if ($errors->any())
                <div class="alert alert-danger fs-6">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.academic-years.update', $academicYear->id) }}" method="POST" class="w-100" style="max-width: 600px;">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="title" class="form-label fs-6 fw-semibold">Title (e.g., 2025-2026)</label>
                    <input type="text" name="title" id="title" class="form-control form-control-lg" value="{{ old('title', $academicYear->title) }}" required>
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label fs-6 fw-semibold">Status</label>
                    <select name="status" id="status" class="form-select form-select-lg" required>
                        <option value="1" {{ $academicYear->status ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !$academicYear->status ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-primary btn-lg px-4" style="background-color: #696CFF; border-color: #696CFF;">
                        <i class=""></i> Update
                    </button>
                    <a href="{{ route('admin.academic-years.index') }}" class="btn btn-secondary btn-lg px-4">
                        <i class=""></i> Back
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
