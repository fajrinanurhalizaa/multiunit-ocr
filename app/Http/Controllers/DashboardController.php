<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.Dashboard');
    }
    public function datatable()
    {
        return view('dashboard.Datatable');
    }

    public function profile()
    {
        return view('dashboard.Profile');
    }
}
