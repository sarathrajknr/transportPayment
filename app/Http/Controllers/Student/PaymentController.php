<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;
use App\Models\Payment;
use App\Models\BusBookingRequest;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;
use App\Models\WebhookLog;
use Carbon\Carbon;
use Razorpay\Api\Webhook;
use Exception;

class PaymentController extends Controller
{
    //📌📌📌
    public function processPayment(Request $request)
    {
        $request->validate([
            'route_id' => 'required|integer',
            'boarding_point_id' => 'required|integer', 
            'fee' => 'required|numeric|min:1',
        ]);

        $student = auth()->user();

        // ✅ UPDATED: Allow retry for unpaid bookings
    $existingBooking = BusBookingRequest::where('student_id', $student->id)
        ->whereIn('status', ['pending', 'bus_assigned', 'confirmed'])
        ->first();

    if ($existingBooking) {
        // ✅ If unpaid, allow retry payment
        if ($existingBooking->payment_status === 'unpaid') {
            return response()->json([
                'success' => 'retry_payment',
                'message' => 'You have an unpaid booking. Proceeding with payment for existing booking.',
                'existing_booking_id' => $existingBooking->id,
                'existing_booking' => [
                    'id' => $existingBooking->id,
                    'route_id' => $existingBooking->route_id,
                    'boarding_point_id' => $existingBooking->boarding_point_id,
                    'fee' => $existingBooking->fee,
                    'status' => $existingBooking->status,
                    'payment_status' => $existingBooking->payment_status
                ]
            ]);
        }

        // ✅ If already paid, block new booking
        if ($existingBooking->payment_status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'You already have a paid booking. Only one booking is allowed.',
                'existing_booking_id' => $existingBooking->id,
                'existing_status' => $existingBooking->status
            ]);
        }
    }

        // ✅ FIXED: Check route capacity (not individual vehicle)
        $routeId = $request->route_id;
        $totalCapacity = Vehicle::where('route_id', $routeId)
            ->where('status', 'active')
            ->sum('capacity');
        
        if ($totalCapacity == 0) {
            return response()->json([
                'success' => false,
                'message' => 'No vehicles configured for this route.'
            ]);
        }

        // ✅ Count CONFIRMED bookings only (not pending payments)
        $currentBookings = BusBookingRequest::where('route_id', $routeId)
            ->where('payment_status', 'paid')
            ->whereIn('status', ['bus_assigned', 'confirmed'])
            ->count();

        Log::info('Checking route capacity for student booking', [
            'route_id' => $routeId,
            'total_capacity' => $totalCapacity,
            'current_confirmed_bookings' => $currentBookings,
            'student_id' => $student->id
        ]);

        if ($currentBookings >= $totalCapacity) {
            return response()->json([
                'success' => false,
                'message' => 'Route is full. No seats available.'
            ]);
        }

        DB::beginTransaction();
        try {
            // ✅ Create booking with proper initial status
            $booking = $this->createBookingFirst($request, $student);

            // Create Razorpay order
            $api = new Api(config('razorpay.key'), config('razorpay.secret'));
            
            $orderData = [
                'receipt' => 'STU_' . $booking->id . '_' . time(),
                'amount' => $request->fee * 100,
                'currency' => 'INR',
                'payment_capture' => 1,
                'notes' => [
                    'student_id' => $student->id,
                    'booking_id' => $booking->id,
                    'student_name' => $student->name,
                    'student_email' => $student->email,
                    'route_id' => $request->route_id,
                    'boarding_point_id' => $request->boarding_point_id,
                    'pay_role' => 'student', // ✅ Important for webhook identification
                    'final_fee' => $request->fee,
                    'payment_type' => 'student_booking'
                ]
            ];

            $order = $api->order->create($orderData);

            DB::commit();

            Log::info('Student Razorpay order created', [
                'student_id' => $student->id,
                'booking_id' => $booking->id,
                'order_id' => $order['id'],
                'amount' => $request->fee,
                'pay_role' => 'student'
            ]);

            return response()->json([
                'success' => true,
                'razorpay_order' => true,
                'order_id' => $order['id'],
                'amount' => $request->fee,
                'razorpay_key' => config('razorpay.key'),
                'booking_id' => $booking->id,
                'student_name' => $student->name,
                'student_email' => $student->email,
                'student_phone' => $student->phone ?? '',
                'message' => 'Order created successfully. Redirecting to payment...'
            ]);

        } catch (Exception $e) {
            DB::rollBack();
            
            Log::error('Student payment processing failed', [
                'student_id' => $student->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed. Please try again later.'
            ]);
        }
    }

  

