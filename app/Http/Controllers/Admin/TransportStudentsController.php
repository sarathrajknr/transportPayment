<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusRoute;
use App\Models\BoardingPoint;
use App\Models\BusBookingRequest;
use App\Models\TermAndCondition;
use App\Models\BusFeeReduction;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\FeeGroup;
use App\Models\RouteDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Razorpay\Api\Api;
use App\Models\Payment;
use carbon\Carbon;


class TransportStudentsController extends Controller
{
    public function index()
{
    // Fetch students with their booking requests
    $students = \App\Models\User::where('role', 'student')
        ->with('busBookingRequest') // Eager load booking requests
        ->paginate(10);

    return view('admin.transport_students.index', compact('students'));
}
    // public function create($student_id)
    // {
    //     $selectedStudent = \App\Models\User::where('role', 'student')->find($student_id);
    //     $terms = null;
    //     if ($selectedStudent && $selectedStudent->course) {
    //         $terms = \App\Models\TermAndCondition::where('course', $selectedStudent->course)->first();
    //     }
    //     $routes = \App\Models\BusRoute::all();
    //     $boardingPoints = \App\Models\BoardingPoint::all();
    //     return view('admin.transport_students.create', compact('selectedStudent', 'routes', 'boardingPoints', 'terms'));
    // }
        public function create($student_id, Request $request)
{
    $selectedStudent = \App\Models\User::where('role', 'student')->find($student_id);
    $terms = null;

    if ($selectedStudent && $selectedStudent->course) {
        $terms = \App\Models\TermAndCondition::where('course', $selectedStudent->course)->first();
    }

    $routes = \App\Models\BusRoute::all();
    $boardingPoints = \App\Models\BoardingPoint::all();

    // Check if this is a return from verification page
    $fromVerify = session('from_verification', false);

    if ($fromVerify) {
        // Only use session data if user is returning from verify page
        $previousData = session('transport_student_form', [
            'route' => null,
            'boarding_point' => null,
            'fee' => null,
            'reduction_amount' => 0,
            'reason' => null,
            'paid_fee' => null,
            'terms_accepted' => false,
        ]);
    } else {
        // Fresh create form (from index) → don't prefill
        $previousData = [
            'route' => null,
            'boarding_point' => null,
            'fee' => null,
            'reduction_amount' => 0,
            'reason' => null,
            'paid_fee' => null,
            'terms_accepted' => false,
        ];
    }

    // Clear session data after reading it
    session()->forget('transport_student_form');
    session()->forget('from_verification');

    return view('admin.transport_students.create', compact(
        'selectedStudent', 'routes', 'boardingPoints', 'terms', 'previousData'
    ));
}


    public function getBoardingPoints($routeId)
    {
       
        $boardingPointIds = RouteDetail::where('route_id', $routeId)
            ->pluck('boarding_point_id');
        
        $boardingPoints = \App\Models\BoardingPoint::with('feeGroup')
            ->whereIn('id', $boardingPointIds)
            ->get();

        return response()->json($boardingPoints);
    }

    public function getFeeGroup($boardingPointId)
    {
        $boardingPoint = BoardingPoint::with('feeGroup')->find($boardingPointId);

        if (!$boardingPoint || !$boardingPoint->feeGroup) {
            return response()->json([], 404);
        }

        $feeGroup = $boardingPoint->feeGroup;
        $feePerDay = $feeGroup->amount_perday;
        $totalAmount = $feeGroup->total_amount;

        return response()->json([
            'fee' => $boardingPoint->feeGroup->total_amount
        ]);
    }
    public function verifyDetails(Request $request)
    {
    $selectedStudent = \App\Models\User::find($request->input('student_id'));
    if (!$selectedStudent) {
        return redirect()->back()->withErrors(['error' => 'Student not found']);
    }

    $boardingPointId = $request->input('boarding_point');
    $boardingPoint = BoardingPoint::find($boardingPointId);
    if (!$boardingPoint) {
        return redirect()->back()->withErrors(['error' => 'Boarding point not found']);
    }

    $feeGroup = $boardingPoint->feeGroup;
    if (!$feeGroup) {
        return redirect()->back()->withErrors(['error' => 'Fee group not found for the selected boarding point']);
    }

    $fee = $feeGroup->total_amount;
    $feePerDay = $feeGroup->amount_perday;

    // Optional: capture reduction from form
    $reduction_amount = $request->input('reduction_amount', 0);
    $reason = $request->input('reason', '');
    $paid_fee = max(0, $fee - $reduction_amount);

    $route = \App\Models\BusRoute::find($request->input('route'));

    session([
    'transport_student_form' => [
        'route' => $route->id ?? '',
        'boarding_point' => $boardingPoint->id ?? '',
        'fee' => $fee ?? 0,
        'reduction_amount' => $reduction_amount ?? 0,
        'reason' => $reason ?? '',
        'paid_fee' => $paid_fee ?? $fee,
        'terms_accepted' => true,
    ],
    'from_verification' => true
]);


    return view('admin.transport_students.verify', compact(
        'selectedStudent', 'boardingPoint', 'fee', 'feePerDay', 'reduction_amount', 'reason', 'paid_fee', 'route'
    ));
    }




