<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\TransportAttendance;

class AttendanceMarkingController extends Controller
{
    public function index()
    {
        $attendanceMarked = TransportAttendance::where('student_id', Auth::id())
            ->where('date', today()->toDateString())
            ->exists();

        return view('student.attendance', compact('attendanceMarked'));
    }

    public function markAttendance()
    {
        TransportAttendance::updateOrCreate(
            [
                'student_id' => Auth::id(),
                'date' => today()->toDateString(),
            ],
            [
                'bus_id' => Auth::user()->bus_id,
                'status' => 'present',
                'time' => now()->format('H:i:s'),
                'finalized' => false,
            ]
        );

        return redirect()->route('student.attendance.index')
            ->with('message', 'Attendance marked successfully.');
    }
}
