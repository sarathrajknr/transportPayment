<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Student\PaymentController as StudentPaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Razorpay\Api\Api;
use App\Models\Payment;
use App\Models\BusBookingRequest;
use App\Models\BusFeeReduction;
use App\Models\WebhookLog;
use Carbon\Carbon;
use Razorpay\Api\Webhook;

class PaymentController extends Controller
{
    public function process(Request $request)
    {
        $request->validate([
            'student_id' => 'required|integer',
            'route' => 'required|integer',
            'boarding_point' => 'required|integer',
            'fee' => 'required|numeric',
            'final_fee' => 'required|numeric',
            'type' => 'required|in:online,offline',
        ]);

        // ✅ STEP 1: Create booking FIRST (regardless of payment type)
        $booking = $this->createBookingFirst($request);

        if ($request->type === 'offline') {
            // Determine status first
            $paymentStatus = $request->has('mark_received') ? 'received' : 'not_received';

            // Create payment linked to the booking
            $payment = $this->createPaymentRecord($booking, $request, 'offline', $paymentStatus);

            // Update booking status if payment is received
            if ($paymentStatus === 'received') {
                $booking->update([
                    'payment_status' => 'paid',
                    'paid_date' => now(),
                    'paid_fee' => $request->final_fee,
                    'payment_id' => $payment->id,
                ]);
            }

            return redirect()->route('admin.transport-students.show', $booking->student_id)
                ->with('success', 'Offline payment recorded as ' . $paymentStatus . '.');
        }

        // For online payments, store data and proceed to Razorpay
        session([
            'booking_data' => $request->all(),
            'booking_id' => $booking->id,
            'admin_id' => auth()->id(),
        ]);

        $api = new Api(config('razorpay.key'), config('razorpay.secret'));
        $order = $api->order->create([
            'receipt' => 'RZP_' . uniqid(),
            'amount' => $request->final_fee * 100,
            'currency' => 'INR',
            'payment_capture' => 1,
            'notes' => [
                'student_id' => $request->student_id,
                'final_fee' => $request->final_fee,
                'booking_id' => $booking->id
            ]
        ]);

        session(['razorpay_order_id' => $order['id']]);

        return response()->json([
            'success' => true,
            'order_id' => $order['id'],
            'amount' => $request->final_fee,
            'key' => config('razorpay.key'),
        ]);
    }

