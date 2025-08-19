<?php

namespace App\Http\Controllers;

use App\Models\BoardingPoint;
use Illuminate\Http\Request;
use App\Models\AcademicYear;
use App\Models\FeeGroup;
use App\Models\BusRoute;

class BoardingPointController extends Controller
{
    public function index()
    {
        $boardingPoints = BoardingPoint::with(['feeGroup', 'academicYear', 'routes'])->latest()->get();
        return view('boarding_points.index', compact('boardingPoints'));
    }

    public function create()
    {
        $feeGroups = FeeGroup::all();
        $academicYears = AcademicYear::all();
        $routes = BusRoute::all();
        return view('boarding_points.create', compact('feeGroups', 'academicYears', 'routes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'route_ids' => 'required|array',
            'route_ids.*' => 'exists:bus_routes,id',
            'fee_group_id' => 'required|exists:fee_groups,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'assigned_date' => 'required|date',
        ]);

        $boardingPoint = BoardingPoint::create([
            'title' => $request->title,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'fee_group_id' => $request->fee_group_id,
            'academic_year_id' => $request->academic_year_id,
            'assigned_date' => $request->assigned_date,
        ]);

        $boardingPoint->routes()->attach($request->route_ids);

        return redirect()->route('admin.boarding-points.index')->with('success', 'Boarding Point created successfully.');
    }

    public function edit(string $id)
    {
        $boardingPoint = BoardingPoint::with('routes')->findOrFail($id);
        $feeGroups = FeeGroup::all();
        $academicYears = AcademicYear::all();
        $routes = BusRoute::all();

        return view('boarding_points.edit', compact('boardingPoint', 'feeGroups', 'academicYears', 'routes'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'route_ids' => 'required|array',
            'route_ids.*' => 'exists:bus_routes,id',
            'fee_group_id' => 'required|exists:fee_groups,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'assigned_date' => 'required|date',
        ]);

        $boardingPoint = BoardingPoint::findOrFail($id);

        $boardingPoint->update([
            'title' => $request->title,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'fee_group_id' => $request->fee_group_id,
            'academic_year_id' => $request->academic_year_id,
            'assigned_date' => $request->assigned_date,
        ]);

        $boardingPoint->routes()->sync($request->route_ids);

        return redirect()->route('admin.boarding-points.index')->with('success', 'Boarding Point updated successfully.');
    }

    public function destroy(string $id)
    {
        $boardingPoint = BoardingPoint::findOrFail($id);
        $boardingPoint->routes()->detach(); // Optional but clean
        $boardingPoint->delete();

        return redirect()->route('admin.boarding-points.index')->with('success', 'Boarding Point deleted successfully.');
    }
}
