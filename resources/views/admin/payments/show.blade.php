@extends('layouts.admin.app')

@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <!-- Breadcrumbs and Action Buttons -->
    <div class="row align-items-center mb-4">
      <div class="col-md-6 col-sm-12">
        <h4 class="mb-0">
          <span class="text-muted fw-light">Dashboard / Students / Payments /</span> Payment Details
        </h4>
      </div>
      <div class="col-md-6 col-sm-12 text-md-end text-sm-start mt-sm-2 mt-md-0">
        <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">
          <i class="ti ti-arrow-left"></i> Back
        </a>
        @if($payment->status === 'received' && $payment->refund_status === 'not_requested')
          <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#refundModal">
            <i class="ti ti-arrow-back"></i> Initiate Refund
          </button>
        @endif
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Payment Summary Card -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0"><i class="ti ti-credit-card me-2"></i>Payment Summary</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-3">
            <label class="form-label fw-semibold text-muted">Payment ID</label>
            <p class="mb-0">
              <code class="fs-6">VJEC-TR-P-{{ str_pad($payment->id, 3, '0', STR_PAD_LEFT) }}</code>
            </p>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold text-muted">Amount</label>
            <p class="mb-0 fs-4 fw-bold text-success">₹{{ number_format($payment->amount, 2) }}</p>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold text-muted">Created At</label>
            <p class="mb-0">{{ $payment->created_at->format('M d, Y H:i') }}</p>
          </div>
          <div class="col-md-3">
            <label class="form-label fw-semibold text-muted">Status</label>
            <p class="mb-0">
              @switch($payment->status)
                @case('received')
                  <span class="badge bg-label-success fs-6"><i class="ti ti-check me-1"></i>Received</span>
                  @break
                @case('failed')
                  <span class="badge bg-label-danger fs-6"><i class="ti ti-x me-1"></i>Failed</span>
                  @break
                @case('authorized')
                  <span class="badge bg-label-info fs-6"><i class="ti ti-clock me-1"></i>Authorized</span>
                  @break
                @case('not_received')
                  <span class="badge bg-label-warning fs-6"><i class="ti ti-clock me-1"></i>Not Received</span>
                  @break
                @default
                  <span class="badge bg-label-secondary fs-6">{{ ucfirst($payment->status) }}</span>
              @endswitch
              
              @if($payment->refund_status !== 'not_requested')
                <span class="badge bg-label-warning fs-6 ms-1">
                  <i class="ti ti-arrow-back me-1"></i>{{ ucwords(str_replace('_', ' ', $payment->refund_status)) }}
                </span>
              @endif
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Detailed Information Tabs -->
    <div class="card">
      <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs" role="tablist">
          <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#student-tab" type="button" role="tab">
              <i class="ti ti-user me-2"></i>Student Details
            </button>
          </li>
          <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#payment-tab" type="button" role="tab">
              <i class="ti ti-credit-card me-2"></i>Payment Details
            </button>
          </li>
          <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#bus-tab" type="button" role="tab">
              <i class="ti ti-bus me-2"></i>Bus Details
            </button>
          </li>
          <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#refund-tab" type="button" role="tab">
              <i class="ti ti-arrow-back me-2"></i>Refund Details
              @if($payment->refund_status !== 'not_requested')
                <span class="badge bg-danger ms-1">{{ $payment->refund_status === 'refunded' ? 'Refunded' : ucfirst($payment->refund_status) }}</span>
              @endif
            </button>
          </li>
        </ul>
      </div>
      <div class="card-body">
        <div class="tab-content">
          
          <!-- Student Details Tab -->
          <div class="tab-pane fade show active" id="student-tab" role="tabpanel">
            @if($payment->student)
              <div class="row">
                <!-- Personal Information Card -->
                <div class="col-md-6">
                  <div class="card border-primary">
                    <div class="card-header bg-label-primary">
                      <h6 class="mb-0">
                        <i class="ti ti-user me-2"></i>Personal Information
                      </h6>
                    </div>
                    <div class="card-body">
                      <table class="table table-borderless">
                        <tr>
                          <td class="fw-semibold text-muted" width="40%">Full Name:</td>
                          <td>{{ $payment->student->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Admission Number:</td>
                          <td><code>{{ $payment->student->admission_no ?? 'N/A' }}</code></td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Email:</td>
                          <td>{{ $payment->student->email ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Phone:</td>
                          <td>
                            @if($payment->student->phone)
                              <a href="tel:{{ $payment->student->phone }}" class="text-primary">
                                <i class="ti ti-phone me-1"></i>{{ $payment->student->phone }}
                              </a>
                            @else
                              N/A
                            @endif
                          </td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Father's Name:</td>
                          <td>{{ $payment->student->father_name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Address:</td>
                          <td>{{ $payment->student->address ?? 'N/A' }}</td>
                        </tr>
                      </table>
                    </div>
                  </div>
                </div>

                <!-- Academic Information Card -->
                <div class="col-md-6">
                  <div class="card border-success">
                    <div class="card-header bg-label-success">
                      <h6 class="mb-0">
                        <i class="ti ti-school me-2"></i>Academic Information
                      </h6>
                    </div>
                    <div class="card-body">
                      <table class="table table-borderless">
                        <tr>
                          <td class="fw-semibold text-muted" width="40%">Course:</td>
                          <td>{{ $payment->student->course ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Branch:</td>
                          <td>{{ $payment->student->branch ?? ($payment->student->studentProfile->branch ?? 'N/A') }}</td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Semester:</td>
                          <td>{{ $payment->student->semester ?? ($payment->student->studentProfile->semester ?? 'N/A') }}</td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Academic Year:</td>
                          <td>
                            @if($payment->student->created_at)
                              {{ $payment->student->created_at->format('Y') }} - {{ $payment->student->created_at->addYear()->format('Y') }}
                            @else
                              N/A
                            @endif
                          </td>
                        </tr>
                        @if($payment->student->studentProfile && $payment->student->studentProfile->parent_phone)
                          <tr>
                            <td class="fw-semibold text-muted">Parent Phone:</td>
                            <td>
                              <a href="tel:{{ $payment->student->studentProfile->parent_phone }}" class="text-primary">
                                <i class="ti ti-phone me-1"></i>{{ $payment->student->studentProfile->parent_phone }}
                              </a>
                            </td>
                          </tr>
                        @endif
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            @else
              <div class="text-center py-4">
                <i class="ti ti-user-off ti-lg text-muted mb-3"></i>
                <h5 class="text-muted">Student information not available</h5>
              </div>
            @endif
          </div>

          <!-- Payment Details Tab -->
          <div class="tab-pane fade" id="payment-tab" role="tabpanel">
            <div class="row">
              <!-- Payment Information Card -->
              <div class="col-md-6">
                <div class="card border-info">
                  <div class="card-header bg-label-info">
                    <h6 class="mb-0">
                      <i class="ti ti-credit-card me-2"></i>Payment Information
                    </h6>
                  </div>
                  <div class="card-body">
                    <table class="table table-borderless">
                      <tr>
                        <td class="fw-semibold text-muted" width="40%">Payment ID:</td>
                        <td><code>VJEC-TR-P-{{ str_pad($payment->id, 3, '0', STR_PAD_LEFT) }}</code></td>
                      </tr>
                      <tr>
                        <td class="fw-semibold text-muted">Razorpay Payment ID:</td>
                        <td>{{ $payment->razorpay_payment_id ? $payment->razorpay_payment_id : 'N/A' }}</td>
                      </tr>
                      <tr>
                        <td class="fw-semibold text-muted">Razorpay Order ID:</td>
                        <td>{{ $payment->razorpay_order_id ? $payment->razorpay_order_id : 'N/A' }}</td>
                      </tr>
                      <tr>
                        <td class="fw-semibold text-muted">Amount:</td>
                        <td class="fw-bold text-success">₹{{ number_format($payment->amount, 2) }}</td>
                      </tr>
                      <tr>
                        <td class="fw-semibold text-muted">Payment Type:</td>
                        <td>
                          @if($payment->type === 'online')
                            <span class="badge bg-label-info"><i class="ti ti-world me-1"></i>Online</span>
                          @else
                            <span class="badge bg-label-secondary"><i class="ti ti-cash me-1"></i>Offline</span>
                          @endif
                        </td>
                      </tr>
                      <tr>
                        <td class="fw-semibold text-muted">Status:</td>
                        <td>
                          @switch($payment->status)
                            @case('received')
                              <span class="badge bg-label-success"><i class="ti ti-check me-1"></i>Received</span>
                              @break
                            @case('failed')
                              <span class="badge bg-label-danger"><i class="ti ti-x me-1"></i>Failed</span>
                              @break
                            @case('authorized')
                              <span class="badge bg-label-info"><i class="ti ti-clock me-1"></i>Authorized</span>
                              @break
                            @case('not_received')
                              <span class="badge bg-label-warning"><i class="ti ti-clock me-1"></i>Not Received</span>
                              @break
                            @default
                              <span class="badge bg-label-secondary">{{ ucfirst($payment->status) }}</span>
                          @endswitch
                        </td>
                      </tr>
                    </table>
                  </div>
                </div>
              </div>

              <!-- Timeline & Method Card -->
              <div class="col-md-6">
                <div class="card border-warning">
                  <div class="card-header bg-label-warning">
                    <h6 class="mb-0">
                      <i class="ti ti-calendar me-2"></i>Timeline & Method
                    </h6>
                  </div>
                  <div class="card-body">
                    <table class="table table-borderless">
                      <tr>
                        <td class="fw-semibold text-muted" width="40%">Created At:</td>
                        <td>{{ $payment->created_at->format('M d, Y H:i:s') }}</td>
                      </tr>
                      @if($payment->paid_date)
                      <tr>
                        <td class="fw-semibold text-muted">Paid Date:</td>
                        <td>
                          @if(is_string($payment->paid_date))
                            {{ \Carbon\Carbon::parse($payment->paid_date)->format('M d, Y H:i:s') }}
                          @else
                            {{ $payment->paid_date->format('M d, Y H:i:s') }}
                          @endif
                        </td>
                      </tr>
                      @endif
                      @if($payment->updated_at && $payment->updated_at != $payment->created_at)
                      <tr>
                        <td class="fw-semibold text-muted">Last Updated:</td>
                        <td>{{ $payment->updated_at->format('M d, Y H:i:s') }}</td>
                      </tr>
                      @endif

                      {{-- Payment Method from Webhook --}}
                      @if($payment->webhookLogs && $payment->webhookLogs->count() > 0)
                        @php
                          $paymentMethod = null;
                          $bankName = null;
                          foreach($payment->webhookLogs as $log) {
                            if(isset($log->payload['payload']['payment']['entity']['method'])) {
                              $paymentMethod = $log->payload['payload']['payment']['entity']['method'];
                              $bankName = $log->payload['payload']['payment']['entity']['bank'] ?? null;
                              break;
                            }
                          }
                        @endphp
                        
                        @if($paymentMethod)
                          <tr>
                            <td class="fw-semibold text-muted">Method:</td>
                            <td>
                              @switch($paymentMethod)
                                @case('netbanking')
                                  <span class="badge bg-label-info">
                                    <i class="ti ti-building-bank me-1"></i>Netbanking
                                  </span>
                                  @break
                                @case('card')
                                  <span class="badge bg-label-primary">
                                    <i class="ti ti-credit-card me-1"></i>Card
                                  </span>
                                  @break
                                @case('wallet')
                                  <span class="badge bg-label-success">
                                    <i class="ti ti-wallet me-1"></i>Wallet
                                  </span>
                                  @break
                                @case('upi')
                                  <span class="badge bg-label-warning">
                                    <i class="ti ti-device-mobile me-1"></i>UPI
                                  </span>
                                  @break
                                @default
                                  <span class="badge bg-label-secondary">
                                    <i class="ti ti-payment me-1"></i>{{ ucfirst($paymentMethod) }}
                                  </span>
                              @endswitch
                            </td>
                          </tr>
                          @if($bankName)
                          <tr>
                            <td class="fw-semibold text-muted">Bank:</td>
                            <td>{{ $bankName }}</td>
                          </tr>
                          @endif
                        @endif
                      @endif
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <!-- Fee Reduction Section -->
            @if($payment->bookingRequest && $payment->bookingRequest->feeReduction)
              <div class="row mt-4">
                <!-- Fee Reduction Applied Card -->
                <div class="col-md-6">
                  <div class="card border-success">
                    <div class="card-header bg-label-success">
                      <h6 class="mb-0">
                        <i class="ti ti-discount me-2"></i>Fee Reduction Applied
                        <span class="badge bg-success ms-2">{{ ucfirst($payment->bookingRequest->feeReduction->status) }}</span>
                      </h6>
                    </div>
                    <div class="card-body">
                      <table class="table table-borderless">
                        <tr>
                          <td class="fw-semibold text-muted" width="50%">Reduction Amount:</td>
                          <td class="fw-bold text-success">₹{{ number_format($payment->bookingRequest->feeReduction->reduction_amount, 2) }}</td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Reason:</td>
                          <td>{{ $payment->bookingRequest->feeReduction->reason }}</td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Applied Date:</td>
                          <td>{{ \Carbon\Carbon::parse($payment->bookingRequest->feeReduction->reduction_date)->format('M d, Y') }}</td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Status:</td>
                          <td>
                            @switch($payment->bookingRequest->feeReduction->status)
                              @case('approved')
                                <span class="badge bg-label-success">Approved</span>
                                @break
                              @case('pending')
                                <span class="badge bg-label-warning">Pending</span>
                                @break
                              @case('rejected')
                                <span class="badge bg-label-danger">Rejected</span>
                                @break
                              @default
                                <span class="badge bg-label-secondary">{{ ucfirst($payment->bookingRequest->feeReduction->status) }}</span>
                            @endswitch
                          </td>
                        </tr>
                      </table>
                    </div>
                  </div>
                </div>

                <!-- Fee Calculation Card -->
                <div class="col-md-6">
                  <div class="card border-primary">
                    <div class="card-header bg-label-primary">
                      <h6 class="mb-0">
                        <i class="ti ti-calculator me-2"></i>Fee Calculation
                      </h6>
                    </div>
                    <div class="card-body">
                      <table class="table table-borderless">
                        <tr>
                          <td class="fw-semibold text-muted" width="50%">Original Fee:</td>
                          <td class="text-end fw-bold">₹{{ number_format($payment->bookingRequest->fee, 2) }}</td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Reduction:</td>
                          <td class="text-end fw-bold text-success">-₹{{ number_format($payment->bookingRequest->feeReduction->reduction_amount, 2) }}</td>
                        </tr>
                        <tr class="border-top">
                          <td class="fw-bold text-muted">Final Amount:</td>
                          <td class="text-end fw-bold text-primary fs-5">₹{{ number_format($payment->bookingRequest->fee - $payment->bookingRequest->feeReduction->reduction_amount, 2) }}</td>
                        </tr>
                      </table>
                      
                      <!-- Savings Badge -->
                      <div class="text-center mt-3">
                        <span class="badge bg-success fs-6 px-3 py-2">
                          <i class="ti ti-discount me-1"></i>
                          You saved ₹{{ number_format($payment->bookingRequest->feeReduction->reduction_amount, 2) }}
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            @endif

            <!-- Webhook Activity Log -->
            @if($payment->webhookLogs && $payment->webhookLogs->count() > 0)
              <div class="row mt-4">
                <div class="col-12">
                  <div class="card border-dark">
                    <div class="card-header bg-label-dark">
                      <h6 class="mb-0"><i class="ti ti-webhook me-2"></i>Activity Log</h6>
                    </div>
                    <div class="card-body" style="margin-top: 5px;">
                      <!-- Summary Stats -->
                      <div class="row mb-3">
                        <div class="col-md-3">
                          <div class="text-center p-2 bg-label-primary rounded">
                            <i class="ti ti-webhook ti-lg"></i>
                            <h6 class="mb-0 mt-1">{{ $payment->webhookLogs->count() }}</h6>
                            <small>Total Events</small>
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="text-center p-2 bg-label-success rounded">
                            <i class="ti ti-check ti-lg"></i>
                            <h6 class="mb-0 mt-1">{{ $payment->webhookLogs->where('status', 'processed')->count() }}</h6>
                            <small>Processed</small>
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="text-center p-2 bg-label-danger rounded">
                            <i class="ti ti-x ti-lg"></i>
                            <h6 class="mb-0 mt-1">{{ $payment->webhookLogs->where('status', 'failed')->count() }}</h6>
                            <small>Failed</small>
                          </div>
                        </div>
                        <div class="col-md-3">
                          <div class="text-center p-2 bg-label-warning rounded">
                            <i class="ti ti-clock ti-lg"></i>
                            <h6 class="mb-0 mt-1">{{ $payment->webhookLogs->whereNull('processed_at')->count() }}</h6>
                            <small>Pending</small>
                          </div>
                        </div>
                      </div>

                      <!-- Events Table -->
                      <div class="table-responsive">
                        <table class="table table-sm table-hover">
                          <thead>
                            <tr>
                              <th>Event Type</th>
                              <th>Status</th>
                              <th>Received At</th>
                              <th>Processed At</th>
                              <th>Processing Time</th>
                            </tr>
                          </thead>
                          <tbody>
                            @foreach($payment->webhookLogs->sortByDesc('created_at') as $log)
                              <tr>
                                <td>
                                  <span class="badge bg-label-{{ $log->event_type === 'payment.captured' ? 'success' : 'info' }}">
                                    {{ $log->event_type }}
                                  </span>
                                </td>
                                <td>
                                  @switch($log->status)
                                    @case('processed')
                                      <span class="badge bg-label-success">
                                        <i class="ti ti-check me-1"></i>Processed
                                      </span>
                                      @break
                                    @case('failed')
                                      <span class="badge bg-label-danger">
                                        <i class="ti ti-x me-1"></i>Failed
                                      </span>
                                      @break
                                    @case('ignored')
                                      <span class="badge bg-label-warning">
                                        <i class="ti ti-eye-off me-1"></i>Ignored
                                      </span>
                                      @break
                                    @default
                                      <span class="badge bg-label-info">{{ ucfirst($log->status) }}</span>
                                  @endswitch
                                </td>
                                <td>
                                  <small>{{ $log->created_at->format('M d, Y H:i:s') }}</small>
                                  <br><small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                                </td>
                                <td>
                                  @if($log->processed_at)
                                    <small>
                                      @if(is_string($log->processed_at))
                                        {{ \Carbon\Carbon::parse($log->processed_at)->format('M d, Y H:i:s') }}
                                      @else
                                        {{ $log->processed_at->format('M d, Y H:i:s') }}
                                      @endif
                                    </small>
                                  @else
                                    <span class="text-muted">Not processed</span>
                                  @endif
                                </td>
                                <td>
                                  @if($log->processed_at)
                                    @php
                                      $processedAt = is_string($log->processed_at) ? \Carbon\Carbon::parse($log->processed_at) : $log->processed_at;
                                      $processingTime = $log->created_at->diffInSeconds($processedAt);
                                    @endphp
                                    <small>{{ $processingTime }}s</small>
                                  @else
                                    <span class="text-muted">-</span>
                                  @endif
                                </td>
                              </tr>
                            @endforeach
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            @endif
          </div>

          <!-- Bus Details Tab -->
          <div class="tab-pane fade" id="bus-tab" role="tabpanel">
            @if($payment->bookingRequest)
              @php $booking = $payment->bookingRequest; @endphp
              <div class="row">
                <!-- Route & Booking Information Card -->
                <div class="col-md-6">
                  <div class="card border-info">
                    <div class="card-header bg-label-info">
                      <h6 class="mb-0">
                        <i class="ti ti-map-pin me-2"></i>Route & Booking Information
                      </h6>
                    </div>
                    <div class="card-body">
                      <table class="table table-borderless">
                        <tr>
                          <td class="fw-semibold text-muted" width="40%">Route Name:</td>
                          <td>{{ $booking->route->title ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Boarding Point:</td>
                          <td><strong>{{ $booking->boardingPoint->title ?? 'N/A' }}</strong></td>
                        </tr>
                        <tr>
                          <tr>
  <td class="fw-semibold text-muted">Booking ID:</td>
  <td><code class="fs-6">VJEC-TR-B-{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}</code></td>
</tr>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Booking Date:</td>
                          <td>{{ $booking->created_at->format('M d, Y H:i:s') }}</td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Booking Status:</td>
                          <td>
                            @switch($booking->status)
                              @case('confirmed')
                                <span class="badge bg-label-success">Confirmed</span>
                                @break
                              @case('pending')
                                <span class="badge bg-label-warning">Pending</span>
                                @break
                              @case('cancelled')
                                <span class="badge bg-label-danger">Cancelled</span>
                                @break
                              @default
                                <span class="badge bg-label-success">{{ ucfirst($booking->status) }}</span>
                            @endswitch
                          </td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Payment Status:</td>
                          <td>
                            @switch($booking->payment_status)
                              @case('paid')
                                <span class="badge bg-label-success">Paid</span>
                                @break
                              @case('unpaid')
                                <span class="badge bg-label-danger">Unpaid</span>
                                @break
                              @case('refunded')
                                <span class="badge bg-label-warning">Refunded</span>
                                @break
                              @default
                                <span class="badge bg-label-secondary">{{ ucfirst($booking->payment_status) }}</span>
                            @endswitch
                          </td>
                        </tr>
                      </table>
                    </div>
                  </div>
                </div>
                
                <!-- Vehicle Information Card -->
                <div class="col-md-6">
                  @if($booking->vehicle)
                    <div class="card border-success">
                      <div class="card-header bg-label-success">
                        <h6 class="mb-0">
                          <i class="ti ti-bus me-2"></i>Vehicle Information
                        </h6>
                      </div>
                      <div class="card-body">
                        <table class="table table-borderless">
                          <tr>
                            <td class="fw-semibold text-muted" width="40%">Bus Number:</td>
                            <td><code class="fs-6">{{ $booking->vehicle->busNo ?? 'N/A' }}</code></td>
                          </tr>
                          <tr>
                            <td class="fw-semibold text-muted">Registration No:</td>
                            <td><code class="fs-6">{{ $booking->vehicle->registrationNo ?? 'N/A' }}</code></td>
                          </tr>
                          <tr>
                            <td class="fw-semibold text-muted">Vehicle Type:</td>
                            <td>{{ $booking->vehicle->type ?? 'N/A' }}</td>
                          </tr>
                          <tr>
                            <td class="fw-semibold text-muted">Vehicle Maker:</td>
                            <td>{{ $booking->vehicle->vehicleMaker ?? 'N/A' }}</td>
                          </tr>
                          <tr>
                            <td class="fw-semibold text-muted">Capacity:</td>
                            <td>{{ $booking->vehicle->capacity ?? 'N/A' }} seats</td>
                          </tr>
                          <tr>
                            <td class="fw-semibold text-muted">Vehicle Status:</td>
                            <td>
                              <span class="badge bg-label-{{ $booking->vehicle->status === 'active' ? 'success' : 'warning' }}">
                                {{ ucfirst($booking->vehicle->status ?? 'Unknown') }}
                              </span>
                            </td>
                          </tr>
                        </table>
                      </div>
                    </div>
                  @else
                    <div class="card border-warning">
                      <div class="card-header bg-label-warning">
                        <h6 class="mb-0">
                          <i class="ti ti-bus-off me-2"></i>Vehicle Information
                        </h6>
                      </div>
                      <div class="card-body text-center py-4">
                        <i class="ti ti-bus-off ti-lg text-muted mb-3"></i>
                        <h6 class="text-muted">No Vehicle Assigned</h6>
                        <p class="text-muted small">Vehicle information will be available once assigned</p>
                      </div>
                    </div>
                  @endif
                </div>
              </div>
            @else
              <div class="text-center py-5">
                <i class="ti ti-bus-off ti-xl text-muted mb-4"></i>
                <h5 class="text-muted">Bus booking information not available</h5>
                <p class="text-muted">No booking request is associated with this payment.</p>
              </div>
            @endif
          </div>

          <!-- Refund Details Tab -->
          <div class="tab-pane fade" id="refund-tab" role="tabpanel">
            @if($payment->refund_status !== 'not_requested')
              <div class="row">
                <!-- Refund Information Card -->
                <div class="col-md-6">
                  <div class="card border-warning">
                    <div class="card-header bg-label-warning">
                      <h6 class="mb-0">
                        <i class="ti ti-arrow-back me-2"></i>Refund Information
                      </h6>
                    </div>
                    <div class="card-body">
                      <table class="table table-borderless">
                        <tr>
                          <td class="fw-semibold text-muted" width="40%">Refund Status:</td>
                          <td>
                            @switch($payment->refund_status)
                              @case('requested')
                                <span class="badge bg-label-warning">Requested</span>
                                @break
                              @case('processing')
                                <span class="badge bg-label-info">Processing</span>
                                @break
                              @case('refunded')
                                <span class="badge bg-label-success">Refunded</span>
                                @break
                              @case('failed')
                                <span class="badge bg-label-danger">Failed</span>
                                @break
                              @default
                                <span class="badge bg-label-secondary">{{ ucfirst($payment->refund_status) }}</span>
                            @endswitch
                          </td>
                        </tr>
                        @if($payment->refund_amount)
                        <tr>
                          <td class="fw-semibold text-muted">Refund Amount:</td>
                          <td class="fw-bold text-warning">₹{{ number_format($payment->refund_amount, 2) }}</td>
                        </tr>
                        @endif
                        @if($payment->refund_id)
                        <tr>
                          <td class="fw-semibold text-muted">Refund ID:</td>
                          <td><code>{{ $payment->refund_id }}</code></td>
                        </tr>
                        @endif
                        <tr>
                          <td class="fw-semibold text-muted">Original Payment:</td>
                          <td class="fw-bold text-success">₹{{ number_format($payment->amount, 2) }}</td>
                        </tr>
                        <tr>
                          <td class="fw-semibold text-muted">Refund Percentage:</td>
                          <td>
                            @if($payment->refund_amount)
                              {{ number_format(($payment->refund_amount / $payment->amount) * 100, 1) }}%
                            @else
                              N/A
                            @endif
                          </td>
                        </tr>
                      </table>
                    </div>
                  </div>
                </div>

                <!-- Refund Reason Card -->
                <div class="col-md-6">
                  <div class="card border-danger">
                    <div class="card-header bg-label-danger">
                      <h6 class="mb-0">
                        <i class="ti ti-message-circle me-2"></i>Refund Details
                      </h6>
                    </div>
                    <div class="card-body">
                      @if($payment->refund_reason)
                        <div class="mb-3">
                          <label class="form-label fw-semibold text-muted">Refund Reason:</label>
                          <div class="alert alert-info mb-0">
                            {{ $payment->refund_reason }}
                          </div>
                        </div>
                      @else
                        <div class="text-center py-3">
                          <i class="ti ti-message-off ti-lg text-muted mb-2"></i>
                          <p class="text-muted mb-0">No refund reason provided</p>
                        </div>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            @else
              <div class="row">
                <div class="col-12">
                  <div class="card border-primary">
                    <div class="card-header bg-label-primary">
                      <h6 class="mb-0">
                        <i class="ti ti-info-circle me-2"></i>Refund Information
                      </h6>
                    </div>
                    <div class="card-body text-center py-5">
                      <i class="ti ti-arrow-back ti-xl text-muted mb-4"></i>
                      <h5 class="text-muted mb-3">No Refund Information Available</h5>
                      <p class="text-muted mb-4">This payment has not been refunded. You can initiate a refund if needed.</p>
                      
                      @if($payment->status === 'received')
                        <button class="btn btn-warning btn-lg" data-bs-toggle="modal" data-bs-target="#refundModal">
                          <i class="ti ti-arrow-back me-2"></i>Initiate Refund
                        </button>
                      @else
                        <div class="alert alert-warning">
                          <i class="ti ti-alert-triangle me-2"></i>
                          Refund can only be initiated for successfully received payments.
                        </div>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Refund Modal -->
@if($payment->status === 'received' && $payment->refund_status === 'not_requested')
  <div class="modal fade" id="refundModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" action="{{ route('admin.payments.refund', $payment->id) }}">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title"><i class="ti ti-arrow-back me-2"></i>Initiate Refund</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="alert alert-info">
              <i class="ti ti-info-circle me-2"></i>
              <strong>Payment Details:</strong><br>
              Payment ID: <code>VJEC-TR-P-{{ str_pad($payment->id, 3, '0', STR_PAD_LEFT) }}</code><br>
              Original Amount: <strong>₹{{ number_format($payment->amount, 2) }}</strong><br>
              Student: <strong>{{ $payment->student->name ?? 'Unknown' }}</strong>
            </div>

            <div class="mb-3">
              <label class="form-label">Refund Amount <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text">₹</span>
                <input type="number" name="refund_amount" class="form-control" 
                       max="{{ $payment->amount }}" value="{{ $payment->amount }}" 
                       step="0.01" required min="1">
              </div>
              <small class="text-muted">Maximum refundable amount: ₹{{ number_format($payment->amount, 2) }}</small>
            </div>

            <div class="mb-3">
              <label class="form-label">Refund Reason <span class="text-danger">*</span></label>
              <select name="refund_reason" class="form-select" required>
                <option value="">Select a reason...</option>
                <option value="Student request">Student request</option>
                <option value="Cancellation of service">Cancellation of service</option>
                <option value="Route not available">Route not available</option>
                <option value="Duplicate payment">Duplicate payment</option>
                <option value="Technical error">Technical error</option>
                <option value="Administrative decision">Administrative decision</option>
                <option value="Other">Other</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Additional Notes</label>
              <textarea name="refund_notes" class="form-control" rows="3" 
                        placeholder="Enter any additional details about the refund..."></textarea>
            </div>

            <div class="alert alert-warning">
              <i class="ti ti-alert-triangle me-2"></i>
              <strong>Warning:</strong> This action cannot be undone. The refund will be processed through Razorpay and may take 3-7 business days to reflect in the student's account.
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-warning">
              <i class="ti ti-arrow-back me-2"></i>Process Refund
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endif

@push('styles')
<style>
  .table-borderless td {
    border: none;
    padding: 0.5rem 0;
  }
  
  .nav-tabs .nav-link {
    border: none;
    color: #6c757d;
  }
  
  .nav-tabs .nav-link.active {
    color: #495057;
    border-bottom: 2px solid #007bff;
    background: transparent;
  }
  
  .tab-content {
    padding-top: 1rem;
  }

  .card {
    box-shadow: 0 2px 6px 0 rgba(67, 89, 113, 0.12);
    border-radius: 0.5rem;
  }

  .card-header {
    border-radius: 0.5rem 0.5rem 0 0 !important;
  }
</style>
@endpush

@endsection