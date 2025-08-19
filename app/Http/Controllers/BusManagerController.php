<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BusManagerController extends Controller
{
    public function index()
    {
        return view('busmanager.dashboard');
    }
}
