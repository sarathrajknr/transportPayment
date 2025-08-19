<?php

namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\TransportAttendance;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $busId = Auth::user()->bus_id;

        $attendanceSubmitted = TransportAttendance::where('bus_id', $busId)
            ->where('date', today()->toDateString())
            ->where('finalized', true)
            ->exists();

       $students = User::where('role', 'student')
            ->where('bus_id', $busId)
            ->with(['attendanceForToday' => function ($q) {
                $q->where('date', today()->toDateString());
            }])
            ->get();


        return view('coordinator.attendance', compact('students', 'attendanceSubmitted'));
    }

    public function submit(Request $request)
    {
        $busId = Auth::user()->bus_id;
        $date = today()->toDateString();

        foreach ($request->attendance as $student_id => $status) {
            TransportAttendance::updateOrCreate(
                ['student_id' => $student_id, 'date' => $date],
                ['bus_id' => $busId, 'status' => $status, 'time' => now()->format('H:i:s'), 'finalized' => true,]
            );
        }

        return redirect()->route('bus-coordinator.coordinator.attendance')->with('success', 'Attendance submitted successfully.');
    }
}
