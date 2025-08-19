<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\VehicleLocation;
use Carbon\Carbon;

class VehicleLocationApiController extends Controller
{
     public function traccar(Request $request)
{
    \Log::info('Traccar Payload:', $request->all());

    // Extract nested fields
    $deviceId = $request->input('device_id');
    $latitude = $request->input('location.coords.latitude');
    $longitude = $request->input('location.coords.longitude');
    $timestamp = $request->input('location.timestamp'); // Optional, if you want to store Traccar's time

    // Validate required fields
    if (!$deviceId || !$latitude || !$longitude) {
        return response()->json(['error' => 'Missing required fields'], 400);
    }

    //Lookup vehicle by device ID
    $vehicle = Vehicle::where('device_id', $deviceId)->first();

    if (!$vehicle) {
        return response()->json(['error' => 'Device not registered'], 404);
    }

    //Check allowed tracking time
    // $now = Carbon::now();  // Current time in server timezone

    // $morningStart  = Carbon::createFromTime(6, 30);   // 6:30 AM
    // $morningEnd    = Carbon::createFromTime(9, 30);   // 9:30 AM
    // $eveningStart  = Carbon::createFromTime(16, 10);  // 4:10 PM
    // $eveningEnd    = Carbon::createFromTime(19, 30);  // 7:30 PM

    // $inMorning = $now->between($morningStart, $morningEnd);
    // $inEvening = $now->between($eveningStart, $eveningEnd);

    // if (!($inMorning || $inEvening)) {
    //     \Log::info("GPS data rejected: outside permitted time window");
    //     // ❌ Outside tracking hours
    //     return response()->json(['message' => 'Tracking skipped (outside allowed hours).'], 200);
    // }


    //Save vehicle location
    VehicleLocation::create([
        'vehicle_id'    => $vehicle->id,
        'latitude'      => $latitude,
        'longitude'     => $longitude,
        'recorded_at'   => now(), // or use now() if timestamp is not provided 'recorded_at' => Carbon::parse($timestamp)->timezone('Asia/Kolkata'),
        'device_status' => 'online'
    ]);

    return response()->json(['status' => 'Location saved']);
}



    public function latest(Request $request)
{
    if ($request->has('vehicle_id')) {
        $location = VehicleLocation::where('vehicle_id', $request->vehicle_id)
            ->latest('recorded_at')
            ->first();

        if ($location) {
            $data = $location->toArray();
            // $data['recorded_at'] = Carbon::parse($location->recorded_at)
            //     ->timezone('Asia/Kolkata')
            //     ->toDateTimeString();
            $data['recorded_at'] = Carbon::parse($location->recorded_at)->toDateTimeString();

            return response()->json($data);
        }
    }

    return response()->json([]);
}

}
