@extends('layouts.busmanager.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Route</h2>

    <form method="POST" action="{{ route('busmanager.routes.update', $route->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Route Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $route->title }}" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select">
                <option value="1" {{ $route->status ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$route->status ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Route</button>
        <a href="{{ route('busmanager.routes.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
