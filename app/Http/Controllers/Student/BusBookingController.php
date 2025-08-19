<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\BusRouteRequest;
use App\Models\BoardingPoint;
use App\Models\RouteDetail;
use App\Models\BusRoute;
use App\Models\FeeGroup;
use App\Models\BusBookingRequest;
use Carbon\Carbon;
use App\Models\TermAndCondition;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;


class BusBookingController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $terms = TermAndCondition::where('course', $user->course)->where('status', 1)->first();
        
        $routes = BusRoute::all();

        // ✅ Get existing booking
    $booking = BusBookingRequest::with(['route', 'boardingPoint', 'vehicle'])
        ->where('student_id', $user->id)
        ->whereNotIn('status', ['cancelled', 'refunded'])
        ->orderBy('created_at', 'desc')
        ->first();

        return view('student.bus-booking', compact('routes', 'terms', 'booking'));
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

    public function create()
    {
        $routes = BusRoute::all(); // Fetch all routes
        $boardingPoints = BoardingPoint::all(); // Fetch all boarding points

        return view('student.bus-booking.create', compact('routes', 'boardingPoints'));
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

    // ✅ COMMENTED OUT - This method will conflict with PaymentController

    //  public function store(Request $request)
    // {

    //     $existing = BusBookingRequest::where('student_id', auth()->id())
    //         ->where('status', '!=', 'cancelled')
    //         ->first();

    //     if ($existing) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'You have already booked a bus. Only one booking is allowed.'
    //         ]);
    //     }

    //     $vehicle = Vehicle::where('route_id', $request->route_id)->first();

    //     if (!$vehicle) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'No vehicle found for this route.'
    //         ]);
    //     }

    //     // Check capacity
    //     $capacity = $vehicle->capacity ?? 0;
    //     $currentBookings = BusBookingRequest::where('vehicle_id', $vehicle->id)
    //         ->where('status', '!=', 'cancelled')
    //         ->count();

    //     if ($currentBookings >= $capacity) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'All buses for this route have been booked.'
    //         ]);
    //     }

    //     // All checks passed, create booking

    //     $booking = new BusBookingRequest();
    //     $booking->student_id = auth()->id();
    //     $booking->route_id = $request->route_id;
    //     $booking->boarding_point_id = $request->boarding_point_id;
    //     $booking->vehicle_id = $vehicle->id;
    //     $booking->fee = $request->fee;
    //     $booking->status = 'pending';
    //     $booking->payment_status = 'paid';
    //     $booking->save();

    //     return response()->json(['success' => true]);
    // }

    // public function showPaymentPage(Request $request)
    // {
    //     $routeId = $request->route_id;
    //     $boardingPointId = $request->boarding_point_id;
       
    //     $route = \App\Models\BusRoute::find($routeId);
    //     $boardingPoint = \App\Models\BoardingPoint::find($boardingPointId);
    //     $vehicle = Vehicle::where('route_id', $routeId)->first();

    //     if (!$vehicle) {
    //         return redirect()
    //             ->route('student.bus-booking')
    //             ->with('error', 'No vehicle assigned to this route.');
    //     }
    //      $fee = $boardingPoint->feeGroup->total_amount ?? 0;
    //     // Check current bookings
    //     $capacity = $vehicle->capacity ?? 0;

    //     $currentBookings = BusBookingRequest::where('vehicle_id', $vehicle->id)
    //         ->where('status', '!=', 'cancelled')
    //         ->count();

    //     if ($currentBookings >= $capacity) {
    //         return redirect()
    //             ->route('student.bus.booking')
    //             ->with('error', 'All buses for this route have been booked.');
    //     }


    //     $route = BusRoute::find($routeId);
    //     $boardingPoint = BoardingPoint::find($boardingPointId);

    //     return view('student.bus-booking.payment', compact('route', 'boardingPoint', 'fee'));
    // }  
    

    public function showBookingForm()
    {
        $routes = BusRoute::all();
        $boardingPoints = BoardingPoint::all();

        return view('student.bus-booking', compact('routes', 'boardingPoints'));
    }

    //✅ COMMENTED OUT - This method also bypasses payment

    // public function processPayment(Request $request)
    // {
    //     $exists = BusBookingRequest::where('student_id', auth()->id())
    //     ->where('status', '!=', 'cancelled')
    //     ->exists();

    //     if ($exists) {
    //         return redirect()->route('student.bus.booking')
    //             ->with('error', 'You have already booked a bus. You cannot book twice.');
    //     }

    //     $vehicle = Vehicle::where('route_id', $request->route_id)->first();

    //     if (!$vehicle) {
    //         return redirect()->route('student.bus-booking')
    //             ->with('error', 'No vehicle found for this route.');
    //     }

    //     $booking = new BusBookingRequest();
    //     $booking->student_id = auth()->id();
    //     $booking->route_id = $request->route_id;
    //     $booking->boarding_point_id = $request->boarding_point_id;
    //     $booking->vehicle_id = $vehicle->id;
    //     $booking->fee = $request->fee;
    //     $booking->status = 'pending';
    //     $booking->payment_status = 'paid';
    //     $booking->save();

    //     return redirect()->route('student.dashboard')
    //         ->with('success', 'Bus booking and payment successful!');
    // }

    // public function checkVacancy($routeId)
    // {
    //     // Find a vehicle assigned to this route
    //     $vehicle = \App\Models\Vehicle::where('route_id', $routeId)->first();

    //     if (!$vehicle) {
    //         return response()->json(['vacancy' => false, 'message' => 'No vehicle found for this route.']);
    //     }

    //     // Check vehicle capacity
    //     $capacity = $vehicle->capacity ?? 0;

    //     // Count current bookings for this vehicle
    //     $currentBookings = \App\Models\BusBookingRequest::where('vehicle_id', $vehicle->id)
    //         ->where('status', '!=', 'cancelled')
    //         ->count();

    //     // Debug log to see what's happening
    //     \Log::info("Checking vehicle vacancy", [
    //         'route_id' => $routeId,
    //         'vehicle_id' => $vehicle->id,
    //         'capacity' => $capacity,
    //         'current_bookings' => $currentBookings,
    //     ]);

    //     if ($currentBookings < $capacity) {
    //         return response()->json(['vacancy' => true]);
    //     } else {
    //         return response()->json(['vacancy' => false, 'message' => 'Vehicle full.']);
    //     }
    // }
    // public function checkExistingBooking()
    // {
    //     $exists = BusBookingRequest::where('student_id', auth()->id())
    //         ->where('status', '!=', 'cancelled')
    //         ->exists();

    //     return response()->json([
    //         'exists' => $exists,
    //         'message' => $exists
    //             ? 'You have already booked a bus. Only one booking is allowed.'
    //             : ''
    //     ]);
    // }

    // Update your existing checkVacancy method:

    public function checkVacancy($routeId)
{
    // Step 1: Get total seat capacity across all vehicles on this route
    $totalCapacity = \App\Models\Vehicle::where('route_id', $routeId)->sum('capacity');

    if ($totalCapacity === 0) {
        return response()->json([
            'vacancy' => false,
            'message' => 'No vehicle found or capacity defined for this route.',
        ]);
    }

    // Step 2: Get count of students who are either:
    // - already assigned a bus, OR
    // - have paid but waiting for bus assignment
    $assigned = \App\Models\BusBookingRequest::where('route_id', $routeId)
        ->whereIn('status', ['bus_assigned'])
        ->count();

    $paidNotAssigned = \App\Models\BusBookingRequest::where('route_id', $routeId)
        ->where('status', 'pending')
        ->where('payment_status', 'paid')
        ->count();

    $filledSeats = $assigned + $paidNotAssigned;
    $availableSeats = $totalCapacity - $filledSeats;

    return response()->json([
        'vacancy' => $availableSeats > 0,
        'available_seats' => $availableSeats,
        'message' => $availableSeats > 0
            ? "✅ $availableSeats seat(s) available."
            : "❌ No seats available for this route.",
    ]);
}


// Update your existing checkExistingBooking method:
public function checkExistingBooking()
{
    $existingBooking = BusBookingRequest::where('student_id', auth()->id())
        ->where('status', '!=', 'cancelled')
        ->first();

    if ($existingBooking) {
        $message = 'You have already booked a bus.';
        
        if ($existingBooking->payment_status === 'unpaid') {
            $message .= ' Your payment is still pending. Please complete the payment.';
        } else {
            $message .= ' Only one booking is allowed per student.';
        }

        return response()->json([
            'exists' => true,
            'message' => $message,
            'booking_status' => $existingBooking->payment_status,
            'booking_id' => $existingBooking->id
        ]);
    }

    return response()->json([
        'exists' => false,
        'message' => ''
    ]);
}

}