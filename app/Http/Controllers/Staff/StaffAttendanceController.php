<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StaffAttendance;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StaffAttendanceController extends Controller
{
    public function index()
    {
        $staffId = Auth::id();
        $attendances = StaffAttendance::where('staff_id', $staffId)->orderBy('date', 'desc')->get();

        return view('staff.attendance', compact('attendances'));
    }

    public function mark(Request $request)
    {
        $staffId = Auth::id();
        $today = Carbon::today()->toDateString();

        $alreadyMarked = StaffAttendance::where('staff_id', $staffId)
            ->where('date', $today)
            ->first();

        if ($alreadyMarked) {
            return redirect()->back()->with('warning', 'You have already marked attendance today.');
        }

        StaffAttendance::create([
            'staff_id' => $staffId,
            'date' => $today,
            'status' => 'Present',
        ]);

        return redirect()->back()->with('success', 'Attendance marked successfully!');
    }
}
