<?php

namespace App\Http\Controllers\Supervisor;
use App\Models\FuelLog;
use App\Models\Vehicle;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FuelLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fuelLogs = FuelLog::with('vehicle')->latest()->get();
        return view('bussupervisor.fuels.index', compact('fuelLogs'));
    }

    public function create()
    {
        $vehicles = Vehicle::all();
        return view('bussupervisor.fuels.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'fuelType' => 'required|string|max:255',
            'quantity' => 'required|numeric',
            'amount' => 'required|numeric',
            'doneBy' => 'required|string|max:255',
        ]);

        FuelLog::create($validated);

        return redirect()->route('bussupervisor.fuels.index')->with('success', 'Fuel log added successfully.');
    }


    public function show(string $id)
    {
        //
    }


    public function edit($id)
    {
        $fuel = FuelLog::findOrFail($id);
        $vehicles = Vehicle::all();
        return view('bussupervisor.fuels.edit', compact('fuel', 'vehicles'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'fuelType' => 'required|string|max:255',
            'quantity' => 'required|numeric',
            'amount' => 'required|numeric',
            'doneBy' => 'required|string|max:255',
        ]);

        $fuel = FuelLog::findOrFail($id);
        $fuel->update($validated);

        return redirect()->route('bussupervisor.fuels.index')->with('success', 'Fuel log updated successfully.');
    }

    public function destroy($id)
    {
        $fuel = FuelLog::findOrFail($id);
        $fuel->delete();

        return redirect()->route('bussupervisor.fuels.index')->with('success', 'Fuel log deleted successfully.');
    }
}
