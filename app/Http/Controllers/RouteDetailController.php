<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RouteDetail;
use App\Models\BusRoute;
use App\Models\BoardingPoint;
class RouteDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        $routeDetails = RouteDetail::with(['route', 'boardingPoint'])->get();
        return view('route_details.index', compact('routeDetails'));
    }

    /**
     * Show the form for creating a new resource.
     */
     public function create()
    {
        $routes = BusRoute::all();
        $boardingPoints = BoardingPoint::all();
        return view('route_details.create', compact('routes', 'boardingPoints'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'route_id' => 'required|exists:bus_routes,id',
            'boarding_point_id' => 'required|exists:boarding_points,id',
            'status' => 'required|in:Active,Inactive',
        ]);

        RouteDetail::create($request->all());

        return redirect()->route('admin.route-details.index')->with('success', 'Route Detail added successfully.');
    }

    public function edit(RouteDetail $routeDetail)
    {
        $routes = BusRoute::all();
        $boardingPoints = BoardingPoint::all();
        return view('admin.route_details.edit', compact('routeDetail', 'routes', 'boardingPoints'));
    }

    public function update(Request $request, RouteDetail $routeDetail)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,id',
            'boarding_point_id' => 'required|exists:boarding_points,id',
            'status' => 'required|in:Active,Inactive',
        ]);

        $routeDetail->update($request->all());
        return redirect()->route('admin.route_details.index')->with('success', 'Route Detail updated successfully.');
    }

    public function destroy(RouteDetail $routeDetail)
    {
        $routeDetail->delete();
        return redirect()->route('admin.route-details.index')->with('success', 'Route Detail deleted successfully.');
    }
}