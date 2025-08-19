<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusBookingRequest;
use App\Models\BusDeallocationRequest;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DeallocationController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();

        $booking = BusBookingRequest::with(['route', 'boardingPoint'])
            ->where('student_id', Auth::id())
            ->where('status', 'bus_assigned')
            ->first();
        

        return view('student.deallocation.index', compact('booking'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'route_id' => 'required|exists:bus_routes,id',
            'boarding_point_id' => 'required|exists:boarding_points,id',
            'from_date' => 'required|date',
            'reason' => 'required|string',
        ]);

        BusDeallocationRequest::create([
            'student_id' => Auth::id(),
            'route_id' => $request->route_id,
            'boarding_point_id' => $request->boarding_point_id,
            'from_date' => $request->from_date,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Deallocation request submitted.');
    }
}
