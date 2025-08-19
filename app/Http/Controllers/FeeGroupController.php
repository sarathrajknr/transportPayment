<?php

namespace App\Http\Controllers;
use App\Models\FeeGroup;
use Illuminate\Http\Request;

class FeeGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $feeGroups = FeeGroup::latest()->paginate(10);
        return view('fee_groups.index', compact('feeGroups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('fee_groups.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'amount_per_day' => 'required|numeric',
            'total_amount' => 'required|numeric',
        ]);

        FeeGroup::create($request->all());

        return redirect()->route('admin.fee-groups.index')->with('success', 'Fee Group created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $feeGroup = FeeGroup::findOrFail($id);
        return view('fee_groups.edit', compact('feeGroup'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'amount_per_day' => 'required|numeric',
            'total_amount' => 'required|numeric',
        ]);

         $feeGroup = FeeGroup::findOrFail($id);
        $feeGroup->update($request->all());

        return redirect()->route('admin.fee-groups.index')->with('success', 'Fee Group updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $feeGroup = FeeGroup::findOrFail($id);
    $feeGroup->delete();

    return redirect()->route('admin.fee-groups.index')->with('success', 'Fee Group deleted successfully.');
    }
}
