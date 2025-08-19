<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\BusRoute;
use App\Models\RTOInstruction;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('route.boardingPoints')->get()
            ->sortBy([
                fn($a, $b) => strcmp($a->type, $b->type),
                fn($a, $b) => ((int) filter_var($a->busNo, FILTER_SANITIZE_NUMBER_INT)) <=>
                              ((int) filter_var($b->busNo, FILTER_SANITIZE_NUMBER_INT))
            ])->values();

        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $routes = BusRoute::all();
        $rtoInstruction = RTOInstruction::first(); // ✅ Get instruction for collapse

        return view('admin.vehicles.create', compact('routes', 'rtoInstruction'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:Bus,Car',
            'registrationNo' => 'required|string|max:255',
            'busNo' => 'nullable|string|max:255',
            'capacity' => 'nullable|integer',
            'driver_name' => 'nullable|string',
            'driver_phone_number' => 'nullable|string',
            'driver_email' => 'nullable|email',
            'bus_coordinator_name' => 'nullable|string',
            'bus_coordinator_phone_number' => 'nullable|string',
            'bus_coordinator_email' => 'nullable|email',
            'route_id' => 'nullable|exists:bus_routes,id',
            'otherDetails' => 'nullable|string',
            'vehicleMaker' => 'required|string',
            'insuranceFromDate' => 'required|date',
            'insuranceToDate' => 'required|date',
            'fitnessFromDate' => 'required|date',
            'fitnessToDate' => 'required|date',
            'taxFromDate' => 'required|date',
            'taxToDate' => 'required|date',
            'permitFromDate' => 'nullable|date',
            'permitToDate' => 'nullable|date',
            'pollutionFromDate' => 'required|date',
            'pollutionToDate' => 'required|date',
            'taxType' => 'required|string',
            'hasRC' => 'required|boolean',
            'rcBook' => 'required|string',
            'device_id' => 'required|string',
            'status' => 'required|in:active,deactive,maintenance',
            'rc_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('rc_file')) {
            $rcFile = $request->file('rc_file')->store('rc_files', 'public');
            $validated['rc_file'] = $rcFile;
        }

        Vehicle::create($validated);

        return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle created successfully.');
    }

    public function edit(Vehicle $vehicle)
    {
        $routes = BusRoute::all();
        return view('admin.vehicles.edit', compact('vehicle', 'routes'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'type' => 'required|in:Bus,Car',
            'registrationNo' => 'required|string|max:255',
            'busNo' => 'nullable|string|max:255',
            'capacity' => 'nullable|integer',
            'driver_name' => 'nullable|string',
            'driver_phone_number' => 'nullable|string',
            'driver_email' => 'nullable|email',
            'bus_coordinator_name' => 'nullable|string',
            'bus_coordinator_phone_number' => 'nullable|string',
            'bus_coordinator_email' => 'nullable|email',
            'route_id' => 'nullable|exists:bus_routes,id',
            'otherDetails' => 'nullable|string',
            'vehicleMaker' => 'required|string',
            'insuranceFromDate' => 'required|date',
            'insuranceToDate' => 'required|date',
            'fitnessFromDate' => 'required|date',
            'fitnessToDate' => 'required|date',
            'taxFromDate' => 'required|date',
            'permitFromDate' => 'nullable|date',
            'permitToDate' => 'nullable|date',
            'pollutionFromDate' => 'required|date',
            'pollutionToDate' => 'required|date',
            'taxType' => 'required|string',
            'hasRC' => 'required|boolean',
            'rcBook' => 'required|string',
            'device_id' => 'required|string',
            'status' => 'required|in:active,deactive,maintenance',
            'rc_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('rc_file')) {
            $validated['rc_file'] = $request->file('rc_file')->store('rc_files', 'public');
        }

        $vehicle->update($validated);

        return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle deleted successfully.');
    }

    public function show($id)
    {
        $vehicle = Vehicle::with(['route.boardingPoints'])->findOrFail($id);
        return view('admin.vehicles.show', compact('vehicle'));
    }

    public function downloadRC(Vehicle $vehicle)
    {
        if (!$vehicle->rc_file) {
            abort(404, 'RC file not found.');
        }

        $path = storage_path('app/public/' . $vehicle->rc_file);

        if (!file_exists($path)) {
            abort(404, 'RC file missing on server.');
        }

        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $filename = 'RC_Book_' . $vehicle->registrationNo . '.' . $ext;

        return response()->download($path, $filename);
    }

    public function rtoInstructionView()
    {
        $instruction = RTOInstruction::first();
        return view('admin.vehicles.rto_instruction', compact('instruction'));
    }
}