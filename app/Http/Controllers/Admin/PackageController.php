<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::latest()->get();
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:umroh,haji',
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            
            // New detailed fields
            'airline' => 'nullable|string|max:255',
            'total_seat' => 'nullable|integer',
            'available_seat' => 'nullable|integer',
            'manasik_schedule' => 'nullable|date',
            
            'departure_date' => 'nullable|date',
            'departure_route' => 'nullable|string|max:255',
            'departure_flight_code' => 'nullable|string|max:255',
            
            'return_date' => 'nullable|date',
            'return_route' => 'nullable|string|max:255',
            'return_flight_code' => 'nullable|string|max:255',
            
            'price_quad' => 'nullable|numeric|min:0',
            'price_triple' => 'nullable|numeric|min:0',
            'price_double' => 'nullable|numeric|min:0',
            'price_single' => 'nullable|numeric|min:0',
            'price_infant' => 'nullable|numeric|min:0',
            
            'hotel_madinah' => 'nullable|string|max:255',
            'hotel_makkah' => 'nullable|string|max:255',
            'hotel_transit' => 'nullable|string|max:255',
            'package_category' => 'nullable|string|max:255',
        ]);

        $validated['is_active'] = true;
        // Use price_quad or 0 as default base_price since UI might not send base_price
        $validated['base_price'] = $validated['price_quad'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('packages', 'public');
        }

        Package::create($validated);

        return redirect()->route('admin.packages.index')->with('success', 'Paket berhasil ditambahkan!');
    }
    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'type' => 'required|in:umroh,haji',
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            
            'airline' => 'nullable|string|max:255',
            'total_seat' => 'nullable|integer',
            'available_seat' => 'nullable|integer',
            'manasik_schedule' => 'nullable|date',
            
            'departure_date' => 'nullable|date',
            'departure_route' => 'nullable|string|max:255',
            'departure_flight_code' => 'nullable|string|max:255',
            
            'return_date' => 'nullable|date',
            'return_route' => 'nullable|string|max:255',
            'return_flight_code' => 'nullable|string|max:255',
            
            'price_quad' => 'nullable|numeric|min:0',
            'price_triple' => 'nullable|numeric|min:0',
            'price_double' => 'nullable|numeric|min:0',
            'price_single' => 'nullable|numeric|min:0',
            'price_infant' => 'nullable|numeric|min:0',
            
            'hotel_madinah' => 'nullable|string|max:255',
            'hotel_makkah' => 'nullable|string|max:255',
            'hotel_transit' => 'nullable|string|max:255',
            'package_category' => 'nullable|string|max:255',
        ]);

        $validated['is_active'] = true;
        $validated['base_price'] = $validated['price_quad'] ?? $package->base_price ?? 0;

        if ($request->hasFile('image')) {
            if ($package->image) {
                Storage::disk('public')->delete($package->image);
            }
            $validated['image'] = $request->file('image')->store('packages', 'public');
        }

        $package->update($validated);

        return redirect()->route('admin.packages.index')->with('success', 'Paket berhasil diperbarui!');
    }

    public function destroy(Package $package)
    {
        try {
            $package->delete();
            return redirect()->route('admin.packages.index')->with('success', 'Paket berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.packages.index')->with('error', 'Paket tidak dapat dihapus karena masih memiliki jadwal terkait.');
        }
    }
}
