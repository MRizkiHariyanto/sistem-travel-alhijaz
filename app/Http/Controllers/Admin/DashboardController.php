<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPaket = Package::count();

        return view('admin.dashboard', compact('totalPaket'));
    }
}