public function verifyPayment(Request $request)
{
    $request->validate([
        'razorpay_payment_id' => 'required|string',
        'razorpay_order_id' => 'required|string', 
        'razorpay_signature' => 'required|string',
        'booking_id' => 'required|integer',
    ]);

    $student = auth()->user();
    $razorpayPaymentId = $request->razorpay_payment_id;

    DB::beginTransaction();
    try {
        // ✅ FIRST: Check if ANY payment record exists for this exact payment ID
        $existingPayment = Payment::where('razorpay_payment_id', $razorpayPaymentId)
            ->lockForUpdate()
            ->first();

        if ($existingPayment) {
            if ($existingPayment->status === 'received') {
                // Already processed successfully
                $booking = BusBookingRequest::find($existingPayment->booking_request_id);
                
                if ($booking && $booking->payment_status !== 'paid') {
                    $booking->update([
                        'payment_status' => 'paid',
                        'paid_date' => $existingPayment->paid_date,
                        'paid_fee' => $existingPayment->amount,
                        'payment_id' => $existingPayment->id,
                    ]);
                }

                DB::commit();
                
                Log::info('Student payment already verified by webhook', [
                    'student_id' => $student->id,
                    'booking_id' => $request->booking_id,
                    'payment_id' => $existingPayment->id,
                    'razorpay_payment_id' => $razorpayPaymentId,
                    'source' => 'webhook_already_processed'
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Payment successful! Your booking is confirmed.',
                    'payment_id' => $existingPayment->id,
                    'booking_id' => $existingPayment->booking_request_id,
                    'status' => 'completed',
                    'webhook_processed' => true
                ]);
            } 
            
            if ($existingPayment->status === 'failed') {
                // Retry verification for failed payment
                Log::info('Retrying verification for failed payment', [
                    'student_id' => $student->id,
                    'payment_id' => $existingPayment->id,
                    'razorpay_payment_id' => $razorpayPaymentId
                ]);
                // Continue to verification - will update existing record
            } else {
                // Payment in processing/other state
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Payment is being processed. Please wait.',
                    'status' => 'processing'
                ]);
            }
        }

        // ✅ Verify signature with Razorpay
        $api = new Api(config('razorpay.key'), config('razorpay.secret'));
        
        try {
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            
            Log::error('Student payment signature verification failed', [
                'student_id' => $student->id,
                'booking_id' => $request->booking_id,
                'razorpay_payment_id' => $razorpayPaymentId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed. Invalid signature.',
                'status' => 'failed'
            ]);
        }

        // Fetch payment details from Razorpay
        $paymentEntity = $api->payment->fetch($razorpayPaymentId);
        $razorpayStatus = $paymentEntity['status'];
        $status = $razorpayStatus === 'captured' ? 'received' : 'failed';
        
        // Get and verify booking
        $booking = BusBookingRequest::find($request->booking_id);
        if (!$booking || $booking->student_id !== $student->id) {
            DB::rollBack();
            throw new Exception('Invalid booking or unauthorized access');
        }

        // ✅ Update existing payment or create new one (ONLY if no existing record)
        if ($existingPayment) {
            // Update the existing payment record
            $this->updateExistingPayment($existingPayment, $paymentEntity, $status, $request);
            $payment = $existingPayment;
            
            Log::info('Updated existing payment via student verification', [
                'student_id' => $student->id,
                'payment_id' => $existingPayment->id,
                'old_status' => $existingPayment->status,
                'new_status' => $status,
                'razorpay_payment_id' => $razorpayPaymentId
            ]);
        } else {
            // Create new payment record (webhook completely missed this)
            $payment = $this->createPaymentRecord($booking, $request, 'online', $status, [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
                'payment_entity' => $paymentEntity->toArray(),
                'source' => 'manual_verification_new'
            ], $student);
            
            Log::info('Created new payment via student verification', [
                'student_id' => $student->id,
                'payment_id' => $payment->id,
                'status' => $status,
                'razorpay_payment_id' => $razorpayPaymentId
            ]);
        }

        // ✅ Update booking status only if payment successful
        if ($status === 'received') {
            $booking->update([
                'payment_status' => 'paid',
                'paid_date' => now(),
                'paid_fee' => $paymentEntity['amount'] / 100,
                'payment_id' => $payment->id,
                'status' => 'pending' // Remains pending for admin assignment
            ]);

            DB::commit();

            Log::info('Student payment verified successfully', [
                'student_id' => $student->id,
                'booking_id' => $booking->id,
                'payment_id' => $payment->id,
                'razorpay_payment_id' => $razorpayPaymentId,
                'method' => $existingPayment ? 'update_existing' : 'create_new'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment successful! Your booking is confirmed.',
                'payment_id' => $payment->id,
                'booking_id' => $booking->id,
                'status' => 'completed',
                'webhook_processed' => false
            ]);
        }

        DB::commit();
        return response()->json([
            'success' => false,
            'message' => 'Payment failed. Reason: ' . ($paymentEntity['error_description'] ?? 'Unknown error'),
            'status' => 'failed'
        ]);

    } catch (Exception $e) {
        DB::rollBack();
        
        Log::error('Student payment verification failed', [
            'student_id' => $student->id,
            'booking_id' => $request->booking_id ?? null,
            'razorpay_payment_id' => $razorpayPaymentId ?? null,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Payment verification failed. Please try again.',
            'status' => 'failed'
        ]);
    }
}

    
    public function handlePaymentFailure(Request $request)
{
    $request->validate([
        'booking_id' => 'required|integer',
        'error_code' => 'nullable|string',
        'error_description' => 'nullable|string',
        'razorpay_payment_id' => 'nullable|string',
        'razorpay_order_id' => 'nullable|string',
    ]);

    $student = auth()->user();
    $booking = BusBookingRequest::find($request->booking_id);

    if (!$booking || $booking->student_id !== $student->id) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid booking'
        ]);
    }

    try {
        // ✅ IMPROVED: Check for existing failure with better criteria
        $existingFailure = null;
        
        if ($request->razorpay_payment_id) {
            // If we have payment ID, check by payment ID first
            $existingFailure = Payment::where('razorpay_payment_id', $request->razorpay_payment_id)
                ->where('status', 'failed')
                ->first();
        }
        
        if (!$existingFailure) {
            // Check for recent failures on this booking without payment ID
            $existingFailure = Payment::where('booking_request_id', $booking->id)
                ->where('status', 'failed')
                ->where('razorpay_payment_id', null)
                ->where('created_at', '>', now()->subMinutes(2)) // Shorter window
                ->whereJsonContains('notes->source', 'student_payment_failure')
                ->first();
        }
            
        if (!$existingFailure) {
            $this->logPaymentFailure($student->id, $booking->id, [
                'error_code' => $request->error_code,
                'error_description' => $request->error_description,
                'failed_at' => now()->toISOString(),
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_order_id' => $request->razorpay_order_id,
                'source' => 'student_payment_failure'
            ]);
            
            Log::info('Payment failure logged for student', [
                'student_id' => $student->id,
                'booking_id' => $booking->id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'error_code' => $request->error_code
            ]);
        } else {
            Log::info('Payment failure already logged - skipping duplicate', [
                'student_id' => $student->id,
                'booking_id' => $booking->id,
                'existing_payment_id' => $existingFailure->id,
                'razorpay_payment_id' => $request->razorpay_payment_id
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment failure recorded.'
        ]);

    } catch (Exception $e) {
        Log::error('Failed to log payment failure', [
            'student_id' => $student->id,
            'booking_id' => $booking->id,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to record payment failure'
        ]);
    }
}

    public function getPaymentStatus(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|integer',
        ]);

        $student = auth()->user();
        $booking = BusBookingRequest::with('payment')->find($request->booking_id);

        if (!$booking || $booking->student_id !== $student->id) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid booking'
            ]);
        }

        return response()->json([
            'success' => true,
            'booking' => [
                'id' => $booking->id,
                'status' => $booking->status,
                'payment_status' => $booking->payment_status,
                'fee' => $booking->fee,
                'paid_fee' => $booking->paid_fee,
                'paid_date' => $booking->paid_date,
                'payment_id' => $booking->payment_id,
            ],
            'payment' => $booking->payment ? [
                'id' => $booking->payment->id,
                'status' => $booking->payment->status,
                'amount' => $booking->payment->amount,
                'paid_date' => $booking->payment->paid_date,
                'razorpay_payment_id' => $booking->payment->razorpay_payment_id,
            ] : null
        ]);
    }

    // ✅ Create booking with correct status and NO vehicle assignment
    private function createBookingFirst(Request $request, $student)
    {
        return BusBookingRequest::create([
            'student_id' => $student->id,
            'route_id' => $request->route_id,
            'boarding_point_id' => $request->boarding_point_id,
            'vehicle_id' => null, // ✅ Admin will assign vehicle
            'fee' => $request->fee,
            'paid_fee' => 0,
            'status' => 'pending', // ✅ Initial status
            'payment_status' => 'unpaid',
            'paid_date' => null,
            'payment_id' => null,
        ]);
    }

    private function createPaymentRecord($booking, Request $request, $type, $status, $razorpayData = [], $student = null)
    {
        $student = $student ?? auth()->user();
        
        $notes = [
            'student_id' => $student->id,
            'booking_id' => $booking?->id,
            'payment_type' => $type,
            'pay_role' => 'student',
            'initiated_by' => $student->id,
            'created_at' => now()->toISOString(),
            'source' => $razorpayData['source'] ?? 'student_portal',
            'student_info' => [
                'student_id' => $student->id,
                'student_name' => $student->name ?? 'Unknown',
                'student_email' => $student->email ?? null,
            ],
        ];

        if ($status === 'failed') {
            $notes['failure_details'] = [
                'error_code' => $razorpayData['error_code'] ?? null,
                'error_description' => $razorpayData['failure_reason'] ?? 'Payment failed',
                'failed_at' => now()->toISOString(),
            ];
        } elseif ($status === 'received') {
            $notes['success_details'] = [
                'captured_at' => now()->toISOString(),
                'amount_verified' => true,
            ];
        }

        if (!empty($razorpayData['payment_entity'])) {
            $notes['payment_entity'] = $razorpayData['payment_entity'];
        }

        return Payment::create([
            'student_id' => $student->id,
            'booking_request_id' => $booking ? $booking->id : null,
            'type' => $type,
            'pay_role' => 'student',
            'initiated_by' => $student->id,
            'status' => $status,
            'amount' => $request->fee ?? ($booking ? $booking->fee : 0),
            'paid_date' => $status === 'received' ? now() : null,
            'razorpay_order_id' => $razorpayData['razorpay_order_id'] ?? null,
            'razorpay_payment_id' => $razorpayData['razorpay_payment_id'] ?? null,
            'razorpay_signature' => $razorpayData['razorpay_signature'] ?? null,
            'notes' => json_encode($notes),
        ]);
    }

    private function updateExistingPayment($existingPayment, $paymentEntity, $status, $request)
    {
        $notes = $existingPayment->notes ? json_decode($existingPayment->notes, true) : [];
        
        if ($status === 'failed') {
            $notes['failure_details'] = [
                'error_code' => $paymentEntity['error_code'] ?? null,
                'error_description' => $paymentEntity['error_description'] ?? 'Payment processing failed',
                'failed_at' => now()->toISOString(),
                'source' => 'student_verification_retry'
            ];
        } else {
            $notes['success_details'] = [
                'captured_at' => now()->toISOString(),
                'amount_verified' => true,
                'manual_verification' => true,
            ];
        }
        
        $notes['payment_entity'] = $paymentEntity->toArray();
        $notes['updated_at'] = now()->toISOString();
        
        $existingPayment->update([
            'razorpay_signature' => $request->razorpay_signature,
            'status' => $status,
            'paid_date' => $status === 'received' ? now() : null,
            'notes' => json_encode($notes),
        ]);
    }

    
        private function logPaymentFailure($studentId, $bookingId, $failureDetails)
    {
    try {
        Payment::create([
            'student_id' => $studentId,
            'booking_request_id' => $bookingId,
            'type' => 'online',
            'pay_role' => 'student',
            'initiated_by' => $studentId,
            'status' => 'failed',
            'amount' => BusBookingRequest::find($bookingId)->fee ?? 0,
            'razorpay_order_id' => $failureDetails['razorpay_order_id'] ?? null,
            'razorpay_payment_id' => $failureDetails['razorpay_payment_id'] ?? null, // ✅ FIXED: Include payment ID
            'notes' => json_encode([
                'student_id' => $studentId,
                'booking_id' => $bookingId,
                'payment_type' => 'online',
                'pay_role' => 'student',
                'initiated_by' => $studentId,
                'created_at' => now()->toISOString(),
                'source' => $failureDetails['source'] ?? 'student_payment_failure',
                'failure_details' => $failureDetails,
            ]),
        ]);

    } catch (Exception $e) {
        Log::error('Failed to log payment failure', [
            'student_id' => $studentId,
            'booking_id' => $bookingId,
            'error' => $e->getMessage()
        ]);
    }
}

