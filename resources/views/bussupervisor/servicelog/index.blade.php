@extends('layouts.supervisor.app')

@section('content')
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row align-items-center mb-4">
            <div class="col-md-6 col-sm-12">
                <h4 class="mb-0">
                    <span class="text-muted fw-light">Service /</span> Logs
                </h4>
            </div>
            <div class="col-md-6 col-sm-12 text-md-end text-sm-start mt-sm-2 mt-md-0 d-flex justify-content-end gap-2">
                <a href="{{ route('bussupervisor.servicelog.create') }}" class="btn btn-primary">+ Add New</a>
            </div>
        </div>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Service Logs</h5>
                <form method="GET" action="{{ route('bussupervisor.servicelog.index') }}">
                    <select name="type" class="form-select w-auto" onchange="this.form.submit()">
                        <option value="">All</option>
                        <option value="Maintenance" {{ request('type') == 'Maintenance' ? 'selected' : '' }}>Maintenance
                        </option>
                        <option value="Fuel" {{ request('type') == 'Fuel' ? 'selected' : '' }}>Fuel</option>
                    </select>
                </form>
            </div>

            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Vehicle</th>
                            <th>Bus No</th>
                            @if(request('type') !== 'Fuel')
                            <th>Issues</th>
                            @endif
                            @if(request('type') !== 'Maintenance')
                            <th>Fuel Type</th>
                            <th>Quantity</th>
                             @endif
                            <th>Amount</th>
                            <th>Place</th>
                            <th>Done By</th>
                            <th>Opinion</th>
                           <th>Supervisor Comments</th>
                           <th>Busmanager Comments</th>
                           <th>Admin Comments</th>

                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($serviceLogs as $log)
                        <tr>
                            <td>{{ $log->date }}</td>
                            <!-- <td>{{ $log->type }}</td> -->

                            <td>
                              @if ($log->type == 'Maintenance')
                                <span class="badge bg-label-success">Maintenance</span>
                              @else
                                <span class="badge bg-label-secondary">Fuel</span>
                              @endif
                            </td>

                            <td>{{ $log->vehicle->registrationNo ?? 'N/A' }}</td>
                            <td>{{ $log->vehicle->busNo ?? 'N/A' }}</td>
                            @if(request('type') !== 'Fuel')
                            <td
                                style="white-space: normal; word-break: break-word; text-align: left; vertical-align: top; max-width: 500px;">
                                {{ strip_tags($log->issues ?? 'N/A') }}
                            </td>
                            @endif
                            @if(request('type') !== 'Maintenance')
                            <td>{{ $log->fuelType ?? 'N/A' }}</td>
                            <td>{{ $log->quantity ?? 'N/A' }}</td>
                            @endif
                            <td>₹{{ number_format($log->amount, 2) }}</td>
                            <td>{{ $log->place }}</td>
                            <td>{{ $log->doneBy }}</td>
                            <td>{{ $log->opinion}}</td>
                            <td>{{ $log->supervisorcomments ?? 'N/A' }}</td>
                            <td>{{ $log->busmangercomments }}</td>
                            <td>{{ $log->admincomments }}</td>

                            </td>
                            <td>
                                <div class="dropdown text-end">
                                    <button type="button" class="btn btn-sm btn-light rounded-circle p-1"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ti ti-dots-vertical"></i>
                                    </button>

                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                        <!-- Edit -->
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('bussupervisor.servicelog.edit', $log->id) }}">
                                                <i class="ti ti-pencil me-2"></i> Edit
                                            </a>
                                        </li>

                                        <!-- Delete -->
                                        <li>
                                            <form action="{{ route('bussupervisor.servicelog.destroy', $log->id) }}"
                                                method="POST" onsubmit="return confirm('Delete this log?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="dropdown-item text-danger" type="submit">
                                                    <i class="ti ti-trash me-2"></i> Delete
                                                </button>
                                            </form>
                                        </li>

                                        <!-- View Invoice -->
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('bussupervisor.servicelog.download-invoice', $log->id) }}">
                                                <i class="fa-solid fa-receipt me-2"></i> View Invoice
                                            </a>
                                        </li>
                                    </ul>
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
