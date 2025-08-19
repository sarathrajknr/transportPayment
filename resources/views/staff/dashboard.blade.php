@extends('layouts.staff.app') 
@section('content')
<div class="container mt-5">
    <h2>Welcome, {{ auth()->user()->name }}</h2>
</div>
@endsection