public function retryPayment(Request $request)
{
    $request->validate([
        'booking_id' => 'required|integer',
    ]);

    $student = auth()->user();
    
    // ✅ Get existing unpaid booking
    $booking = BusBookingRequest::where('id', $request->booking_id)
        ->where('student_id', $student->id)
        ->where('payment_status', 'unpaid')
        ->first();

    if (!$booking) {
        return response()->json([
            'success' => false,
            'message' => 'No unpaid booking found.'
        ]);
    }

    // ✅ Check route capacity (booking might be old)
    $routeId = $booking->route_id;
    $totalCapacity = Vehicle::where('route_id', $routeId)
        ->where('status', 'active')
        ->sum('capacity');
    
    $currentBookings = BusBookingRequest::where('route_id', $routeId)
        ->where('payment_status', 'paid')
        ->whereIn('status', ['bus_assigned', 'confirmed'])
        ->count();

    if ($currentBookings >= $totalCapacity) {
        return response()->json([
            'success' => false,
            'message' => 'Route is now full. Your booking slot has expired.'
        ]);
    }

    try {
        // ✅ Create new Razorpay order for existing booking
        $api = new Api(config('razorpay.key'), config('razorpay.secret'));
        
        $orderData = [
            'receipt' => 'RETRY_' . $booking->id . '_' . time(),
            'amount' => $booking->fee * 100,
            'currency' => 'INR',
            'payment_capture' => 1,
            'notes' => [
                'student_id' => $student->id,
                'booking_id' => $booking->id,
                'student_name' => $student->name,
                'student_email' => $student->email,
                'route_id' => $booking->route_id,
                'boarding_point_id' => $booking->boarding_point_id,
                'pay_role' => 'student',
                'final_fee' => $booking->fee,
                'payment_type' => 'student_booking_retry'
            ]
        ];

        $order = $api->order->create($orderData);

        Log::info('Student payment retry order created', [
            'student_id' => $student->id,
            'booking_id' => $booking->id,
            'order_id' => $order['id'],
            'amount' => $booking->fee,
            'type' => 'retry'
        ]);

        return response()->json([
            'success' => true,
            'razorpay_order' => true,
            'order_id' => $order['id'],
            'amount' => $booking->fee,
            'razorpay_key' => config('razorpay.key'),
            'booking_id' => $booking->id,
            'student_name' => $student->name,
            'student_email' => $student->email,
            'student_phone' => $student->phone ?? '',
            'message' => 'Retry payment order created successfully.'
        ]);

    } catch (Exception $e) {
        Log::error('Student payment retry failed', [
            'student_id' => $student->id,
            'booking_id' => $booking->id,
            'error' => $e->getMessage()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Payment retry failed. Please try again later.'
        ]);
    }
}


