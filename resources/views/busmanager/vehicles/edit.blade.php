@extends('layouts.busmanager.app')

@section('content')
<div class="container">
  <h2 class="mb-4">Edit Vehicle</h2>
  <form method="POST" action="{{ route('busmanager.vehicles.update', $vehicle->id) }}">
    @csrf
    @method('PUT')
    @include('busmanager.vehicles.partials.form', ['vehicle' => $vehicle])
    <button type="submit" class="btn btn-success">Update Vehicle</button>
    <a href="{{ route('busmanager.vehicles.index') }}" class="btn btn-secondary">Back</a>
  </form>
</div>
@endsection
