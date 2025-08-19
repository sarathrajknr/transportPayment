<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusBookingRequest;
use App\Models\BusDeallocationRequest;
use Carbon\Carbon;

class DeallocationController extends Controller
{
    public function index()
    {
        $students = BusBookingRequest::with(['student', 'route', 'boardingPoint'])
            ->where('status', 'assigned')
            ->get();

        foreach ($bookings as $booking) {
        $exists = \App\Models\BusDeallocationRequest::where('student_id', $booking->student_id)
            ->where('route_id', $booking->route_id)
            ->where('boarding_point_id', $booking->boarding_point_id)
            ->where('status', 'ongoing')
            ->exists();

        if (!$exists) {
            \App\Models\BusDeallocationRequest::create([
                'student_id' => $booking->student_id,
                'route_id' => $booking->route_id,
                'boarding_point_id' => $booking->boarding_point_id,
                'from_date' => \Carbon\Carbon::now()->format('Y-m-d'),
                'status' => 'ongoing',
                'reason' => 'Auto-added from assigned bus', // default reason
            ]);
        }
    }

    // Step 3: Fetch all ongoing deallocations
    $students = \App\Models\BusDeallocationRequest::with(['student', 'route', 'boardingPoint'])
        ->where('status', 'ongoing')
        ->get();

    return view('admin.bus_deallocation.index', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'boarding_point_id' => 'required|exists:boarding_points,id',
            'route_id' => 'required|exists:bus_routes,id',
            'from_date' => 'required|date',
            'reason' => 'required|string',
        ]);

        DeallocationRequest::create([
            'student_id' => $request->student_id,
            'boarding_point_id' => $request->boarding_point_id,
            'route_id' => $request->route_id,
            'from_date' => $request->from_date,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Deallocation request submitted.');
    }
}
