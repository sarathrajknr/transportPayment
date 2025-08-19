<?php

namespace App\Http\Controllers\Busmanager;

use App\Http\Controllers\Controller;
use App\Models\ServiceLog;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceLogController extends Controller
{
    /**
     * Display a listing of the service logs.
     */
    public function index(Request $request)
    {
        $query = ServiceLog::with('vehicle')->latest();

        if ($request->has('type') && in_array($request->type, ['Maintenance', 'Fuel'])) {
            $query->where('type', $request->type);
        }

        $serviceLogs = $query->get();
        return view('busmanager.servicelog.index', compact('serviceLogs'));
    }

    /**
     * Show the form for creating a new service log.
     */
//     public function create()
//     {
//         $vehicles = Vehicle::all();
//         $types = ['Fuel', 'Maintenance'];
//         $fueltypes = ['Diesel', 'Petrol'];

//         return view('busmanager.servicelog.create', compact('types', 'fueltypes','vehicles'));
//     }

//     /**
//      * Store a newly created service log in storage.
//      */
//     public function store(Request $request)
//     {
//         $validated = $request->validate([
//             'type' => 'required|in:Fuel,Maintenance',
//             'date' => 'required|date',
//             'vehicle_id' => 'required|exists:vehicles,id',
//             'issues' => 'nullable|string',
//             'fuelType' => 'nullable|in:Diesel,Petrol',
//             'quantity' => 'nullable|numeric',
//             'amount' => 'required|numeric',
//             'place' => 'required|string',
//             'doneBy' => 'required|string',
//             'opinion' => 'nullable|string',
//             'supervisorcomments' => 'nullable|string',
//             'admincomments' => 'nullable|string',
//             'busmanagercomments' => 'nullable|string',
//             'invoice' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
//         ]);

//         if ($request->hasFile('invoice')) {
//             $validated['invoice'] = $request->file('invoice')->store('invoices', 'public');
//         }

//         ServiceLog::create($validated);
//         return redirect()->route('busmanager.servicelog.index')->with('success', 'Service log created successfully.');
//     }

//     /**
//      * Show the form for editing the specified service log.
//      */
//     public function edit(ServiceLog $serviceLog)
//     {
//         $vehicles = Vehicle::all();
//         $types = ['Fuel', 'Maintenance'];
//         $fueltypes = ['Diesel', 'Petrol'];

//         return view('busmanager.servicelog.edit', compact('serviceLog', 'vehicles', 'types', 'fueltypes'));
//     }

//     /**
//      * Update the specified service log in storage.
//      */
//     public function update(Request $request, $id)
//     {
//         $serviceLog = ServiceLog::findOrFail($id);

//         $validated = $request->validate([
//             'type' => 'required|in:Fuel,Maintenance',
//             'date' => 'required|date',
//             'vehicle_id' => 'required|exists:vehicles,id',
//             'issues' => 'nullable|string',
//             'fuelType' => 'nullable|in:Diesel,Petrol',
//             'quantity' => 'nullable|numeric',
//             'amount' => 'required|numeric',
//             'place' => 'required|string',
//             'doneBy' => 'required|string',
//             'opinion' => 'nullable|string',
//             'supervisorcomments' => 'nullable|string',
//             'admincomments' => 'nullable|string',
//             'busmanagercomments' => 'nullable|string',
//             'invoice' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
//         ]);

//         if ($request->hasFile('invoice')) {
//             if ($serviceLog->invoice) {
//                 Storage::disk('public')->delete($serviceLog->invoice);
//             }
//             $validated['invoice'] = $request->file('invoice')->store('invoices', 'public');
//         }

//         $serviceLog->update($validated);

//         return redirect()->route('busmanager.servicelog.index')->with('success', 'Service log updated successfully.');
//     }

//     /**
//      * Remove the specified service log from storage.
//      */
//     public function destroy($id)
//     {
//         // 
//         $serviceLog = ServiceLog::findorfail($id);
//         if ($serviceLog->invoice) {
   
//         if ($serviceLog->invoice) {
//             Storage::disk('public')->delete($serviceLog->invoice);
//         }

//         //dd($serviceLog);
//         $serviceLog->delete();

//         return redirect()->route('busmanager.servicelog.index')->with('success', 'Service log deleted successfully.');
//     }
// }

//     /**
//      * Download invoice file.
//      */
//     public function downloadInvoice($id)
//     {
//         $log = ServiceLog::findOrFail($id);

//         if (!$log->invoice || !Storage::disk('public')->exists($log->invoice)) {
//             return back()->with('error', 'Invoice file not found.');
//         }

//         return Storage::disk('public')->download($log->invoice);
//     }

    public function updateBusManagerComment(Request $request, $id)
{
    $request->validate([
        'busmanagercomments' => 'nullable|string|',
    ]);

    $log = \App\Models\ServiceLog::findOrFail($id);
    $log->busmangercomments = $request->busmanagercomments;
    $log->save();

    return redirect()->route('busmanager.servicelog.index')->with('success', 'Bus Manager comment updated successfully.');
}

}
