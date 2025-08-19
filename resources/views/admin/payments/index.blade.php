@extends('layouts.admin.app')

@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header Section -->
    <div class="row align-items-center mb-4">
      <div class="col-md-6 col-sm-12">
        <h4 class="mb-0">
          <span class="text-muted fw-light">Dashboard / Students /</span> Student Payments
        </h4>
      </div>
      <div class="col-md-6 col-sm-12 text-md-end text-sm-start mt-sm-2 mt-md-0">
        <button class="btn btn-primary me-2" onclick="location.reload()">
          <i class="ti ti-refresh"></i> Refresh
        </button>
        <button class="btn btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#filtersCollapse" aria-expanded="false">
          <i class="ti ti-filter"></i> Filters
        </button>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Advanced Filters Card -->
    <div class="collapse mb-4" id="filtersCollapse">
      <div class="card">
        <div class="card-header">
          <h5 class="mb-0">
            <i class="ti ti-filter me-2"></i>Advanced Filters
          </h5>
        </div>
        <div class="card-body">
          <form method="GET" action="{{ route('admin.payments.index') }}" id="filterForm">
            <div class="row g-3">
              <!-- Student Name Filter -->
              <div class="col-md-3">
                <label class="form-label fw-semibold">Student Name</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="ti ti-user"></i></span>
                  <input type="text" 
                         class="form-control" 
                         name="student_name" 
                         value="{{ request('student_name') }}" 
                         placeholder="Search by name...">
                </div>
              </div>

              <!-- Payment Status Filter -->
              <div class="col-md-3">
                <label class="form-label fw-semibold">Payment Status</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="ti ti-credit-card"></i></span>
                  <select class="form-select" name="payment_status">
                    <option value="">All Statuses</option>
                    <option value="received" {{ request('payment_status') == 'received' ? 'selected' : '' }}>
                      Received
                    </option>
                    <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>
                      Failed
                    </option>
                    <option value="not_received" {{ request('payment_status') == 'not_received' ? 'selected' : '' }}>
                      Not Received
                    </option>
                    <option value="authorized" {{ request('payment_status') == 'authorized' ? 'selected' : '' }}>
                      Authorized
                    </option>
                  </select>
                </div>
              </div>

              <!-- Branch Filter -->
              <div class="col-md-3">
                <label class="form-label fw-semibold">Branch</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="ti ti-building"></i></span>
                  <select class="form-select" name="branch">
                    <option value="">All Branches</option>
                    @php
                      $branches = collect($payments->items())->map(function($payment) {
                        return $payment->student->branch ?? null;
                      })->filter()->unique()->sort();
                    @endphp
                    @foreach($branches as $branch)
                      <option value="{{ $branch }}" {{ request('branch') == $branch ? 'selected' : '' }}>
                        {{ $branch }}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>

              <!-- Batch Filter -->
              <div class="col-md-3">
                <label class="form-label fw-semibold">Batch Year</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                  <select class="form-select" name="batch">
                    <option value="">All Batches</option>
                    @php
                      $batches = collect($payments->items())->map(function($payment) {
                        return $payment->student->created_at ? $payment->student->created_at->format('Y') : null;
                      })->filter()->unique()->sort()->reverse();
                    @endphp
                    @foreach($batches as $batch)
                      <option value="{{ $batch }}" {{ request('batch') == $batch ? 'selected' : '' }}>
                        {{ $batch }} - {{ $batch + 1 }}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>

              <!-- Refund Status Filter -->
              <div class="col-md-3">
                <label class="form-label fw-semibold">Refund Status</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="ti ti-arrow-back"></i></span>
                  <select class="form-select" name="refund_status">
                    <option value="">All Refund Status</option>
                    <option value="not_requested" {{ request('refund_status') == 'not_requested' ? 'selected' : '' }}>
                      No Refund
                    </option>
                    <option value="requested" {{ request('refund_status') == 'requested' ? 'selected' : '' }}>
                      Refund Requested
                    </option>
                    <option value="processing" {{ request('refund_status') == 'processing' ? 'selected' : '' }}>
                      Processing
                    </option>
                    <option value="refunded" {{ request('refund_status') == 'refunded' ? 'selected' : '' }}>
                      Refunded
                    </option>
                    <option value="failed" {{ request('refund_status') == 'failed' ? 'selected' : '' }}>
                      Refund Failed
                    </option>
                  </select>
                </div>
              </div>

              <!-- Amount Range Filter -->
              <div class="col-md-3">
                <label class="form-label fw-semibold">Amount Range</label>
                <div class="input-group">
                  <span class="input-group-text">₹</span>
                  <input type="number" 
                         class="form-control" 
                         name="amount_min" 
                         value="{{ request('amount_min') }}" 
                         placeholder="Min">
                  <input type="number" 
                         class="form-control" 
                         name="amount_max" 
                         value="{{ request('amount_max') }}" 
                         placeholder="Max">
                </div>
              </div>

              <!-- Date Range Filter -->
              <div class="col-md-3">
                <label class="form-label fw-semibold">Payment Date</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                  <input type="date" 
                         class="form-control" 
                         name="date_from" 
                         value="{{ request('date_from') }}">
                  <input type="date" 
                         class="form-control" 
                         name="date_to" 
                         value="{{ request('date_to') }}">
                </div>
              </div>

              <!-- Payment Type Filter -->
              <div class="col-md-3">
                <label class="form-label fw-semibold">Payment Type</label>
                <div class="input-group">
                  <span class="input-group-text"><i class="ti ti-credit-card"></i></span>
                  <select class="form-select" name="payment_type">
                    <option value="">All Types</option>
                    <option value="online" {{ request('payment_type') == 'online' ? 'selected' : '' }}>
                      Online
                    </option>
                    <option value="offline" {{ request('payment_type') == 'offline' ? 'selected' : '' }}>
                      Offline
                    </option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Filter Buttons -->
            <div class="row mt-4">
              <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <button type="submit" class="btn btn-primary me-2">
                      <i class="ti ti-search me-1"></i>Apply Filters
                    </button>
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">
                      <i class="ti ti-refresh me-1"></i>Clear All
                    </a>
                  </div>
                  
                  <!-- Results Counter -->
                  <div class="text-muted">
                    <small>
                      <i class="ti ti-file-text me-1"></i>
                      Showing {{ $payments->firstItem() ?? 0 }} to {{ $payments->lastItem() ?? 0 }} 
                      of {{ $payments->total() }} results
                    </small>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Payments Table Card -->
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
          <i class="ti ti-credit-card me-2"></i>Student Payments
          @if(request()->hasAny(['student_name', 'payment_status', 'branch', 'batch', 'refund_status']))
            <span class="badge bg-label-primary ms-2">
              <i class="ti ti-filter me-1"></i>Filtered
            </span>
          @endif
        </h5>
        
        <!-- Quick Search Only -->
        <div class="d-flex align-items-center gap-2">
          <input type="text" 
                 id="quickSearch" 
                 class="form-control form-control-sm" 
                 style="width: 250px;" 
                 placeholder="Quick search...">
          
          {{-- Export Button Commented Out
          <div class="dropdown">
            <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
              <i class="ti ti-download me-1"></i>Export
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#"><i class="ti ti-file-excel me-2"></i>Excel</a></li>
              <li><a class="dropdown-item" href="#"><i class="ti ti-file-type-pdf me-2"></i>PDF</a></li>
            </ul>
          </div>
          --}}
        </div>
      </div>

      <div class="table-responsive text-nowrap">
        <table class="table">
          <thead>
            <tr>
              <th>Sl No</th>
              <th>Student Name</th>
              <th>Payment ID</th>
              <th>Amount</th>
              <th>Type</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="paymentsTable">
            @forelse ($payments as $payment)
              <tr class="payment-row" data-status="{{ $payment->status }}" data-refund-status="{{ $payment->refund_status }}">
                <td class="toggle-trigger" style="cursor: pointer;"
                    data-bs-toggle="collapse"
                    data-bs-target="#expand-{{ $payment->id }}"
                    aria-expanded="false"
                    aria-controls="expand-{{ $payment->id }}">
                  <span class="d-inline-flex align-items-center">
                    {{ $loop->iteration + ($payments->currentPage() - 1) * $payments->perPage() }}.
                    
                    {{-- Refund Icon Indicator --}}
                    @if($payment->refund_status !== 'not_requested')
                      <i class="ti ti-arrow-back-up text-danger ms-1" 
                         title="Refund Status: {{ ucwords(str_replace('_', ' ', $payment->refund_status)) }}"
                         data-bs-toggle="tooltip"></i>
                    @endif
                    
                    <i class="ti ti-chevron-down toggle-icon ms-2" id="icon-{{ $payment->id }}"></i>
                  </span>
                </td>
                <td>
                  <div>
                    <h6 class="mb-0">{{ $payment->student->name ?? 'Unknown' }}</h6>
                    @if($payment->student->admission_no)
                      <small class="text-muted">{{ $payment->student->admission_no }}</small>
                    @endif
                    @if($payment->student->branch)
                      <div><small class="text-muted">{{ $payment->student->branch }}</small></div>
                    @endif
                  </div>
                </td>
                <td>
                  <code>VJEC-TR-P-{{ str_pad($payment->id, 3, '0', STR_PAD_LEFT) }}</code>
                </td>
                <td>
                  <span class="fw-semibold">₹{{ number_format($payment->amount, 2) }}</span>
                </td>
                <td>
                  @if($payment->type === 'online')
                    <span class="badge bg-label-info"><i class="ti ti-world me-1"></i>Online</span>
                  @else
                    <span class="badge bg-label-secondary"><i class="ti ti-cash me-1"></i>Offline</span>
                  @endif
                </td>
                {{-- Update the status column in your payments table --}}
                <td>
                  @switch($payment->status)
                    @case('received')
                      <span class="badge bg-label-success"><i class="ti ti-check me-1"></i>Received</span>
                      @break
                    @case('failed')
                      <span class="badge bg-label-danger"><i class="ti ti-x me-1"></i>Failed</span>
                      {{-- @if($payment->failure_reason)
                        <br><small class="text-muted" title="{{ $payment->failure_reason }}">
                          {{ Str::limit($payment->failure_reason, 30) }}
                        </small>
                      @endif --}}
                      @break
                    @case('authorized')
                      <span class="badge bg-label-warning"><i class="ti ti-clock me-1"></i>Authorized</span>
                      @break
                    @case('not_received')
                      <span class="badge bg-label-warning"><i class="ti ti-clock me-1"></i>Not Received</span>
                      @break
                    @default
                      <span class="badge bg-label-secondary">{{ ucfirst($payment->status) }}</span>
                  @endswitch
                  
                  {{-- Refund Status Badge --}}
                  @if($payment->refund_status !== 'not_requested')
                    <br>
                    @switch($payment->refund_status)
                      @case('requested')
                        <span class="badge bg-warning mt-1"><i class="ti ti-clock me-1"></i>Refund Requested</span>
                        @break
                      @case('processing')
                        <span class="badge bg-info mt-1"><i class="ti ti-loader me-1"></i>Processing</span>
                        @break
                      @case('refunded')
                        <span class="badge bg-info mt-1"><i class="ti ti-check me-1"></i>Refunded</span>
                        @break
                      @case('failed')
                        <span class="badge bg-dark mt-1"><i class="ti ti-x me-1"></i>Refund Failed</span>
                        @break
                    @endswitch
                  @endif
                </td>
                <td>
                  <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                      <i class="ti ti-dots-vertical"></i>
                    </button>
                    <div class="dropdown-menu">
                      <a class="dropdown-item" href="{{ route('admin.payments.show', $payment->id) }}">
                        <i class="ti ti-eye me-2"></i> View Details
                      </a>
                      {{-- @if($payment->status === 'received' && $payment->refund_status === 'not_requested')
                        <a class="dropdown-item text-warning" href="#">
                          <i class="ti ti-arrow-back me-2"></i> Initiate Refund
                        </a>
                      @endif --}}
                    </div>
                  </div>
                </td>
              </tr>

              <tr>
  <td colspan="7" class="p-0 border-0">
    <div class="collapse" id="expand-{{ $payment->id }}" data-bs-parent="#paymentsTable">
      <div class="p-3 border-top">
        <div class="row g-3">
          <div class="col-md-3">
            <strong class="text-muted">Course/Semester:</strong>
            <div>{{ $payment->student->course ?? 'N/A' }}</div>
          </div>
          <div class="col-md-3">
            <strong class="text-muted">Branch:</strong>
            <div>{{ $payment->student->branch ?? 'N/A' }}</div>
          </div>
          <div class="col-md-3">
            <strong class="text-muted">Batch:</strong>
            <div>
              @if($payment->student->created_at)
                {{ $payment->student->created_at->format('Y') }} - {{ $payment->student->created_at->addYear()->format('Y') }}
              @else
                N/A
              @endif
            </div>
          </div>
          <div class="col-md-3">
            <strong class="text-muted">Email:</strong>
            <div>{{ $payment->student->email ?? 'N/A' }}</div>
          </div>
          <div class="col-md-3">
            <strong class="text-muted">Phone:</strong>
            <div>{{ $payment->student->phone ?? 'N/A' }}</div>
          </div>
          <div class="col-md-3">
            <strong class="text-muted">Payment Date:</strong>
            <div>{{ $payment->created_at->format('M d, Y H:i') }}</div>
          </div>
          
          {{-- ✅ Add failure reason here for failed payments --}}
            @if($payment->status === 'failed')
              <div class="col-md-6">
                <strong class="text-muted">Failure Reason:</strong>
                <div class="text-danger" style="word-wrap: break-word; white-space: normal; max-width: 100%;">
                  @if($payment->failure_reason)
                    {{ $payment->failure_reason }}
                  @elseif($payment->notes)
                    @php
                      $notes = json_decode($payment->notes, true);
                      $failureReason = $notes['failure_details']['error_description'] ?? 
                                    $notes['failure_details']['failure_reason'] ?? 
                                    'Payment processing failed';
                    @endphp
                    {{ $failureReason }}
                  @else
                    Payment processing failed
                  @endif
                </div>
              </div>
            @endif
          
          {{-- ✅ Add refund information --}}
          @if($payment->refund_amount)
            <div class="col-md-3">
              <strong class="text-muted">Refund Amount:</strong>
              <div class="text-warning fw-semibold">₹{{ number_format($payment->refund_amount, 2) }}</div>
            </div>
          @endif
          
          @if($payment->refund_reason)
            <div class="col-md-3">
              <strong class="text-muted">Refund Reason:</strong>
              <div>{{ $payment->refund_reason }}</div>
            </div>
          @endif
          
          {{-- ✅ Add Razorpay details for online payments --}}
          @if($payment->type === 'online')
            <div class="col-md-6">
              <strong class="text-muted">Payment Details:</strong>
              <div>
                @if($payment->razorpay_payment_id)
                  <small class="d-block">Payment ID: <code>{{ $payment->razorpay_payment_id }}</code></small>
                @endif
                @if($payment->razorpay_order_id)
                  <small class="d-block">Order ID: <code>{{ $payment->razorpay_order_id }}</code></small>
                @endif
                @if($payment->razorpay_signature)
                  <small class="d-block text-success">
                    <i class="ti ti-shield-check me-1"></i>Signature Verified
                  </small>
                @endif
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>
  </td>
</tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-5">
                  <div class="d-flex flex-column align-items-center">
                    <i class="ti ti-file-x ti-xl text-muted mb-3"></i>
                    <h5 class="text-muted">No payments found</h5>
                    <p class="text-muted">Try adjusting your filters or search criteria</p>
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-primary">
                      <i class="ti ti-refresh me-1"></i>Clear Filters
                    </a>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
        
        <!-- Pagination -->
        @if($payments->hasPages())
        <div class="card-footer">
          <nav aria-label="Payment pagination">
            <ul class="pagination justify-content-center m-0">
              {{-- Previous Page Link --}}
              @if ($payments->onFirstPage())
                <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
              @else
                <li class="page-item"><a class="page-link" href="{{ $payments->appends(request()->query())->previousPageUrl() }}" rel="prev">&laquo;</a></li>
              @endif

              {{-- Pagination Elements --}}
              @foreach ($payments->appends(request()->query())->getUrlRange(1, $payments->lastPage()) as $page => $url)
                @if ($page == $payments->currentPage())
                  <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                  <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endif
              @endforeach

              {{-- Next Page Link --}}
              @if ($payments->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $payments->appends(request()->query())->nextPageUrl() }}" rel="next">&raquo;</a></li>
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
</div>

@push('styles')
<style>
  /* Basic theme-compatible styling */
  .toggle-icon {
    transition: transform 0.3s ease;
  }
  .rotate {
    transform: rotate(-90deg);
  }
  
  /* Ensure compatibility with both light and dark themes */
  [data-bs-theme="dark"] .card,
  [data-bs-theme="dark"] .table {
    background-color: var(--bs-dark);
    color: var(--bs-light);
  }
  
  [data-bs-theme="light"] .card,
  [data-bs-theme="light"] .table {
    background-color: var(--bs-light);
    color: var(--bs-dark);
  }
  
  /* Simple table styling */
  .table th {
    font-weight: 600;
    border-bottom: 1px solid var(--bs-border-color);
  }
  
  .table td {
    vertical-align: middle;
  }
</style>
@endpush

@push('scripts')
<script>
  // Quick search functionality
  document.getElementById('quickSearch').addEventListener('input', function () {
    const val = this.value.toLowerCase();
    document.querySelectorAll('.payment-row').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(val) ? '' : 'none';
    });
  });

  // Toggle functionality for expand/collapse
  document.querySelectorAll('.toggle-trigger').forEach(trigger => {
    const icon = trigger.querySelector('.toggle-icon');
    const collapseId = trigger.getAttribute('data-bs-target');
    const collapseEl = document.querySelector(collapseId);

    if (collapseEl) {
      collapseEl.addEventListener('show.bs.collapse', () => {
        icon.classList.add('rotate');
      });

      collapseEl.addEventListener('hide.bs.collapse', () => {
        icon.classList.remove('rotate');
      });
    }
  });

  // Initialize tooltips
  document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });
</script>
@endpush
@endsection