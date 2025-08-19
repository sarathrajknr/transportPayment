<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ChangePasswordController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'min:6', 'confirmed'],
        ]);

        $student = Auth::user();

        if (!Hash::check($request->current_password, $student->password)) {
            return back()->with('error', 'Current password is incorrect');
        }

        $student->password = Hash::make($request->new_password);
        $student->save();

        return back()->with('success', 'Password updated successfully');
    }

}
