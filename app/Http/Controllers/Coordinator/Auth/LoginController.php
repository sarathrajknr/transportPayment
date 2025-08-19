<?php

namespace App\Http\Controllers\Coordinator\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('coordinator.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Check if user_type is 'bus_coordinator'
            if ($user->role == 'bus_coordinator') {
                return redirect()->route('coordinator.dashboard');
            } else {
                Auth::logout();
                return back()->withErrors(['email' => 'You are not authorized as a Bus Coordinator.']);
            }
        }

        return back()->withErrors(['email' => 'Invalid login credentials.']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('coordinator.login');
    }
}
