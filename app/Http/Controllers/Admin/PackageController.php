<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Service;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Display a listing of packages.
     */
    public function index()
    {
        $packages = Package::with('service')
                          ->orderBy('service_id')
                          ->orderByRaw("FIELD(package_name, 'A', 'B', 'C', 'D')")
                          ->get();
        
        return view('admin.packages.index', compact('packages'));
    }

    /**
     * Show the form for creating a new package.
     */
    public function create()
    {
       $services = Service::all();
        return view('admin.packages.create', compact('services'));
    }

    /**
     * Store a newly created package in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'package_name' => 'required|in:A,B,C,D',
            'package_title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration' => 'nullable|string|max:100',
            'description' => 'required|string',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'status' => 'nullable',
        ], [
            'service_id.required' => 'Service wajib dipilih',
            'package_name.required' => 'Package name wajib dipilih',
            'package_title.required' => 'Package title wajib diisi',
            'price.required' => 'Harga wajib diisi',
            'price.numeric' => 'Harga mesti dalam format nombor',
            'description.required' => 'Deskripsi wajib diisi',
        ]);

        // Check if package already exists for this service
        $exists = Package::where('service_id', $validated['service_id'])
                    ->where('package_name', $validated['package_name'])
                    ->exists();

        if ($exists) {
            return back()->withInput()->with('error', "Package {$validated['package_name']} sudah wujud!");
        }
        
        // Process features array
        if (isset($validated['features'])) {
            $validated['features'] = array_filter($validated['features']); // Remove empty
        } else {
            $validated['features'] = [];
        }

        // ✅ BETUL: Set status as 0 or 1 (integer)
        $validated['status'] = $request->has('status') ? 1 : 0;

        // Create package
        Package::create($validated);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package berjaya ditambah!');
    }

    /**
     * Display the specified package.
     */
    public function show(Package $package)
    {
        $package->load('service');
        return view('admin.packages.show', compact('package'));
    }

    /**
     * Show the form for editing the specified package.
     */
    public function edit(Package $package)
    {
        // ANDA MESTI ADA BARIS INI:
        $services = \App\Models\Service::all(); 
        
        return view('admin.packages.edit', compact('package', 'services'));
    }

    /**
     * Update the specified package in storage.
     */
    public function update(Request $request, Package $package)
    {
        // Validation
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'package_name' => 'required|in:A,B,C,D',
            'package_title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration' => 'nullable|string|max:100',
            'description' => 'required|string',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'status' => 'nullable',
        ]);

        // Check if package already exists for this service (except current package)
        $exists = Package::where('service_id', $validated['service_id'])
                        ->where('package_name', $validated['package_name'])
                        ->where('id', '!=', $package->id)
                        ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->with('error', "Package {$validated['package_name']} untuk service ini sudah wujud!");
        }

        // Process features array
        if (isset($validated['features'])) {
            $validated['features'] = array_filter($validated['features']);
        } else {
            $validated['features'] = [];
        }

        // ✅ BETUL: Set status as 0 or 1 (integer)
        $validated['status'] = $request->has('status') ? 1 : 0;

        // Update package
        $package->update($validated);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package berjaya dikemaskini!');
    }

    /**
     * Remove the specified package from storage.
     */
    public function destroy(Package $package)
    {
        try {
            $package->delete();

            return redirect()
                ->route('admin.packages.index')
                ->with('success', 'Package berjaya dipadam!');
                
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.packages.index')
                ->with('error', 'Package tidak dapat dipadam kerana ada bookings yang berkaitan.');
        }
    }

    /**
     * Toggle package active status
     */
    public function toggleStatus(Package $package)
    {
        // ✅ BETUL: Toggle between 0 and 1
        $package->update([
            'status' => $package->status == 1 ? 0 : 1
        ]);

        $status = $package->status == 1 ? 'aktif' : 'tidak aktif';
        
        return redirect()
            ->route('admin.packages.index')
            ->with('success', "Package berjaya ditukar kepada {$status}!");
    }

    /**
     * Get packages by service (AJAX)
     */
    public function getByService($serviceId)
    {
        $packages = Package::where('service_id', $serviceId)
                          ->where('status', 1)  // ✅ BETUL: Check for 1 instead of 'active'
                          ->orderByRaw("FIELD(package_name, 'A', 'B', 'C', 'D')")
                          ->get();
        
        return response()->json($packages);
    }
}