    public function paymentSuccess(Request $request)
    {
        $api = new Api(config('razorpay.key'), config('razorpay.secret'));
        $data = session('booking_data');
        $bookingId = session('booking_id');

        try {
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ]);
        } catch (\Exception $e) {
            // ✅ Log failed payment attempt with signature and notes
            $booking = BusBookingRequest::find($bookingId);
            $this->createPaymentRecord($booking, new Request($data), 'online', 'failed', [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
                'failure_reason' => 'Signature verification failed: ' . $e->getMessage(),
                'verification_failed' => true,
            ]);
            return redirect()->route('admin.transport-students.index')->with('error', 'Payment verification failed!');
        }

        // Fetch payment status from Razorpay
        $paymentEntity = $api->payment->fetch($request->razorpay_payment_id);
        $razorpayStatus = $paymentEntity['status'];
        $status = $razorpayStatus === 'captured' ? 'received' : 'failed';

        $booking = BusBookingRequest::find($bookingId);

        // ✅ Check if payment record already exists (from webhook)
        $payment = Payment::where('razorpay_payment_id', $request->razorpay_payment_id)->first();
        
        if (!$payment) {
            // Create new payment record with signature and notes
            $razorpayData = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
                'payment_entity' => $paymentEntity->toArray(),
            ];
            
            if ($status === 'failed') {
                $razorpayData['failure_reason'] = $paymentEntity['error_description'] ?? 'Payment processing failed';
                $razorpayData['error_code'] = $paymentEntity['error_code'] ?? null;
            }
            
            $payment = $this->createPaymentRecord($booking, new Request($data), 'online', $status, $razorpayData);
        } else {
            // ✅ Update existing record with signature and notes
            $notes = $payment->notes ? json_decode($payment->notes, true) : [];
            
            if ($status === 'failed') {
                $notes['failure_details'] = [
                    'error_code' => $paymentEntity['error_code'] ?? null,
                    'error_description' => $paymentEntity['error_description'] ?? 'Payment processing failed',
                    'failed_at' => now()->toISOString(),
                    'source' => 'paymentSuccess_callback'
                ];
            }
            
            $notes['payment_entity'] = $paymentEntity->toArray();
            $notes['updated_at'] = now()->toISOString();
            
            $payment->update([
                'razorpay_signature' => $request->razorpay_signature,
                'status' => $status,
                'paid_date' => $status === 'received' ? now() : null,
                'notes' => json_encode($notes),
            ]);
        }

        // ✅ Update booking status only if payment succeeded
        if ($status === 'received') {
            $booking->update([
                'payment_status' => 'paid',
                'paid_date' => now(),
                'paid_fee' => $paymentEntity['amount'] / 100,
                'payment_id' => $payment->id,
            ]);

            return redirect()->route('admin.transport-students.show', $booking->student_id)
                ->with('success', 'Online payment successful and booking confirmed.');
        }

        return redirect()->route('admin.transport-students.index')
            ->with('error', 'Payment failed. Reason: ' . ($payment->failure_reason ?? 'Unknown error'));
    }

    // ✅ Create booking immediately when form is submitted
    private function createBookingFirst(Request $request)
    {
        $booking = new BusBookingRequest();
        $booking->student_id = $request->student_id;
        $booking->route_id = $request->route;
        $booking->boarding_point_id = $request->boarding_point;
        $booking->fee = $request->fee;
        $booking->paid_fee = 0;
        $booking->status = 'pending';
        $booking->payment_status = 'unpaid';
        $booking->paid_date = null;
        $booking->payment_id = null;
        $booking->save();

        // Handle fee reduction if applicable
        $reductionAmount = $request->input('reduction_amount', 0);
        if ($reductionAmount > 0) {
            $request->validate(['reason' => 'required|string']);

            $reduction = new BusFeeReduction();
            $reduction->student_id = $booking->student_id;
            $reduction->booking_request_id = $booking->id;
            $reduction->reduction_amount = $reductionAmount;
            $reduction->reason = $request->reason;
            $reduction->reduction_date = now();
            $reduction->status = 'approved';
            $reduction->admin_id = auth()->id() ?? 1;
            $reduction->save();
        }

        return $booking;
    }

    // ✅ Updated createPaymentRecord with notes support
    private function createPaymentRecord($booking, Request $request, $type, $status, $razorpayData = [])
    {
        // ✅ Create structured notes
        $notes = [
        'student_id' => $request->student_id,
        'booking_id' => $booking?->id,
        'payment_type' => $type,
        'pay_role' => 'admin', // ✅ Mark as admin-initiated
        'initiated_by' => auth()->id(),
        'created_at' => now()->toISOString(),
        'source' => $razorpayData['source'] ?? 'admin_panel',
        'admin_info' => [
            'admin_id' => auth()->id(),
            'admin_name' => auth()->user()->name ?? 'Unknown',
        ],
    ];

        // ✅ Add status-specific details to notes
        if ($status === 'failed') {
            $notes['failure_details'] = [
                'error_code' => $razorpayData['error_code'] ?? null,
                'error_description' => $razorpayData['failure_reason'] ?? 'Payment failed',
                'failed_at' => now()->toISOString(),
                'verification_failed' => $razorpayData['verification_failed'] ?? false,
            ];
        } elseif ($status === 'received') {
            $notes['success_details'] = [
                'captured_at' => now()->toISOString(),
                'amount_verified' => true,
            ];
        } elseif ($status === 'authorized') {
            $notes['authorization_details'] = [
                'authorized_at' => now()->toISOString(),
                'requires_capture' => true,
            ];
        }

        // ✅ Add complete Razorpay data if available
        if (!empty($razorpayData['payment_entity'])) {
            $notes['payment_entity'] = $razorpayData['payment_entity'];
        }

        return Payment::create([
            'student_id' => $request->student_id,
            'booking_request_id' => $booking ? $booking->id : null,
            'type' => $type,
            'pay_role' => 'admin', // ✅ Add pay_role
            'initiated_by' => auth()->id(), // ✅ Add admin ID
            'status' => $status,
            'amount' => $request->final_fee,
            'paid_date' => $status === 'received' ? now() : null,
            'razorpay_order_id' => $razorpayData['razorpay_order_id'] ?? null,
            'razorpay_payment_id' => $razorpayData['razorpay_payment_id'] ?? null,
            'razorpay_signature' => $razorpayData['razorpay_signature'] ?? null,
            'notes' => json_encode($notes),
        ]);
    }

    public function index(Request $request)
    {
        $query = Payment::with(['student', 'bookingRequest', 'webhookLogs']);

        // Student name filter
        if ($request->filled('student_name')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->student_name . '%')
                  ->orWhere('admission_no', 'like', '%' . $request->student_name . '%');
            });
        }

        // Payment status filter
        if ($request->filled('payment_status')) {
            $query->where('status', $request->payment_status);
        }

        // Branch filter
        if ($request->filled('branch')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('branch', $request->branch);
            });
        }

        // Batch filter (based on student creation year)
        if ($request->filled('batch')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->whereYear('created_at', $request->batch);
            });
        }

        // Refund status filter
        if ($request->filled('refund_status')) {
            $query->where('refund_status', $request->refund_status);
        }

        // Amount range filter
        if ($request->filled('amount_min')) {
            $query->where('amount', '>=', $request->amount_min);
        }
        if ($request->filled('amount_max')) {
            $query->where('amount', '<=', $request->amount_max);
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Payment type filter
        if ($request->filled('payment_type')) {
            $query->where('type', $request->payment_type);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    public function show($id)
    {
        $payment = Payment::with([
            'student', 
            'bookingRequest.route',
            'bookingRequest.boardingPoint.feeGroup', 
            'bookingRequest.boardingPoint.academicYear', 
            'bookingRequest.vehicle',
            'bookingRequest.feeReduction',
            'webhookLogs'
        ])->findOrFail($id);

        return view('admin.payments.show', compact('payment'));
    }

    public function processRefund(Request $request, Payment $payment)
    {
        $request->validate([
            'refund_amount' => 'required|numeric|min:1|max:' . $payment->amount,
            'refund_reason' => 'required|string',
            'refund_notes' => 'nullable|string'
        ]);

        try {
            $api = new Api(config('razorpay.key'), config('razorpay.secret'));
            
            $refund = $api->payment->fetch($payment->razorpay_payment_id)
                          ->refund([
                              'amount' => $request->refund_amount * 100,
                              'notes' => [
                                  'reason' => $request->refund_reason,
                                  'notes' => $request->refund_notes,
                                  'admin_id' => auth()->id(),
                                  'student_id' => $payment->student_id
                              ]
                          ]);

            // ✅ Update notes with refund details
            $notes = $payment->notes ? json_decode($payment->notes, true) : [];
            $notes['refund_details'] = [
                'refund_id' => $refund['id'],
                'refund_amount' => $request->refund_amount,
                'refund_reason' => $request->refund_reason,
                'refund_notes' => $request->refund_notes,
                'refund_initiated_at' => now()->toISOString(),
                'admin_id' => auth()->id(),
            ];

            $payment->update([
                'refund_status' => 'processing',
                'refund_amount' => $request->refund_amount,
                'refund_id' => $refund['id'],
                'refund_reason' => $request->refund_reason . ($request->refund_notes ? ' - ' . $request->refund_notes : ''),
                'notes' => json_encode($notes),
            ]);

            if ($payment->bookingRequest) {
                $payment->bookingRequest->update([
                    'payment_status' => 'refunded'
                ]);
            }

            return redirect()->route('admin.payments.show', $payment->id)
                            ->with('success', 'Refund initiated successfully. Refund ID: ' . $refund['id']);

        } catch (\Exception $e) {
            return redirect()->back()
                            ->with('error', 'Refund failed: ' . $e->getMessage());
        }
    }

    // ✅ FULLY UPDATED webhook handler with signature and notes support
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature'); // ✅ Extract signature
        $event = $request->input('event');
        
        // Store webhook log in database
        $webhookLog = WebhookLog::create([
            'event_type' => $event,
            'payload' => $request->all(),
            'signature' => $signature,
            'status' => 'received',
        ]);

        $webhookSecret = config('razorpay.webhook_secret');

        // Skip signature verification for test webhooks or if no secret is configured
        if ($webhookSecret && !str_starts_with($signature, 'test_signature')) {
            try {
                $expectedSignature = hash_hmac('sha256', $payload, $webhookSecret);
                
                if (!hash_equals($expectedSignature, $signature)) {
                    throw new \Exception('Invalid webhook signature');
                }
            } catch (\Exception $e) {
                Log::error('Webhook signature verification failed: ' . $e->getMessage());
                
                $webhookLog->update([
                    'status' => 'failed',
                    'error_message' => 'Signature verification failed: ' . $e->getMessage(),
                ]);
                
                return response()->json(['error' => 'Invalid signature'], 400);
            }
        } else {
            Log::info('Skipping webhook signature verification (test mode or no secret configured)');
        }

        $data = $request->input('payload');

        try {
            switch ($event) {
                
                case 'payment.captured':
                    $paymentId = $data['payment']['entity']['id'];
                    $orderId = $data['payment']['entity']['order_id'];
                    $studentId = $data['payment']['entity']['notes']['student_id'] ?? null;
                    $bookingId = $data['payment']['entity']['notes']['booking_id'] ?? null;
                    $amount = $data['payment']['entity']['notes']['final_fee'] ?? ($data['payment']['entity']['amount'] / 100);

                    // ✅ Detect pay_role from webhook notes
                    $payRole = $data['payment']['entity']['notes']['pay_role'] ?? 'admin';
                    $initiatedBy = null;
                    
                    if ($payRole === 'student') {
                        $initiatedBy = $studentId;
                    } else {
                        // For admin payments, you might need to get this from session or notes
                        $initiatedBy = auth()->id() ?? 1; // Default to admin ID 1 if not available
                    }

                    // ✅ Create structured notes for captured payment
                    $notes = [
                        'student_id' => $studentId,
                        'booking_id' => $bookingId,
                        'pay_role' => $payRole, // ✅ Track payment role
                        'initiated_by' => $initiatedBy,
                        'success_details' => [
                            'captured_at' => now()->toISOString(),
                            'webhook_received_at' => now()->toISOString(),
                            'amount' => $amount,
                        ],
                        'payment_entity' => $data['payment']['entity'] ?? [],
                        'source' => 'webhook_captured',
                    ];

                    $booking = $bookingId ? BusBookingRequest::find($bookingId) : null;

                    $payment = Payment::where('razorpay_payment_id', $paymentId)->first();
                    
                    if (!$payment) {
                        $payment = Payment::create([
                            'student_id' => $studentId,
                            'booking_request_id' => $booking ? $booking->id : null,
                            'type' => 'online',
                            'pay_role' => $payRole, // ✅ Set pay_role from webhook
                            'initiated_by' => $initiatedBy, // ✅ Set initiated_by
                            'status' => 'received',
                            'amount' => $amount,
                            'paid_date' => now(),
                            'razorpay_order_id' => $orderId,
                            'razorpay_payment_id' => $paymentId,
                            'razorpay_signature' => $signature,
                            'notes' => json_encode($notes),
                        ]);
                    } else {
                        $payment->update([
                            'status' => 'received',
                            'paid_date' => now(),
                            'amount' => $amount,
                            'pay_role' => $payRole, // ✅ Update pay_role
                            'initiated_by' => $initiatedBy, // ✅ Update initiated_by
                            'razorpay_signature' => $signature,
                            'notes' => json_encode($notes),
                        ]);
                    }

                    if ($booking) {
                        $booking->update([
                            'payment_status' => 'paid',
                            'paid_date' => now(),
                            'paid_fee' => $amount,
                            'payment_id' => $payment->id,
                        ]);
                    }

                    $webhookLog->update(['payment_id' => $payment->id]);
                    Log::info('Webhook payment captured', [
        'payment_id' => $payment->id,
        'pay_role' => $payRole,
        'initiated_by' => $initiatedBy,
        'student_id' => $studentId
    ]);
                    break;

                case 'payment.failed':
                    $paymentId = $data['payment']['entity']['id'];
                    $orderId = $data['payment']['entity']['order_id'];
                    $studentId = $data['payment']['entity']['notes']['student_id'] ?? null;
                    $bookingId = $data['payment']['entity']['notes']['booking_id'] ?? null;
                    $amount = $data['payment']['entity']['notes']['final_fee'] ?? 0;

                    // ✅ Detect pay_role for failed payments
                    $payRole = $data['payment']['entity']['notes']['pay_role'] ?? 'admin';
                    $initiatedBy = $payRole === 'student' ? $studentId : (auth()->id() ?? 1);

                    // ✅ Extract error details
                    $errorCode = $data['payment']['entity']['error_code'] ?? null;
                    $errorDescription = $data['payment']['entity']['error_description'] ?? null;

                    // ✅ Create structured notes for failed payment
                    $notes = [
                        'student_id' => $studentId,
                        'booking_id' => $bookingId,
                        'pay_role' => $payRole, // ✅ Track payment role
                        'initiated_by' => $initiatedBy,
                        'failure_details' => [
                            'error_code' => $errorCode,
                            'error_description' => $errorDescription,
                            'failed_at' => now()->toISOString(),
                            'webhook_received_at' => now()->toISOString(),
                        ],
                        'payment_entity' => $data['payment']['entity'] ?? [],
                        'source' => 'webhook_failed',
                    ];

                    $booking = $bookingId ? BusBookingRequest::find($bookingId) : null;

                    $payment = Payment::where('razorpay_payment_id', $paymentId)->first();
                    
                    if (!$payment) {
                        $payment = Payment::create([
                            'student_id' => $studentId,
                            'booking_request_id' => $booking ? $booking->id : null,
                            'type' => 'online',
                            'pay_role' => $payRole, // ✅ Set pay_role
                            'initiated_by' => $initiatedBy, // ✅ Set initiated_by
                            'status' => 'failed',
                            'amount' => $amount,
                            'razorpay_order_id' => $orderId,
                            'razorpay_payment_id' => $paymentId,
                            'razorpay_signature' => $signature,
                            'notes' => json_encode($notes),
                        ]);
                    } else {
                        $payment->update([
                            'status' => 'failed',
                            'pay_role' => $payRole, // ✅ Update pay_role
                            'initiated_by' => $initiatedBy, // ✅ Update initiated_by
                            'razorpay_signature' => $signature,
                            'notes' => json_encode($notes),
                        ]);
                    }

                    $webhookLog->update(['payment_id' => $payment->id]);
                    break;

                case 'payment.authorized':
                    $paymentId = $data['payment']['entity']['id'];
                    $orderId = $data['payment']['entity']['order_id'];
                    $studentId = $data['payment']['entity']['notes']['student_id'] ?? null;
                    $bookingId = $data['payment']['entity']['notes']['booking_id'] ?? null;
                    $amount = $data['payment']['entity']['notes']['final_fee'] ?? ($data['payment']['entity']['amount'] / 100);

                    // ✅ Create structured notes for authorized payment
                    $notes = [
                        'student_id' => $studentId,
                        'booking_id' => $bookingId,
                        'authorization_details' => [
                            'authorized_at' => now()->toISOString(),
                            'webhook_received_at' => now()->toISOString(),
                            'requires_capture' => true,
                        ],
                        'payment_entity' => $data['payment']['entity'] ?? [],
                        'source' => 'webhook_authorized',
                    ];

                    $booking = $bookingId ? BusBookingRequest::find($bookingId) : null;

                    $payment = Payment::where('razorpay_payment_id', $paymentId)->first();
                    
                    if (!$payment) {
                        $payment = Payment::create([
                            'student_id' => $studentId,
                            'booking_request_id' => $booking ? $booking->id : null,
                            'type' => 'online',
                            'status' => 'authorized',
                            'amount' => $amount,
                            'razorpay_order_id' => $orderId,
                            'razorpay_payment_id' => $paymentId,
                            'razorpay_signature' => $signature, // ✅ Store signature for authorized payments
                            'notes' => json_encode($notes), // ✅ Store authorization details
                        ]);
                    } else {
                        $payment->update([
                            'status' => 'authorized',
                            'razorpay_signature' => $signature, // ✅ Update signature
                            'notes' => json_encode($notes), // ✅ Update notes
                        ]);
                    }
                    
                    $webhookLog->update(['payment_id' => $payment->id]);
                    break;

                case 'refund.created':
                    $paymentId = $data['refund']['entity']['payment_id'];
                    $refundId = $data['refund']['entity']['id'];
                    $refundAmount = $data['refund']['entity']['amount'] / 100;
                    
                    $payment = Payment::where('razorpay_payment_id', $paymentId)->first();
                    if ($payment) {
                        // ✅ Update notes with refund webhook details
                        $notes = $payment->notes ? json_decode($payment->notes, true) : [];
                        $notes['refund_webhook'] = [
                            'refund_id' => $refundId,
                            'refund_amount' => $refundAmount,
                            'webhook_received_at' => now()->toISOString(),
                            'refund_entity' => $data['refund']['entity'] ?? [],
                        ];
                        
                        $payment->update([
                            'refund_status' => 'refunded',
                            'refund_id' => $refundId,
                            'refund_amount' => $refundAmount,
                            'notes' => json_encode($notes),
                        ]);
                        
                        if ($payment->booking_request_id) {
                            BusBookingRequest::where('id', $payment->booking_request_id)
                                ->update(['payment_status' => 'refunded']);
                        }
                        
                        $webhookLog->update(['payment_id' => $payment->id]);
                    }
                    break;
                    
                case 'order.paid':
                    $orderId = $data['order']['entity']['id'];
                    $amount = $data['order']['entity']['amount'] / 100;
                    $bookingId = $data['order']['entity']['notes']['booking_id'] ?? null;
                    
                    $booking = $bookingId ? BusBookingRequest::find($bookingId) : null;
                    
                    $payment = Payment::where('razorpay_order_id', $orderId)
                        ->where('status', 'received')
                        ->orderBy('created_at', 'desc')
                        ->first();
                        
                    if ($payment && $booking) {
                        // ✅ Update notes with order paid details
                        $notes = $payment->notes ? json_decode($payment->notes, true) : [];
                        $notes['order_paid'] = [
                            'order_paid_at' => now()->toISOString(),
                            'webhook_received_at' => now()->toISOString(),
                            'order_entity' => $data['order']['entity'] ?? [],
                        ];
                        
                        $booking->update([
                            'payment_status' => 'paid',
                            'paid_date' => now(),
                            'paid_fee' => $amount,
                            'payment_id' => $payment->id,
                        ]);
                        
                        $payment->update(['notes' => json_encode($notes)]);
                        
                        $webhookLog->update(['payment_id' => $payment->id]);
                    }
                    break;
                    
                case 'order.cancelled':
                    $orderId = $data['order']['entity']['id'];

                    $payment = Payment::where('razorpay_order_id', $orderId)->first();
                    if ($payment) {
                        // ✅ Update notes with cancellation details
                        $notes = $payment->notes ? json_decode($payment->notes, true) : [];
                        $notes['order_cancelled'] = [
                            'cancelled_at' => now()->toISOString(),
                            'webhook_received_at' => now()->toISOString(),
                            'order_entity' => $data['order']['entity'] ?? [],
                        ];
                        
                        $payment->update([
                            'status' => 'cancelled',
                            'notes' => json_encode($notes),
                        ]);

                        $webhookLog->update(['payment_id' => $payment->id]);
                    }
                    break;
                    
                default:
                    Log::info('Unhandled event type: ' . $event);
                    
                    $webhookLog->update([
                        'status' => 'ignored',
                        'error_message' => 'Event type not handled: ' . $event,
                    ]);
                    break;
            }
            
            if ($webhookLog->status !== 'ignored') {
                $webhookLog->update([
                    'status' => 'processed',
                    'processed_at' => now(),
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error('Webhook processing failed: ' . $e->getMessage());
            
            $webhookLog->update([
                'status' => 'failed',
                'error_message' => 'Processing failed: ' . $e->getMessage(),
            ]);
            
            return response()->json(['error' => 'Processing failed'], 500);
        }

        return response()->json(['success' => true]);
    }
}