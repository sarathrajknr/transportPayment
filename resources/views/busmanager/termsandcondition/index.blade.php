@extends('layouts.busmanager.app')
@section('content')

  <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row align-items-center mb-4">
            <div class="col-md-6 col-sm-12">
                <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration/</span>TermsAndConditions</h4>

            </div>
            <div class="col-md-6 col-sm-12 text-md-end text-sm-start mt-sm-2 mt-md-0">
                <a href="{{ url('admin/termsandcondition/create')}}" class="btn btn-primary">+ Add New</a>
            </div>
        </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif



 <div class="card">
                <h5 class="card-header">Table Basic</h5>
                <div class="table-responsive text-nowrap">
                  <table class="table">

                     <thead>
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach($terms as $route)
                            <tr>
                                <td>
                                    
                                    <strong>{{ $route->title }}</strong>
                                </td>
                                <td style="white-space: normal; word-break: break-word; text-align: left; vertical-align: top; max-width: 500px;">
                                    {{ strip_tags($route->description) }}
                                </td>
                                <td>
                                    @if ($route->status == 1)
                                        <span class="badge bg-label-success">Active</span>
                                    @else
                                        <span class="badge bg-label-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $route->date }}</strong>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="ti ti-dots-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('admin.termsandcondition.edit', $route->id) }}">
                                                <i class="ti ti-pencil me-2"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.termsandcondition.destroy', $route->id) }}" method="POST" onsubmit="return confirm('Delete this Terms and conditions?')">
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
                        @endforeach
                    </tbody>
                  </table>
                </div>
              </div>


</div>
</div>
@endsection
