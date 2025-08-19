<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentRequest;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\StudentApprovedMail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StudentRequestController extends Controller
{
    public function index()
    {
        $studentRequests = StudentRequest::all(); // or use where condition for pending only

        return view('admin.student_requests.index', compact('studentRequests'));
    }

    public function approve($id)
    {
       $studentRequest = \App\Models\StudentRequest::findOrFail($id);

    
        $existingUser = User::where('email', $studentRequest->email)->first();
        if ($existingUser) {
            return redirect()->back()->with('error', 'User with this email already exists.');
        }


        // Generate password
        $password = Str::random(8);

        // Create user
        $user = User::create([
            'name'         => $studentRequest->name,
            'email'        => $studentRequest->email,
            'phone'        => $studentRequest->phone,
            'admission_no' => $studentRequest->admission_no,
            'branch'       => $studentRequest->branch,
            'password'     => Hash::make($password),
            'role'         => $studentRequest->role,
        ]);

        // Send mail
        Mail::to($user->email)->send(new StudentApprovedMail($user, $password));

        // Delete the request
        $studentRequest->delete();

        return redirect()->back()->with('success', 'Student approved and credentials sent via email.');
    
    }
    public function submitForm(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'admission_no' => 'required|string|max:50',
            'email' => 'required|email',
            'phone' => 'required|string|max:15',
            'branch' => 'required|string|max:100',
        ]);

        \App\Models\StudentRequest::create($request->only([
            'name', 'admission_no', 'email', 'phone', 'branch'
        ]));

        return redirect()->back()->with('success', 'Registration submitted successfully! Please wait for admin approval.');
    }





    public function cancel($id)
    {
        $request = StudentRequest::findOrFail($id);
        $request->delete();

        return redirect()->back()->with('success', 'Request cancelled successfully.');
    }
}
