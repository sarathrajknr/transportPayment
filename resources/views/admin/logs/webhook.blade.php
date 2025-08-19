@extends('layouts.admin.app')

@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="row align-items-center mb-4">
      <div class="col-md-6 col-sm-12">
        <h4 class="mb-0">
          <span class="text-muted fw-light">Dashboard / System /</span> Webhook Logs
        </h4>
      </div>
      <div class="col-md-6 col-sm-12 text-md-end text-sm-start mt-sm-2 mt-md-0">
        <button class="btn btn-primary me-2" onclick="location.reload()">
          <i class="ti ti-refresh"></i> Refresh
        </button>
        {{-- <form method="POST" action="{{ route('admin.webhook-logs.clear') }}" class="d-inline">
          @csrf
          <button type="submit" class="btn btn-warning" onclick="return confirm('Are you sure you want to clear all logs?')">
            <i class="ti ti-trash"></i> Clear Logs
          </button>
        </form> --}}
      </div>
    </div>
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
      <h5 class="card-header d-flex justify-content-between align-items-center">
        <span>Razorpay Webhook Logs</span>
        <input type="text" id="webhookSearch" class="form-control form-control-sm w-25" placeholder="Search...">
      </h5>
      <div class="table-responsive text-nowrap">
        @if($logs->count() > 0)
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>Sl No</th>
                <th>Event Type</th>
                <th>Status</th>
                <th>Received At</th>
                <th>Processed At</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="webhookAccordion">
              @foreach($logs as $log)
                <tr class="webhook-row">
                  <td class="toggle-trigger" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#expand-{{ $log->id }}" aria-expanded="false" aria-controls="expand-{{ $log->id }}">
                    <span class="d-inline-flex align-items-center">
                      {{ $loop->iteration + ($logs->currentPage() - 1) * $logs->perPage() }}.
                      <i class="ti ti-chevron-down toggle-icon ms-2" id="icon-{{ $loop->iteration }}"></i>
                    </span>
                  </td>
                  <td>
                    <span class="badge bg-label-primary">{{ $log->event_type }}</span>
                  </td>
                  <td>
                    @switch($log->status)
                      @case('received')
                        <span class="badge bg-label-info">Received</span>
                        @break
                      @case('processed')
                        <span class="badge bg-label-success">Processed</span>
                        @break
                      @case('failed')
                        <span class="badge bg-label-danger">Failed</span>
                        @if($log->error_message)
                          <button class="btn btn-sm btn-outline-danger ms-1" data-bs-toggle="modal" data-bs-target="#errorModal{{ $log->id }}" title="View Error Details">
                            <i class="ti ti-alert-circle"></i>
                          </button>
                        @endif
                        @break
                      @case('ignored')
                        <span class="badge bg-label-warning">Ignored</span>
                        @if($log->error_message)
                          <button class="btn btn-sm btn-outline-warning ms-1" data-bs-toggle="modal" data-bs-target="#errorModal{{ $log->id }}" title="View Details">
                            <i class="ti ti-info-circle"></i>
                          </button>
                        @endif
                        @break
                      @default
                        <span class="badge bg-label-secondary">{{ $log->status }}</span>
                    @endswitch
                  </td>
                  <td>
                    <small class="text-muted">
                      {{ $log->created_at->format('Y-m-d H:i:s') }}
                    </small>
                  </td>
                  <td>
                    <small class="text-muted">
                      {{ $log->processed_at ? $log->processed_at->format('Y-m-d H:i:s') : 'N/A' }}
                    </small>
                  </td>
                  <td>
                    <div class="dropdown">
                      <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="ti ti-dots-vertical"></i>
                      </button>
                      <div class="dropdown-menu">
                        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#payloadModal{{ $log->id }}">
                          <i class="ti ti-eye me-2"></i> View Details
                        </a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td colspan="6" class="p-0 border-0">
                    <div class="collapse" id="expand-{{ $log->id }}" data-bs-parent="#webhookAccordion">
                      <div class="p-3 custom-bg border-top">
                        @php
                          $payload = $log->payload;
                          $eventType = $log->event_type;
                        @endphp
                        
                        {{-- Quick Preview --}}
                        <div class="row">
                          <div class="col-md-6">
                            <span class="fw-semibold text-muted">Event:</span>
                            <span class="text-dark">{{ ucfirst(str_replace('.', ' ', $eventType)) }}</span>
                          </div>
                          <div class="col-md-6">
                            <span class="fw-semibold text-muted">Processing Time:</span>
                            <span class="text-dark">
                              @if($log->processed_at)
                                {{ $log->created_at->diffInSeconds($log->processed_at) }} seconds
                              @else
                                Not processed yet
                              @endif
                            </span>
                          </div>
                        </div>
                        
                        {{-- Payment Info (if available) --}}
                        @if(isset($payload['payload']['payment']['entity']) && str_contains($eventType, 'payment'))
                          @php $payment = $payload['payload']['payment']['entity']; @endphp
                          <div class="row mt-2">
                            <div class="col-md-6">
                              <span class="fw-semibold text-muted">Payment ID:</span>
                              <span class="text-dark"><code>{{ $payment['id'] ?? 'N/A' }}</code></span>
                            </div>
                            <div class="col-md-6">
                              <span class="fw-semibold text-muted">Amount:</span>
                              <span class="text-success fw-bold">₹{{ isset($payment['amount']) ? number_format($payment['amount'] / 100, 2) : 'N/A' }}</span>
                            </div>
                          </div>
                        @endif
                        
                        {{-- Error Info (if failed) --}}
                        @if($log->error_message)
                          <div class="row mt-2">
                            <div class="col-12">
                              <span class="fw-semibold text-muted">Error:</span>
                              <span class="text-danger">{{ $log->error_message }}</span>
                            </div>
                          </div>
                        @endif
                      </div>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>

          <!-- Pagination -->
          @if($logs->hasPages())
          <div class="card-footer bg-white border-top-0 px-0">
            <nav aria-label="Webhook pagination">
              <ul class="pagination justify-content-center m-0">
                {{-- Previous Page Link --}}
                @if ($logs->onFirstPage())
                  <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
                @else
                  <li class="page-item"><a class="page-link" href="{{ $logs->previousPageUrl() }}" rel="prev">&laquo;</a></li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($logs->getUrlRange(1, $logs->lastPage()) as $page => $url)
                  @if ($page == $logs->currentPage())
                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                  @else
                    <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                  @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($logs->hasMorePages())
                  <li class="page-item"><a class="page-link" href="{{ $logs->nextPageUrl() }}" rel="next">&raquo;</a></li>
                @else
                  <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
                @endif
              </ul>
            </nav>
          </div>
          @endif
        @else
          <div class="text-center py-4">
            <i class="ti ti-file-unknown ti-lg text-muted mb-3"></i>
            <h5 class="text-muted">No webhook logs found</h5>
            <p class="text-muted">Webhook logs will appear here when Razorpay sends webhook events to your application.</p>
          </div>
        @endif
      </div>
    </div>
    <!-- Modals for payload and error details -->
    @foreach($logs as $log)
      <!-- Payload Modal -->
      <div class="modal fade" id="payloadModal{{ $log->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">
                <i class="ti ti-webhook me-2"></i>Webhook Details - {{ ucfirst(str_replace('.', ' ', $log->event_type)) }}
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              @php
                $payload = $log->payload;
                $eventType = $log->event_type;
              @endphp

              {{-- Event Summary --}}
              <div class="card mb-3">
                <div class="card-header">
                  <h6 class="mb-0"><i class="ti ti-info-circle me-2"></i>Event Summary</h6>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <strong>Event Type:</strong><br>
                      <span class="badge bg-label-primary">{{ $eventType }}</span>
                    </div>
                    <div class="col-md-6">
                      <strong>Status:</strong><br>
                      @switch($log->status)
                        @case('received')
                          <span class="badge bg-label-info">Received</span>
                          @break
                        @case('processed')
                          <span class="badge bg-label-success">Processed Successfully</span>
                          @break
                        @case('failed')
                          <span class="badge bg-label-danger">Failed</span>
                          @break
                        @case('ignored')
                          <span class="badge bg-label-warning">Ignored</span>
                          @break
                        @default
                          <span class="badge bg-label-secondary">{{ ucfirst($log->status) }}</span>
                      @endswitch
                    </div>
                  </div>
                </div>
              </div>

              {{-- Payment Details (for payment events) --}}
              @if(isset($payload['payload']['payment']['entity']) && str_contains($eventType, 'payment'))
                @php
                  $payment = $payload['payload']['payment']['entity'];
                @endphp
                <div class="card mb-3">
                  <div class="card-header">
                    <h6 class="mb-0"><i class="ti ti-credit-card me-2"></i>Payment Information</h6>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-sm">
                        <tr>
                          <td><strong>Payment ID:</strong></td>
                          <td><code>{{ $payment['id'] ?? 'N/A' }}</code></td>
                        </tr>
                        @if(isset($payment['order_id']))
                        <tr>
                          <td><strong>Order ID:</strong></td>
                          <td><code>{{ $payment['order_id'] }}</code></td>
                        </tr>
                        @endif
                        @if(isset($payment['amount']))
                        <tr>
                          <td><strong>Amount:</strong></td>
                          <td><span class="fw-bold text-success">₹{{ number_format($payment['amount'] / 100, 2) }}</span></td>
                        </tr>
                        @endif
                        @if(isset($payment['status']))
                        <tr>
                          <td><strong>Payment Status:</strong></td>
                          <td>
                            @switch($payment['status'])
                              @case('captured')
                                <span class="badge bg-label-success">Payment Captured</span>
                                @break
                              @case('failed')
                                <span class="badge bg-label-danger">Payment Failed</span>
                                @break
                              @default
                                <span class="badge bg-label-secondary">{{ ucfirst($payment['status']) }}</span>
                            @endswitch
                          </td>
                        </tr>
                        @endif
                        @if(isset($payment['method']))
                        <tr>
                          <td><strong>Payment Method:</strong></td>
                          <td>{{ ucfirst($payment['method']) }}</td>
                        </tr>
                        @endif
                        @if(isset($payment['created_at']))
                        <tr>
                          <td><strong>Payment Time:</strong></td>
                          <td>{{ date('Y-m-d H:i:s', $payment['created_at']) }}</td>
                        </tr>
                        @endif
                      </table>
                    </div>
                  </div>
                </div>
              @endif

              {{-- Refund Details (for refund events) --}}
              @if(isset($payload['payload']['refund']['entity']) && str_contains($eventType, 'refund'))
                @php
                  $refund = $payload['payload']['refund']['entity'];
                @endphp
                <div class="card mb-3">
                  <div class="card-header">
                    <h6 class="mb-0"><i class="ti ti-arrow-back me-2"></i>Refund Information</h6>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-sm">
                        <tr>
                          <td><strong>Refund ID:</strong></td>
                          <td><code>{{ $refund['id'] ?? 'N/A' }}</code></td>
                        </tr>
                        @if(isset($refund['payment_id']))
                        <tr>
                          <td><strong>Original Payment ID:</strong></td>
                          <td><code>{{ $refund['payment_id'] }}</code></td>
                        </tr>
                        @endif
                        @if(isset($refund['amount']))
                        <tr>
                          <td><strong>Refund Amount:</strong></td>
                          <td><span class="fw-bold text-warning">₹{{ number_format($refund['amount'] / 100, 2) }}</span></td>
                        </tr>
                        @endif
                        @if(isset($refund['status']))
                        <tr>
                          <td><strong>Refund Status:</strong></td>
                          <td><span class="badge bg-label-warning">{{ ucfirst($refund['status']) }}</span></td>
                        </tr>
                        @endif
                      </table>
                    </div>
                  </div>
                </div>
              @endif

              {{-- Webhook Metadata --}}
              <div class="card mb-3">
                <div class="card-header">
                  <h6 class="mb-0"><i class="ti ti-server me-2"></i>Webhook Metadata</h6>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-sm">
                      <tr>
                        <td><strong>Webhook ID:</strong></td>
                        <td>{{ $log->id }}</td>
                      </tr>
                      <tr>
                        <td><strong>Received At:</strong></td>
                        <td>{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                      </tr>
                      @if($log->processed_at)
                      <tr>
                        <td><strong>Processed At:</strong></td>
                        <td>{{ $log->processed_at->format('Y-m-d H:i:s') }}</td>
                      </tr>
                      @endif
                      <tr>
                        <td><strong>Processing Time:</strong></td>
                        <td>
                          @if($log->processed_at)
                            {{ $log->created_at->diffInSeconds($log->processed_at) }} seconds
                          @else
                            Not processed yet
                          @endif
                        </td>
                      </tr>
                    </table>
                  </div>
                </div>
              </div>

              {{-- Raw Data (for developers) --}}
              <div class="card">
                {{-- <div class="card-header">
                  <div class="d-flex justify-content-between align-items-center"> --}}
                    {{-- <h6 class="mb-0"><i class="ti ti-code me-2"></i>Raw Data (Technical)</h6>
                    <button class="btn btn-sm btn-outline-secondary" onclick="toggleRawData({{ $log->id }})" id="toggleBtn{{ $log->id }}">
                      <i class="ti ti-eye"></i> Show
                    </button> --}}
                  {{-- </div>
                </div> --}}
                <div class="card-body" id="rawData{{ $log->id }}" style="display: none;">
                  <pre><code style="font-size: 12px;">{{ json_encode($payload, JSON_PRETTY_PRINT) }}</code></pre>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Error Modal -->
      @if($log->error_message)
        <div class="modal fade" id="errorModal{{ $log->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Error Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="alert alert-danger">
                  {{ $log->error_message }}
                </div>
              </div>
            </div>
          </div>
        </div>
      @endif
    @endforeach
  </div>
</div>

<script>
// Toggle raw data display
function toggleRawData(logId) {
  const rawDataDiv = document.getElementById('rawData' + logId);
  const toggleBtn = document.getElementById('toggleBtn' + logId);
  
  if (rawDataDiv.style.display === 'none') {
    rawDataDiv.style.display = 'block';
    toggleBtn.innerHTML = '<i class="ti ti-eye-off"></i> Hide';
  } else {
    rawDataDiv.style.display = 'none';
    toggleBtn.innerHTML = '<i class="ti ti-eye"></i> Show';
  }
}

// Toggle accordion chevron icons
document.addEventListener('DOMContentLoaded', function() {
  const toggleTriggers = document.querySelectorAll('.toggle-trigger');
  
  toggleTriggers.forEach(trigger => {
    trigger.addEventListener('click', function() {
      const target = this.getAttribute('data-bs-target');
      const icon = this.querySelector('.toggle-icon');
      
      // Wait a bit for the collapse to start animating
      setTimeout(() => {
        const targetElement = document.querySelector(target);
        if (targetElement && targetElement.classList.contains('show')) {
          icon.style.transform = 'rotate(180deg)';
        } else {
          icon.style.transform = 'rotate(0deg)';
        }
      }, 50);
    });
  });
  
  // Search functionality
  const searchInput = document.getElementById('webhookSearch');
  if (searchInput) {
    searchInput.addEventListener('keyup', function() {
      const filter = this.value.toLowerCase();
      const rows = document.querySelectorAll('.webhook-row');
      
      rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(filter)) {
          row.style.display = '';
          // Also show the corresponding collapse row
          const nextRow = row.nextElementSibling;
          if (nextRow && nextRow.querySelector('.collapse')) {
            nextRow.style.display = '';
          }
        } else {
          row.style.display = 'none';
          // Also hide the corresponding collapse row
          const nextRow = row.nextElementSibling;
          if (nextRow && nextRow.querySelector('.collapse')) {
            nextRow.style.display = 'none';
          }
        }
      });
    });
  }
});
</script>
@endsection
