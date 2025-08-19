@extends('layouts.admin.app')

@section('content')
<div class="container">
  <h2 class="mb-4">Edit Vehicle</h2>
  <form method="POST" action="{{ route('admin.vehicles.update', $vehicle->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.vehicles.partials.form', ['vehicle' => $vehicle])
    <button type="submit" class="btn btn-success">Update Vehicle</button>
    <a href="{{ route('admin.vehicles.index') }}" class="btn btn-secondary">Back</a>
  </form>
</div>
@endsection
