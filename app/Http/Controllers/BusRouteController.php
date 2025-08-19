<?php

namespace App\Http\Controllers;

use App\Models\BusRoute;
use App\Models\BoardingPoint;
use Illuminate\Http\Request;

class BusRouteController extends Controller
{
    public function index()
    {
        $routes = BusRoute::with('boardingPoints')->latest()->get();
        return view('admin.routes.index', compact('routes'));
    }

    public function create()
    {
        $boardingPoints = BoardingPoint::orderBy('title')->get();
        return view('admin.routes.create', compact('boardingPoints'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|boolean',
            'boarding_point_ids' => 'nullable|array',
            'boarding_point_ids.*' => 'exists:boarding_points,id',
        ]);

        $route = BusRoute::create([
            'title' => $request->title,
            'status' => $request->status,
        ]);

        if ($request->has('boarding_point_ids')) {
            $route->boardingPoints()->sync($request->boarding_point_ids);
        }

        return redirect()->route('admin.routes.index')->with('success', 'Route created successfully!');
    }

    public function edit($id)
    {
        $route = BusRoute::with('boardingPoints')->findOrFail($id);
        $boardingPoints = BoardingPoint::orderBy('title')->get();

        return view('admin.routes.edit', compact('route', 'boardingPoints'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|boolean',
            'boarding_point_ids' => 'nullable|array',
            'boarding_point_ids.*' => 'exists:boarding_points,id',
        ]);

        $route = BusRoute::findOrFail($id);
        $route->update([
            'title' => $request->title,
            'status' => $request->status,
        ]);

        if ($request->has('boarding_point_ids')) {
            $route->boardingPoints()->sync($request->boarding_point_ids);
        } else {
            $route->boardingPoints()->detach(); // clear all if none selected
        }

        return redirect()->route('admin.routes.index')->with('success', 'Route updated successfully!');
    }

    public function destroy($id)
    {
        $route = BusRoute::findOrFail($id);
        $route->boardingPoints()->detach(); // remove pivot records first
        $route->delete();

        return redirect()->route('admin.routes.index')->with('success', 'Route deleted successfully!');
    }

    public function show($id)
    {
        $route = BusRoute::with('boardingPoints')->findOrFail($id);

        // Get all boarding points
        $allPoints = \App\Models\BoardingPoint::all();

        // Separate assigned and unassigned
        $assignedPoints = $route->boardingPoints;
        $unassignedPoints = $allPoints->diff($assignedPoints);

        return view('admin.routes.show', compact('route', 'assignedPoints', 'unassignedPoints'));
    }

    public function assignBoardingPoint(Request $request, BusRoute $route)
    {
        $request->validate([
            'boarding_point_id' => 'required|exists:boarding_points,id'
        ]);

        $route->boardingPoints()->attach($request->boarding_point_id);

        return redirect()->route('admin.routes.show', $route->id)->with('success', 'Boarding point assigned.');
    }

    public function unassignBoardingPoint(BusRoute $route, $boardingPointId)
    {
        $route->boardingPoints()->detach($boardingPointId);

        return redirect()->route('admin.routes.show', $route->id)->with('success', 'Boarding point removed.');
    }


}
