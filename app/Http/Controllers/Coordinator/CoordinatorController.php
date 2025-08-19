<?php

namespace App\Http\Controllers\Coordinator;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class CoordinatorController extends Controller
{
    public function viewAllStudents()
    {
       
        $busId = Auth::user()->bus_id;

        
        $students = User::where('role', 'student')
            ->where('bus_id', $busId)
            ->with(['studentInfo.boardingPoint'])
            ->get();

        return view('coordinator.students.index', compact('students'));
    }
}
