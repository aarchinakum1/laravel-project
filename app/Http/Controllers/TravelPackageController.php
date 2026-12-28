<?php

namespace App\Http\Controllers;

use App\Models\TravelPackage;
use Illuminate\Http\Request;

class TravelPackageController extends Controller
{
    public function index(Request $request)
    {
        $query = TravelPackage::where('status', 'active');

        if ($request->filled('destination')) {
            $query->where(
                'destination',
                'like',
                '%' . $request->destination . '%'
            );
        }

        $packages = $query->latest()->paginate(9);

        return view('packages.index', compact('packages'));
    }

    public function show(TravelPackage $travelPackage)
    {
        if ($travelPackage->status !== 'active') {
            abort(404);
        }

        return view('packages.show', compact('travelPackage'));
    }
}
