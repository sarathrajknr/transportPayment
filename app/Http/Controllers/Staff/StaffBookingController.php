<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusRoute;
use App\Models\RouteDetail;
use App\Models\BoardingPoint;
use App\Models\FeeGroup;
use App\Models\BusBookingRequest;
use Illuminate\Support\Facades\Auth;

class StaffBookingController extends Controller
{
    public function index()
    {
        $routes = BusRoute::where('status', 1)->get();
        return view('staff.bus-booking', compact('routes'));
    }

    public function getBoardingPoints($routeId)
    {
        $boardingPointIds = RouteDetail::where('route_id', $routeId)
            ->pluck('boarding_point_id');
        $boardingPoints = BoardingPoint::whereIn('id', $boardingPointIds)
            ->get(['id', 'title']); // only return what's neede
        return response()->json($boardingPoints);
    }

   
    public function getFeeGroup($boardingPointId)
    {
        $boardingPoint = BoardingPoint::with('feeGroup')->find($boardingPointId);

        if (!$boardingPoint || !$boardingPoint->feeGroup) {
            return response()->json([], 404);
        }
        $feeGroup = $boardingPoint->feeGroup;
        return response()->json([
            'amount_perday' => $boardingPoint->feeGroup->amount_perday,
            'total_amount' => $boardingPoint->feeGroup->total_amount,
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'route_id' => 'required|exists:bus_routes,id',
            'boarding_point_id' => 'required|exists:boarding_points,id',
            'fee' => 'required|numeric'
        ]);
        $staffId = auth()->user()->id;

        $boardingPoint = BoardingPoint::findOrFail($request->boarding_point_id);
        $fee = $boardingPoint->fee;
        
        $booking = new BusBookingRequest();
        $booking->student_id = Auth::id();
        $booking->route_id = $request->route_id;
        $booking->boarding_point_id = $request->boarding_point_id;
        $booking->status = 'pending';
        $booking->fee = $request->fee;
        $booking->payment_status = 'paid';
        $booking->role = 'staff';
        $booking->save();

        return redirect()->back()->with('success', 'Bus booking request submitted.');
    }
}
