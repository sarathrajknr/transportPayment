<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusBookingRequest;
use App\Models\Vehicle;

class BusBookingRequestController extends Controller
{
    public function index()
    {
        $requests = BusBookingRequest::with(['student', 'route', 'boardingPoint'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.bus_booking_requests.index', compact('requests'));
    }

    public function approve($id)
    {
        $booking = BusBookingRequest::findOrFail($id);

        $booking->status = 'approved';
        $booking->save();

        return back()->with('success', 'Booking approved!');
    }

    public function reject($id)
    {
        $booking = BusBookingRequest::findOrFail($id);
        $booking->status = 'rejected';
        $booking->save();

        return back()->with('success', 'Booking rejected!');
    }

    public function showAssignVehicleForm($id)
    {
        $booking = BusBookingRequest::with(['route', 'boardingPoint'])->findOrFail($id);

        // Get all vehicles on this route
        $vehicles = Vehicle::where('route_id', $booking->route_id)->get();

        // Compute available seats for each vehicle
        foreach ($vehicles as $vehicle) {
            $bookedSeats = BusBookingRequest::where('vehicle_id', $vehicle->id)
                ->where('status', 'approved')
                ->count();
            $vehicle->available_seats = $vehicle->capacity - $bookedSeats;
        }

        // Admin is allowed to assign buses regardless of availability
        return view('admin.bus_booking_requests.assign_vehicle', compact('booking', 'vehicles'));
    }

    public function assignVehicle(Request $request, $id)
    {
        $booking = BusBookingRequest::findOrFail($id);
        $vehicle = Vehicle::findOrFail($request->vehicle_id);


        $assignedCount = BusBookingRequest::where('vehicle_id', $vehicle->id)
            ->where('status', 'bus_assigned')
            ->count();

        if ($assignedCount >= $vehicle->capacity) {
            return back()->with('error', 'All seats in this vehicle are occupied!');
        }
        $booking->vehicle_id = $vehicle->id;
        $booking->status = 'bus_assigned';
        $booking->save();

        return redirect()->route('admin.bus-booking-requests.index')
            ->with('success', 'Bus assigned successfully!');
    }

    public function show($id)
    {
        $request = BusBookingRequest::with(['student', 'route', 'boardingPoint'])->findOrFail($id);
        return view('admin.bus_booking_requests.show', compact('request'));
    }

}
