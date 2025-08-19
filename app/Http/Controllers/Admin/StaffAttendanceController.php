<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaffAttendance;
use App\Models\User;
use Illuminate\Http\Request;

class StaffAttendanceController extends Controller
{
    public function index()
    {

        $attendances = StaffAttendance::with('staff')->latest()->get();
        return view('admin.staff_attendance.index', compact('attendances'));
    }

    public function mark(Request $request)
    {
        $staffId = auth()->user()->id;

        $alreadyMarked = StaffAttendance::where('staff_id', $staffId)
            ->whereDate('date', today())
            ->exists();

        if (!$alreadyMarked) {
            StaffAttendance::create([
                'staff_id' => $staffId,
                'date' => today(),
                'status' => 'present',
            ]);
        }

        return redirect()->back()->with('success', 'Attendance marked successfully.');
    }

}
