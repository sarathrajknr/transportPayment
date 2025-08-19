<?php

namespace App\Http\Controllers\PassIssuer;
use App\Http\Controllers\Controller;
use App\Models\DailyPass;
use App\Models\Vehicle;
use App\Models\BusRoute;
use Illuminate\Http\Request;

class DailyPassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dailypass = DailyPass::with(['vehicle', 'route'])->get();
        return view('passissuer.dailypass.index', compact('dailypass'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vehicles = Vehicle::all();
        $routes = BusRoute::all();
        return view('passissuer.dailypass.create', compact('vehicles', 'routes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'passenger_name' => 'required|string',
            'phone_number' => 'required|string',
            'date' => 'required|date',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'route_id' => 'nullable|exists:bus_routes,id', 
            'destination' => 'required|string',
            'remarks' => 'required|string',
        ]);

        DailyPass::create($validated);

        return redirect()->route('passissuer.dailypass.index')
            ->with('success', 'Daily pass created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DailyPass $dailypass)
    {
        $vehicles = Vehicle::all();
        $routes = BusRoute::all();
        return view('passissuer.dailypass.edit', compact('dailypass', 'vehicles', 'routes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DailyPass $dailyPass)
    {
        $validated = $request->validate([
            'passenger_name' => 'required|string',
            'phone_number' => 'required|string',
            'date' => 'required|date',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'route_id' => 'nullable|exists:routes,id', 
            'destination' => 'required|string',
            'remarks' => 'required|string',
        ]);

        $dailyPass->update($validated);

        return redirect()->route('passissuer.dailypass.index')
            ->with('success', 'Daily pass updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $dailyPass = DailyPass::findOrFail($id);
    $dailyPass->delete();

    return redirect()->route('passissuer.dailypass.index')
        ->with('success', 'Daily pass deleted successfully.');
}
}
