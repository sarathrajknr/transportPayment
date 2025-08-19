<?php

namespace App\Http\Controllers;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $academicYears = AcademicYear::latest()->paginate(10);
        return view ('academic_years.index',compact("academicYears"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('academic_years.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|unique:academic_years,title',
            'status'=>'required|boolean',
        ]);
        AcademicYear::create($request->all());
        return redirect()->route('admin.academic-years.index')
                         ->with('success','Academic Year created successfully');
    }


    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AcademicYear $academicYear)
    {
        return view('academic_years.edit', compact('academicYear'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AcademicYear $academicYear)
    {
        $request->validate([
            'title' => 'required|unique:academic_years,title,' . $academicYear->id,
            'status' => 'required|boolean',
        ]);
        $academicYear->update($request->all());

        return redirect()->route('admin.academic-years.index')
                         ->with('success', 'Academic Year updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
   public function destroy(AcademicYear $academicYear)
    {
        $academicYear->delete();

        return redirect()->route('admin.academic-years.index')
                         ->with('success', 'Academic Year deleted successfully.');
    }
}
