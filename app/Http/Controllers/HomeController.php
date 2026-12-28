<?php

namespace App\Http\Controllers;

use App\Models\TravelPackage;

class HomeController extends Controller
{
    public function index()
    {
        $packages = TravelPackage::where('status', 'active')
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('packages'));
    }
}
