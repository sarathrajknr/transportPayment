<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\StudentRequest;

class StudentRegisterController extends Controller
{
    /**
     * Show the student/staff registration form.
     */
    public function showForm()
    {
        return view('student.register');
    }

    /**
     * Fetch student details from vjecerp database using admissionNo.
     * Only fetch if role is student.
     */
    public function fetch(Request $request, $admissionNo)
    {
        // Ensure the role is student before fetching
        if ($request->input('role') !== 'student') {
           $staff = DB::connection('vjecerp')
            ->table('employees')
            ->where('staffId', $admissionNo)
            ->first();
            return response()->json([
            'name'  => trim(($staff->firstName ?? '') . ' ' . ($staff->lastName ?? '')),
            'email'  => $staff->email ?? '',
            'phone'  => $staff->phone ?? '',
            
        ]);
        }

        $student = DB::connection('vjecerp')
            ->table('students')
            ->where('admissionNo', $admissionNo)
            ->first();

        if (!$student) {
            return response()->json(['error' => 'Student not found'], 404);
        }

        // Fetch branch name using branch_id
        $branch = DB::connection('vjecerp')
            ->table('branches')
            ->where('id', $student->branch_id)
            ->value('title');

        return response()->json([
            'name'   => $student->name ?? '',
            'email'  => $student->email ?? '',
            'phone'  => $student->phone ?? '',
            'branch' => $branch ?? '',
            'course' => $student->courseId ?? '',
        ]);
    }

    /**
     * Store the registration form (both student and staff).
     */
    public function store(Request $request)
    {
        // Basic validation rules
        $rules = [
            'role'  => 'required|in:student,staff',
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'admission_no'=>'required|string',
        ];

        // Additional rules for student role
        if ($request->role === 'student') {
            
            $rules['branch']       = 'required|string';
            $rules['course']       = 'required|string';
        }

        $validated = $request->validate($rules);

        // Build data array conditionally
        $data = [
            
            'role'  => $validated['role'],
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'admission_no'=>$validated['admission_no'],
        ];

        if ($validated['role'] === 'student') {
           
            $data['branch']       = $validated['branch'];
            $data['course']       = $validated['course'];
        }

        StudentRequest::create($data);

        return redirect()->back()->with('success', 'Registration submitted successfully!');
    }
}