<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (Auth::check()) {
            $role = Auth::user()->role;

            switch ($role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'employee':
                    return redirect()->route('employee.dashboard');
                case 'bus_coordinator':
                    return redirect()->route('bus-coordinator.coordinator.dashboard');
                case 'student':
                    return redirect()->route('student.dashboard');
                case 'bussupervisor':
                    return redirect()->route('bussupervisor.dashboard');
                case 'busmanager':
                    return redirect()->route('busmanager.dashboard');
                case 'staff':
                    return redirect()->route('staff.dashboard');
                case 'passissuer':
                    return redirect()->route('passissuer.dashboard');
                default:
                    Auth::logout();
                    return redirect()->route('login')->with('error', 'Unauthorized user role.');
            }
        } else {
            return redirect()->route('login')->with('error', 'Please login first.');
        }
    }
}
