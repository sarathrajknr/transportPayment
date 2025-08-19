@extends('layouts.busmanager.app')

@section('content')
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row align-items-center mb-4">
            <div class="col-md-6 col-sm-12">
                <h4 class="mb-0">
                    <span class="text-muted fw-light"></span>RTO Instruction 
                </h4>
            </div>
            <div class="col-md-6 col-sm-12 text-md-end text-sm-start mt-sm-2 mt-md-0 d-flex justify-content-end gap-2">
                <a href="{{ route('busmanager.rto_instructions.create') }}" class="btn btn-primary">+ Add New</a>
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <!-- <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"></h5>
            </div> -->

            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Instruction</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($instructions as $rto_instruction)
                        <tr>
                          <td>{{ $rto_instruction->instruction }}</td>   <!--  insturction is fillable field -->
                            <td>
                                 <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="ti ti-dots-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('admin.rto_instructions.edit', $rto_instruction->id) }}">
                                                <i class="ti ti-pencil me-2"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.rto_instructions.destroy', $rto_instruction->id) }}" method="POST" onsubmit="return confirm('Delete this instruction?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="dropdown-item text-danger" type="submit">
                                                    <i class="ti ti-trash me-2"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="text-center">No service logs found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection


