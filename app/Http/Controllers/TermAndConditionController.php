<?php

namespace App\Http\Controllers;

use App\Models\TermAndCondition;
use Illuminate\Http\Request;

class TermAndConditionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $terms = TermAndCondition::all();
        return view('admin.termsandcondition.index', compact('terms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.termsandcondition.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'title' => 'required|string|max:255',
            'description' =>'required|string',
            'status' => 'required|boolean',
            'course' => 'required|string',
            'date' =>'required|date'
        ]);

        TermAndCondition::create([
            'title' => $request->title,
            'description' => $request->description,
            'course' => $request->course,
            'status' => $request->status,
            'date' => $request->date,
            
        ]);

        return redirect()->route('admin.termsandcondition.index')->with('success', 'Terms and Condition added successfully!');
    }

   
   
    public function edit($id)
    {
        $route = TermAndCondition::findOrFail($id);
        $term = TermAndCondition::findOrFail($id);
        return view('admin.termsandcondition.edit', compact('route', 'term'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' =>'required|string',
            'status' => 'required|boolean',
            'date' =>'required|date',
            'course' => 'required|string',
        ]);

        $route = TermAndCondition::findOrFail($id);
        $route->update([
            'title' => $request->title,
            'description' => $request->description,
            'course' => $request->course,
            'status' => $request->status,
            'date' => $request->date,
        ]);
         return redirect()->route('admin.termsandcondition.index')->with('success', 'Terms and Condition updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        TermAndCondition::findOrFail($id)->delete();
        return redirect()->route('admin.termsandcondition.index')->with('success', 'Terms and Condition deleted successfully!');
    }
}
