@extends('layouts.admin.app')

@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header -->
    <div class="row align-items-center mb-4">
      <div class="col-md-6 col-sm-12">
        <h4 class="mb-0">
          <span class="text-muted fw-light">Dashboard / Finance /</span> Student Payments
        </h4>
      </div>
      <div class="col-md-6 col-sm-12 text-md-end text-sm-start mt-sm-2 mt-md-0">
        <button class="btn btn-primary me-2" onclick="location.reload()">
          <i class="ti ti-refresh"></i> Refresh
        </button>
        <a href="{{ route('admin.transport-students.index') }}" class="btn btn-outline-secondary">
          <i class="ti ti-arrow-left"></i> Back to Students
        </a>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger alert-dismissible" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <!-- Main Card -->
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        {{-- <h5 class="mb-0">
          <i class="ti ti-credit-card me-2"></i>Student Payment Details
        </h5> --}}
        <div class="d-flex align-items-center">
          <input type="text" id="paymentSearch" class="form-control form-control-sm me-2" 
                 placeholder="Search payments..." style="width: 250px;">
          <div class="dropdown">
            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" 
                    data-bs-toggle="dropdown" aria-expanded="false">
              <i class="ti ti-filter me-1"></i>Payment Status
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item filter-status" href="#" data-status="">All</a></li>
              <li><a class="dropdown-item filter-status" href="#" data-status="received">Received</a></li>
              <li><a class="dropdown-item filter-status" href="#" data-status="failed">Failed</a></li>
              {{-- <li><a class="dropdown-item filter-status" href="#" data-status="not_received">Not Received</a></li> --}}
            </ul>
          </div>
        </div>
      </div>

      <div class="table-responsive text-nowrap">
        @if($payments->count() > 0)
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th><i class="ti ti-list me-1"></i>Sl No</th>
                <th><i class="ti ti-user me-1"></i>Student</th>
                <th><i class="ti ti-currency-rupee me-1"></i>Amount</th>
                <th><i class="ti ti-circle-check me-1"></i>Status</th>
                <th><i class="ti ti-credit-card me-1"></i>Payment ID</th>
                <th><i class="ti ti-receipt me-1"></i>Booking</th>
                <th><i class="ti ti-webhook me-1"></i>Webhook Events</th>
                <th><i class="ti ti-calendar me-1"></i>Created</th>
                <th><i class="ti ti-dots me-1"></i>Actions</th>
              </tr>
            </thead>
            <tbody id="paymentsTable">
              @foreach ($payments as $payment)
                <tr class="payment-row" data-status="{{ $payment->status }}">
                  <td>
                    <span class="badge bg-label-primary">{{ $loop->iteration }}</span>
                  </td>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar avatar-sm me-2">
                        <span class="avatar-initial rounded-circle bg-label-primary">
                          {{ substr($payment->student->name ?? 'U', 0, 1) }}
                        </span>
                      </div>
                      <div>
                        <h6 class="mb-0">{{ $payment->student->name ?? 'Unknown' }}</h6>
                        <small class="text-muted">ID: {{ $payment->student_id }}</small>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="fw-bold text-success">₹{{ number_format($payment->amount, 2) }}</span>
                  </td>
                  <td>
                    @switch($payment->status)
                      @case('received')
                        <span class="badge bg-label-success">
                          <i class="ti ti-check me-1"></i>Received
                        </span>
                        @break
                      @case('failed')
                        <span class="badge bg-label-danger">
                          <i class="ti ti-x me-1"></i>Failed
                        </span>
                        @break
                      @case('not_received')
                        <span class="badge bg-label-warning">
                          <i class="ti ti-clock me-1"></i>Not Received
                        </span>
                        @break
                      @default
                        <span class="badge bg-label-secondary">{{ ucfirst($payment->status) }}</span>
                    @endswitch
                  </td>
                  <td>
                    @if($payment->razorpay_payment_id)
                      <code class="text-primary">{{ Str::limit($payment->razorpay_payment_id, 15) }}</code>
                      <button class="btn btn-sm btn-outline-secondary ms-1" 
                              onclick="copyToClipboard('{{ $payment->razorpay_payment_id }}')" 
                              title="Copy Payment ID">
                        <i class="ti ti-copy"></i>
                      </button>
                    @else
                      <span class="text-muted">N/A</span>
                    @endif
                  </td>
                  <td>
                    @if($payment->booking_request_id)
                      <a href="#" class="badge bg-label-info" title="View Booking Details">
                        <i class="ti ti-eye me-1"></i>{{ $payment->booking_request_id }}
                      </a>
                    @else
                      <span class="text-muted">No Booking</span>
                    @endif
                  </td>
                  <td>
                    @if ($payment->webhookLogs && $payment->webhookLogs->isNotEmpty())
                      <div class="d-flex align-items-center">
                        <span class="badge bg-label-info me-1">
                          {{ $payment->webhookLogs->count() }}
                        </span>
                        <button class="btn btn-sm btn-outline-primary" 
                                data-bs-toggle="modal" 
                                data-bs-target="#webhookModal{{ $payment->id }}"
                                title="View Webhook Events">
                          <i class="ti ti-webhook"></i>
                        </button>
                      </div>
                    @else
                      <span class="badge bg-label-secondary">No Events</span>
                    @endif
                  </td>
                  <td>
                    <small class="text-muted">
                      {{ $payment->created_at->format('M d, Y') }}<br>
                      {{ $payment->created_at->format('H:i:s') }}
                    </small>
                  </td>
                  <td>
                    <div class="dropdown">
                      <button type="button" class="btn p-0 dropdown-toggle hide-arrow" 
                              data-bs-toggle="dropdown">
                        <i class="ti ti-dots-vertical"></i>
                      </button>
                      <div class="dropdown-menu">
                        <a class="dropdown-item" href="#" 
                           data-bs-toggle="modal" data-bs-target="#paymentModal{{ $payment->id }}">
                          <i class="ti ti-eye me-2"></i>View Details
                        </a>
                        @if($payment->status === 'received')
                          <a class="dropdown-item" href="#">
                            <i class="ti ti-receipt me-2"></i>Generate Receipt
                          </a>
                        @endif
                      </div>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>

          <!-- Pagination -->
          @if($payments->hasPages())
            <div class="card-footer bg-white border-top-0 px-0">
              <nav aria-label="Payment pagination">
                <ul class="pagination justify-content-center m-0">
                  {{-- Previous Page Link --}}
                  @if ($payments->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
                  @else
                    <li class="page-item"><a class="page-link" href="{{ $payments->previousPageUrl() }}" rel="prev">&laquo;</a></li>
                  @endif

                  {{-- Pagination Elements --}}
                  @foreach ($payments->getUrlRange(1, $payments->lastPage()) as $page => $url)
                    @if ($page == $payments->currentPage())
                      <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                    @else
                      <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                  @endforeach

                  {{-- Next Page Link --}}
                  @if ($payments->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $payments->nextPageUrl() }}" rel="next">&raquo;</a></li>
                  @else
                    <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
                  @endif
                </ul>
              </nav>
            </div>
          @endif
        @else
          <div class="text-center py-5">
            <div class="mb-3">
              <i class="ti ti-credit-card-off" style="font-size: 4rem; color: #a8aaae;"></i>
            </div>
            <h5 class="text-muted">No payment records found</h5>
            <p class="text-muted">Payment records will appear here when students make payments.</p>
            <a href="{{ route('admin.transport-students.index') }}" class="btn btn-primary">
              <i class="ti ti-plus me-1"></i>Add New Payment
            </a>
          </div>
        @endif
      </div>
    </div>

    <!-- Payment Detail Modals -->
    @foreach($payments as $payment)
      <!-- Payment Details Modal -->
      <div class="modal fade" id="paymentModal{{ $payment->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">
                <i class="ti ti-credit-card me-2"></i>Payment Details - {{ $payment->student->name ?? 'Unknown' }}
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-md-6">
                  <table class="table table-sm">
                    <tr><td><strong>Student:</strong></td><td>{{ $payment->student->name ?? 'Unknown' }}</td></tr>
                    <tr><td><strong>Amount:</strong></td><td class="text-success fw-bold">₹{{ number_format($payment->amount, 2) }}</td></tr>
                    <tr><td><strong>Type:</strong></td><td><span class="badge bg-label-info">{{ ucfirst($payment->type) }}</span></td></tr>
                    <tr><td><strong>Status:</strong></td><td>
                      @switch($payment->status)
                        @case('received')<span class="badge bg-label-success">Received</span>@break
                        @case('failed')<span class="badge bg-label-danger">Failed</span>@break
                        @default<span class="badge bg-label-warning">{{ ucfirst($payment->status) }}</span>
                      @endswitch
                    </td></tr>
                  </table>
                </div>
                <div class="col-md-6">
                  <table class="table table-sm">
                    <tr><td><strong>Payment ID:</strong></td><td><code>{{ $payment->razorpay_payment_id ?? 'N/A' }}</code></td></tr>
                    <tr><td><strong>Order ID:</strong></td><td><code>{{ $payment->razorpay_order_id ?? 'N/A' }}</code></td></tr>
                    <tr><td><strong>Booking ID:</strong></td><td>{{ $payment->booking_request_id ?? 'N/A' }}</td></tr>
                    <tr><td><strong>Created:</strong></td><td>{{ $payment->created_at->format('Y-m-d H:i:s') }}</td></tr>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Webhook Events Modal -->
      @if($payment->webhookLogs && $payment->webhookLogs->isNotEmpty())
        <div class="modal fade" id="webhookModal{{ $payment->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">
                  <i class="ti ti-webhook me-2"></i>Webhook Events - Payment {{ $payment->id }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="timeline">
                  @foreach($payment->webhookLogs as $log)
                    <div class="timeline-item">
                      <div class="timeline-point 
                        @if($log->status === 'processed') timeline-point-success
                        @elseif($log->status === 'failed') timeline-point-danger
                        @else timeline-point-info @endif">
                      </div>
                      <div class="timeline-event">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                          <h6 class="mb-0">{{ $log->event_type }}</h6>
                          <small class="text-muted">{{ $log->created_at->format('M d, Y H:i:s') }}</small>
                        </div>
                        <p class="text-muted mb-0">Status: 
                          <span class="badge bg-label-{{ $log->status === 'processed' ? 'success' : ($log->status === 'failed' ? 'danger' : 'info') }}">
                            {{ ucfirst($log->status) }}
                          </span>
                        </p>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            </div>
          </div>
        </div>
      @endif
    @endforeach
  </div>
</div>

<!-- JavaScript for enhanced functionality -->
<script>
// Search functionality
document.getElementById('paymentSearch').addEventListener('keyup', function() {
  const filter = this.value.toLowerCase();
  const rows = document.querySelectorAll('.payment-row');
  
  rows.forEach(row => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(filter) ? '' : 'none';
  });
});

