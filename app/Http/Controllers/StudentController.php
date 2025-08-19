<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransportAttendance;
use App\Models\User; 
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function showDashboard()
    {
        $user = Auth::user();
       $attendanceMarked = TransportAttendance::where('student_id', $user->id)
            ->whereDate('created_at', now()->toDateString())
            ->exists();

        return view('student.dashboard', compact('attendanceMarked'));
    }
    public function markAttendance(Request $request)
    {
        $user = Auth::user();

        
        $alreadyMarked = \App\Models\TransportAttendance::where('student_id', $user->id)
            ->whereDate('created_at', now()->toDateString())
            ->exists();

        if ($alreadyMarked) {
            return redirect()->route('student.dashboard')->with('message', 'You have already marked attendance for today.');
        }

        
        \App\Models\TransportAttendance::create([
            'student_id' => $user->id,
            'status' => 'present', 
            'date' => now()->toDateString(),
            'created_at' => now()
        ]);

        return redirect()->route('student.dashboard')->with('message', 'Attendance marked successfully!');
    }

    public function busBooking()
    {
        return view('student.bus-booking');
    }



}
        

