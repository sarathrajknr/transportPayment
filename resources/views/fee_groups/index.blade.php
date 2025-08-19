@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Configuration /</span> Fee Groups
    </h4>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Fee Groups</h5>
            <a href="{{ route('admin.fee-groups.create') }}" class="btn btn-primary">Add New</a>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>From Date</th>
                        <th>To Date</th>
                        <th>Amount/Day</th>
                        <th>Total Amount</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse ($feeGroups as $feeGroup)
                        <tr>
                            <td>{{ $feeGroup->title }}</td>
                            <td>{{ $feeGroup->from_date }}</td>
                            <td>{{ $feeGroup->to_date }}</td>
                            <td>{{ number_format($feeGroup->amount_per_day, 2) }}</td>
                            <td>{{ number_format($feeGroup->total_amount, 2) }}</td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="ti ti-dots-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="{{ route('admin.fee-groups.edit', $feeGroup->id) }}">Edit</a>
                                        <form action="{{ route('admin.fee-groups.destroy', $feeGroup->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this Fee Group?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No Fee Groups Found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
