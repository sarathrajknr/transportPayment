@extends('layouts.busmanager.app')

@section('content')
<div class="container">
  <h2 class="mb-4">Add Vehicle</h2>
  <form method="POST" action="{{ route('busmanager.vehicles.store') }}">
    @csrf
    @include('busmanager.vehicles.partials.form')
    <button type="submit" class="btn btn-success">Create Vehicle</button>
    <a href="{{ route('busmanager.vehicles.index') }}" class="btn btn-secondary">Back</a>
  </form>
</div>
@endsection
