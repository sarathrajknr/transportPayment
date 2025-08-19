<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Get unread notifications for the authenticated admin
        $notifications = auth()->user()->unreadNotifications;

        return view('admin.dashboard', compact('notifications'));
    }
}