// Status filter
document.querySelectorAll('.filter-status').forEach(filter => {
  filter.addEventListener('click', function(e) {
    e.preventDefault();
    const status = this.getAttribute('data-status');
    const rows = document.querySelectorAll('.payment-row');
    
    rows.forEach(row => {
      if (status === '' || row.getAttribute('data-status') === status) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  });
});

// Copy to clipboard function
function copyToClipboard(text) {
  navigator.clipboard.writeText(text).then(function() {
    // Show toast notification
    const toast = document.createElement('div');
    toast.className = 'alert alert-success position-fixed';
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999;';
    toast.textContent = 'Payment ID copied to clipboard!';
    document.body.appendChild(toast);
    
    setTimeout(() => {
      document.body.removeChild(toast);
    }, 2000);
  });
}
</script>

<!-- Custom CSS for timeline -->
<style>
.timeline {
  position: relative;
  padding-left: 30px;
}

.timeline-item {
  position: relative;
  padding-bottom: 20px;
}

.timeline-point {
  position: absolute;
  left: -35px;
  top: 5px;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: #ddd;
}

.timeline-point-success { background: #28a745; }
.timeline-point-danger { background: #dc3545; }
.timeline-point-info { background: #17a2b8; }

.timeline::before {
  content: '';
  position: absolute;
  left: -30px;
  top: 0;
  bottom: 0;
  width: 2px;
  background: #ddd;
}
</style>
@endsection
<!-- To do list tomorrow payment id in webhook logs add filters -->