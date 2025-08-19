<?php

namespace App\Http\Controllers\Busmanager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('busmanager.dashboard');// ✅ Make sure this view exists
    }
}
