<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TravelPackage;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TravelPackageController extends Controller
{
    // Show All Travel Packages
    public function index()
    {
        $packages = TravelPackage::latest()->paginate(10);

        return view('admin.packages.index', compact('packages'));
    }

    // Show Create Package Form
    public function create()
    {
        return view('admin.packages.create');
    }

    // Store New Package
    public function store(Request $request)
    {
        $data = $request->validate([
            'destination' => 'required|string|max:255',
            'duration_days' => 'required|integer|min:1',
            'travel_start_date' => 'required|date',
            'travel_end_date' => 'required|date|after_or_equal:travel_start_date',
            'season' => 'nullable|string|max:100',
            'price_per_person' => 'required|numeric|min:0',
            'available_seats' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'inclusions' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        // Upload Destination Image
        $imagePath = $request->file('image')->store('packages', 'public');

        // Create New Package
        $package = new TravelPackage();

        $package->destination = $data['destination'];
        $package->duration_days = $data['duration_days'];
        $package->travel_start_date = $data['travel_start_date'];
        $package->travel_end_date = $data['travel_end_date'];
        $package->season = $data['season'] ?? null;
        $package->price_per_person = $data['price_per_person'];
        $package->available_seats = $data['available_seats'];
        $package->status = $data['status'];
        $package->inclusions = $data['inclusions'] ?? null;
        $package->image = $imagePath;

        $package->save();

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package successfully added.');
    }

    // Show Edit Package Form
    public function edit(TravelPackage $travelPackage)
    {
        return view('admin.packages.edit', compact('travelPackage'));
    }

    // Update Package
    public function update(Request $request, TravelPackage $travelPackage)
    {
        $data = $request->validate([
            'destination' => 'required|string|max:255',
            'duration_days' => 'required|integer|min:1',
            'travel_start_date' => 'required|date',
            'travel_end_date' => 'required|date|after_or_equal:travel_start_date',
            'season' => 'nullable|string|max:100',
            'price_per_person' => 'required|numeric|min:0',
            'available_seats' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'inclusions' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        // Update Package Details
        $travelPackage->destination = $data['destination'];
        $travelPackage->duration_days = $data['duration_days'];
        $travelPackage->travel_start_date = $data['travel_start_date'];
        $travelPackage->travel_end_date = $data['travel_end_date'];
        $travelPackage->season = $data['season'] ?? null;
        $travelPackage->price_per_person = $data['price_per_person'];
        $travelPackage->available_seats = $data['available_seats'];
        $travelPackage->status = $data['status'];
        $travelPackage->inclusions = $data['inclusions'] ?? null;

        // Upload New Image If Selected
        if ($request->hasFile('image')) {

            $oldImage = $travelPackage->image;

            $newImagePath = $request->file('image')
                ->store('packages', 'public');

            $travelPackage->image = $newImagePath;

            $travelPackage->save();

            // Delete Old Image After Successful Update
            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }

        } else {

            // Keep Existing Image
            $travelPackage->save();

        }

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package successfully updated.');
    }

    // Delete Package
    public function destroy(TravelPackage $travelPackage)
    {
        // Check Whether Package Has Bookings
        $hasBookings = Booking::where(
            'travel_package_id',
            $travelPackage->id
        )->exists();

        // Do Not Delete Package If Bookings Exist
        if ($hasBookings) {

            return redirect()
                ->route('admin.packages.index')
                ->with(
                    'error',
                    'This package cannot be deleted because bookings exist. You can edit or deactivate it.'
                );
        }

        // Delete Package Image
        if ($travelPackage->image) {

            Storage::disk('public')->delete(
                $travelPackage->image
            );

        }

        // Delete Package
        $travelPackage->delete();

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package successfully deleted.');
    }
}