    // public function store(Request $request)
    // {
    //     // Validate and create booking request
    //     $validatedBooking = $request->validate([
    //         'student_id' => 'required|exists:users,id',
    //         'route' => 'required|exists:bus_routes,id',
    //         'boarding_point' => 'required|exists:boarding_points,id',
    //         'fee' => 'required|numeric',
    //         'final_fee' => 'required|numeric',
    //     ]);

    //     $booking = new \App\Models\BusBookingRequest();
    //     $booking->student_id = $validatedBooking['student_id'];
    //     $booking->route_id = $validatedBooking['route'];
    //     $booking->boarding_point_id = $validatedBooking['boarding_point'];
    //     $booking->fee = $validatedBooking['fee'];
    //     $booking->paid_fee = $validatedBooking['final_fee'];
    //     $booking->status = 'pending'; 
    //     $booking->payment_status = 'paid'; 
    //     // Add vehicle_id if available: $booking->vehicle_id = $request->input('vehicle_id');
    //     $booking->save();

    //     // Only create fee reduction if reduction_amount > 0
    //     $reductionAmount = $request->input('reduction_amount', 0);
    //     if ($reductionAmount > 0) {
    //         $validatedReduction = $request->validate([
    //             'reason' => 'required|string',
    //         ]);
    //         $reduction = new \App\Models\BusFeeReduction();
    //         $reduction->student_id = $booking->student_id;
    //         $reduction->booking_request_id = $booking->id;
    //         $reduction->reduction_amount = $reductionAmount;
    //         $reduction->reason = $validatedReduction['reason'];
    //         $reduction->reduction_date = now();
    //         $reduction->status = 'approved'; // or 'pending' based on your logic
    //         if ($request->user() && $request->user()->role === 'admin') {
    //             $reduction->admin_id = $request->user()->id;
    //         }
    //         $reduction->save();
    //     }

    //     return redirect()->route('admin.transport-students.show', $booking->student_id)->with('success', 'Transport student registered successfully.');
    // }


    public function show($id)
{
    $student = \App\Models\User::where('role', 'student')
        ->with('busBookingRequest', 'busBookingRequest.vehicle', 'busBookingRequest.feeReduction')
        ->findOrFail($id);
    return view('admin.transport_students.show', compact('student'));
}

public function checkSeatAvailability($routeId)
{
// Total seat capacity for all vehicles on this route
    $totalCapacity = \App\Models\Vehicle::where('route_id', $routeId)->sum('capacity');

    // Seats filled (students with active bookings and vehicle assigned)
    $assigned = BusBookingRequest::where('route_id', $routeId)
    ->whereIn('status', ['bus_assigned'])->count();

    // Paid but not yet assigned to a bus
    $paidNotAssigned = BusBookingRequest::where('route_id', $routeId)
    ->whereIn('status', ['pending'])->where('payment_status', 'paid')->count();

    $filledSeats = $assigned + $paidNotAssigned;
    $availableSeats = $totalCapacity - $filledSeats;

    return response()->json([
        'available_seats' => $availableSeats,
        'message' => $availableSeats > 0 
            ? "$availableSeats seat(s) available for this route."
            : "⚠️ No seats available for this route.",
        'status' => $availableSeats > 0 ? 'available' : 'full'
    ]);
}
}