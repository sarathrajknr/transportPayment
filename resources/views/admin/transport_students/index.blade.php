
@extends('layouts.admin.app')

@section('content')
@php
    // Clear session data so register form is always fresh when coming from index
    session()->forget('transport_student_form');
@endphp
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="row align-items-center mb-4">
      <div class="col-md-6 col-sm-12">
        <h4 class="mb-0">
          <span class="text-muted fw-light">Dashboard /</span> Transport Students
        </h4>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
      <h5 class="card-header d-flex justify-content-between align-items-center">
        <span>Transport Students Interest</span>
        <input type="text" id="studentSearch" class="form-control form-control-sm w-25" placeholder="Search...">
      </h5>
      <div class="table-responsive text-nowrap">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>Serial</th>
              <th>Name</th>
              <th>Admission No</th>
              <th>Phone</th>
              <th>Address</th>
              <th>Branch</th>
              <th>Course</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="studentAccordion">
            @foreach($students as $student)
              <tr class="student-row">
                <td class="toggle-trigger" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#expand-{{ $student->id }}" aria-expanded="false" aria-controls="expand-{{ $student->id }}">
                  <span class="d-inline-flex align-items-center">
                    {{ $loop->iteration }}
                    <i class="ti ti-chevron-down toggle-icon ms-2" id="icon-{{ $student->id }}"></i>
                  </span>
                </td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->admission_no ?? '-' }}</td>
                <td>{{ $student->phone }}</td>
                <td>{{ $student->address ?? '-' }}</td>
                <td>{{ $student->branch }}</td>
                <td>{{ $student->course }}</td>
                <td>
                  <a href="{{ route('admin.transport-students.show', $student->id) }}" class="btn btn-info waves-effect waves-light">
                    <i class="ti ti-eye me-1"></i> View
                  </a>
                </td>
              </tr>
              <tr>
                <td colspan="8" class="p-0 border-0">
                  <div class="collapse" id="expand-{{ $student->id }}" data-bs-parent="#studentAccordion">
                    <div class="p-3 custom-bg border-top">
                      <span class="fw-semibold text-muted">Email:</span>
                      <span class="text-dark">{{ $student->email ?? 'N/A' }}</span>
                      <br>
                      <span class="fw-semibold text-muted">Quota:</span>
                      <span class="text-dark">{{ $student->quota ?? 'N/A' }}</span>
                      <br>
                      <span class="fw-semibold text-muted">Category:</span>
                      <span class="text-dark">{{ $student->category ?? 'N/A' }}</span>
                      <br>
                      <span class="fw-semibold text-muted">Semester:</span>
                      <span class="text-dark">{{ $student->semester ?? 'N/A' }}</span>
                    </div>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      {{-- Pagination --}}
      @if($students->hasPages())
        <div class="card-footer">
          <nav aria-label="Student pagination">
            <ul class="pagination justify-content-center m-0">
              {{-- Previous Page Link --}}
              @if ($students->onFirstPage())
                <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
              @else
                <li class="page-item"><a class="page-link" href="{{ $students->appends(request()->query())->previousPageUrl() }}" rel="prev">&laquo;</a></li>
              @endif

              {{-- Pagination Elements --}}
              @foreach ($students->appends(request()->query())->getUrlRange(1, $students->lastPage()) as $page => $url)
                @if ($page == $students->currentPage())
                  <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                  <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endif
              @endforeach

              {{-- Next Page Link --}}
              @if ($students->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $students->appends(request()->query())->nextPageUrl() }}" rel="next">&raquo;</a></li>
              @else
                <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
              @endif
            </ul>
          </nav>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.getElementById('studentSearch').addEventListener('input', function () {
    const val = this.value.toLowerCase();
    document.querySelectorAll('.student-row').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(val) ? '' : 'none';
    });
  });
</script>
@endpush