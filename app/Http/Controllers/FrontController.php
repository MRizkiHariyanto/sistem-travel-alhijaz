<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)->latest()->get();
        return view('welcome', compact('packages'));
    }

    public function show(Package $package)
    {
        $package->load(['schedules' => function($query) {
            $query->where('available_seats', '>', 0)->orderBy('departure_date', 'asc');
        }, 'schedules.pricings']);

        return view('front.paket-detail', compact('package'));
    }

    public function paket()
    {
        $paketUmroh = Package::where('type', 'umroh')->where('is_active', true)->latest()->take(10)->get();
        $paketHaji = Package::where('type', 'haji')->where('is_active', true)->latest()->take(10)->get();

        return view('paket', compact('paketUmroh', 'paketHaji'));
    }
}
