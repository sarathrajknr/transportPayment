<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusBookingRequest;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use PDF;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        // Get student's booking
        $booking = BusBookingRequest::with(['route', 'boardingPoint', 'vehicle'])
        ->where('student_id', $user->id)
        ->whereNotIn('status', ['cancelled', 'refunded'])
        ->orderBy('created_at', 'desc')
        ->first();
    
        return view('student.dashboard', compact('booking'));
    }

    // ✅ CORRECTED PROFILE METHOD
    public function paymentDetails()
    {
        $student = Auth::user();
        
        // Get student's current booking with all related data
        $booking = BusBookingRequest::where('student_id', $student->id)
            ->with([
                'route', 
                'boardingPoint', 
                'vehicle',
                'feeReduction'  // Correct relationship name based on your model
            ])
            ->whereNotIn('status', ['cancelled', 'refunded']) // Exclude cancelled bookings
            ->orderBy('created_at', 'desc')
            ->first();

        // Get payment history for this student's booking
        $paymentHistory = [];
        if ($booking) {
            // Use correct field name 'booking_request_id' based on Payment model
            $paymentHistory = Payment::where('booking_request_id', $booking->id)
                ->where('student_id', $student->id)
                ->with(['bookingRequest', 'webhookLogs']) // Include related data
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('student.payment-details', compact('student', 'booking', 'paymentHistory'));
    }

    public function downloadReceipt($bookingId)
    {
        $student = Auth::user();
        
        // Get booking with all related data
        $booking = BusBookingRequest::where('id', $bookingId)
            ->where('student_id', $student->id)
            ->with(['route', 'boardingPoint', 'vehicle', 'feeReduction'])
            ->first();

        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found.');
        }

        if ($booking->payment_status !== 'paid') {
            return redirect()->back()->with('error', 'Receipt is only available for paid bookings.');
        }

        // Get payment details
        $payment = Payment::where('booking_request_id', $booking->id)
            ->where('student_id', $student->id)
            ->where('status', 'received')
            ->first();

        if (!$payment) {
            return redirect()->back()->with('error', 'Payment record not found.');
        }

        // Prepare data for PDF
        $data = [
            'student' => $student,
            'booking' => $booking,
            'payment' => $payment,
            'paymentId' => 'VJEC-TR-P-' . $payment->id,
            'receiptNo' => 'RCP-' . str_pad($booking->id, 6, '0', STR_PAD_LEFT),
            'generatedDate' => Carbon::now()->format('d M Y, h:i A')
        ];

        // Generate PDF
        $pdf = PDF::loadView('student.receipt', $data);
        
        // Download PDF with proper filename
        $filename = 'Transport_Receipt_' . $data['receiptNo'] . '_' . $student->admission_no . '.pdf';
        
        return $pdf->download($filename);
    }

}