public function getPaymentHistory(Request $request)
{
    try {
        $bookingId = $request->booking_id;
        
        // ✅ Get booking for current student
        $booking = BusBookingRequest::where('id', $bookingId)
                                   ->where('student_id', auth()->id())
                                   ->with(['route', 'boardingPoint', 'vehicle'])
                                   ->first();
        
        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found'
            ]);
        }

        // ✅ FETCH REAL PAYMENT HISTORY FROM PAYMENTS TABLE
        $payments = Payment::where('booking_request_id', $bookingId)
                          ->where('student_id', auth()->id())
                          ->orderBy('created_at', 'desc')
                          ->get();

        // ✅ Create comprehensive payment history from real data
        $paymentHistory = [];
        
        // 1. Always show booking created first
        $paymentHistory[] = [
            'id' => 'booking_' . $booking->id,
            'type' => 'booking_created',
            'status' => 'success',
            'amount' => 0,
            'message' => 'Bus booking created successfully',
            'timestamp' => $booking->created_at->format('d M Y, h:i A'),
            'details' => 'Booking initiated for Route: ' . ($booking->route->title ?? 'N/A') . ', Boarding Point: ' . ($booking->boardingPoint->title ?? 'N/A'),
            'transaction_id' => 'BOOKING_' . $booking->id,
            'failure_reason' => null
        ];

        // 2. Add all payment attempts from payments table
        foreach ($payments as $index => $payment) {
            $notes = $payment->notes ? json_decode($payment->notes, true) : [];
            
            // Determine status
            $status = $payment->status; // 'received', 'failed', 'processing', etc.
            $displayStatus = match($status) {
                'received' => 'success',
                'failed' => 'failed',
                'processing' => 'pending',
                default => 'pending'
            };

            // Get failure reason if failed
            $failureReason = null;
            if ($status === 'failed') {
                $failureReason = $notes['failure_details']['error_description'] ?? 
                               $notes['failure_details']['error_code'] ?? 
                               'Payment processing failed';
            }

            // Create message based on status
            $message = match($status) {
                'received' => 'Payment completed successfully',
                'failed' => 'Payment attempt failed',
                'processing' => 'Payment is being processed',
                default => 'Payment attempt initiated'
            };

            // Additional details
            $details = match($status) {
                'received' => 'Payment of ₹' . number_format($payment->amount, 2) . ' processed via Razorpay Gateway',
                'failed' => 'Payment of ₹' . number_format($payment->amount, 2) . ' failed - ' . ($failureReason ?? 'Unknown error'),
                'processing' => 'Payment of ₹' . number_format($payment->amount, 2) . ' is being verified',
                default => 'Payment attempt for ₹' . number_format($payment->amount, 2)
            };

            $paymentHistory[] = [
                'id' => 'payment_' . $payment->id,
                'type' => 'payment_' . $displayStatus,
                'status' => $displayStatus,
                'amount' => $payment->amount,
                'message' => $message,
                'timestamp' => $payment->created_at->format('d M Y, h:i A'),
                'details' => $details,
                'transaction_id' => $payment->razorpay_payment_id ?? $payment->razorpay_order_id ?? 'TXN_' . $payment->id,
                'failure_reason' => $failureReason,
                'razorpay_order_id' => $payment->razorpay_order_id,
                'razorpay_payment_id' => $payment->razorpay_payment_id,
                'payment_method' => $payment->type ?? 'online',
                'gateway_status' => $payment->status
            ];
        }

        // 3. Add bus assignment if vehicle is assigned and payment is successful
        if ($booking->vehicle_id && $booking->payment_status === 'paid') {
            $paymentHistory[] = [
                'id' => 'bus_assignment_' . $booking->id,
                'type' => 'bus_assigned',
                'status' => 'success',
                'amount' => 0,
                'message' => 'Bus assigned to your booking',
                'timestamp' => $booking->updated_at->format('d M Y, h:i A'),
                'details' => 'Bus Number: ' . ($booking->vehicle->busNo ?? 'N/A') . ' assigned by admin',
                'transaction_id' => 'BUS_ASSIGN_' . $booking->id,
                'failure_reason' => null
            ];
        }

        // 4. If no payments exist but booking exists, show pending
        if ($payments->isEmpty() && $booking->payment_status === 'unpaid') {
            $paymentHistory[] = [
                'id' => 'payment_pending_' . $booking->id,
                'type' => 'payment_pending',
                'status' => 'pending',
                'amount' => $booking->fee,
                'message' => 'Payment is pending',
                'timestamp' => 'Current',
                'details' => 'Awaiting payment completion for ₹' . number_format($booking->fee, 2),
                'transaction_id' => null,
                'failure_reason' => null
            ];
        }

        // ✅ Sort by creation time (newest first, but keep booking creation at top)
        $bookingCreated = array_shift($paymentHistory); // Remove booking creation
        $sortedPayments = collect($paymentHistory)->sortByDesc(function($item) {
            return $item['timestamp'] === 'Current' ? now() : \Carbon\Carbon::createFromFormat('d M Y, h:i A', $item['timestamp']);
        })->values()->all();
        
        // Put booking creation back at the top
        array_unshift($sortedPayments, $bookingCreated);

        // ✅ Get payment statistics
        $totalAttempts = $payments->count();
        $successfulPayments = $payments->where('status', 'received')->count();
        $failedPayments = $payments->where('status', 'failed')->count();
        $pendingPayments = $payments->whereIn('status', ['processing', 'pending'])->count();

        return response()->json([
            'success' => true,
            'history' => $sortedPayments,
            'booking_info' => [
                'id' => $booking->id,
                'route' => $booking->route->title ?? 'N/A',
                'boarding_point' => $booking->boardingPoint->title ?? 'N/A',
                'total_amount' => $booking->fee,
                'paid_amount' => $booking->paid_fee ?? 0,
                'current_status' => $booking->payment_status,
                'booking_status' => $booking->status,
                'vehicle_assigned' => $booking->vehicle_id ? true : false,
                'vehicle_number' => $booking->vehicle->busNo ?? null,
                'created_at' => $booking->created_at->format('d M Y, h:i A'),
                'last_updated' => $booking->updated_at->format('d M Y, h:i A')
            ],
            'payment_stats' => [
                'total_attempts' => $totalAttempts,
                'successful_payments' => $successfulPayments,
                'failed_payments' => $failedPayments,
                'pending_payments' => $pendingPayments,
                'latest_payment' => $payments->first() ? [
                    'id' => $payments->first()->id,
                    'status' => $payments->first()->status,
                    'amount' => $payments->first()->amount,
                    'created_at' => $payments->first()->created_at->format('d M Y, h:i A')
                ] : null
            ]
        ]);

    } catch (\Exception $e) {
        \Log::error('Payment History Error: ' . $e->getMessage(), [
            'booking_id' => $request->booking_id ?? null,
            'student_id' => auth()->id(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Unable to fetch payment history',
            'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
        ]);
    }
}
}