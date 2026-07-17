<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Package;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display list of active services
     */
    public function index()
    {
        // Menggunakan status 1 (aktif) supaya senarai servis muncul di halaman user
        $services = Service::where('status', 1) 
                           ->withCount('packages')
                           ->latest()
                           ->get();
    
        return view('user.services.index', compact('services'));
    }

    /**
     * Show service details with packages
     */
    public function show(Service $service)
    {
        // Semak jika service aktif (Guna 1, bukan 'active')
        if ($service->status != 1) {
            return redirect()->route('user.services.index')
                ->with('error', 'Service tidak tersedia');
        }

        // Ambil pakej yang aktif (Guna 1, bukan 'active')
        $packages = $service->packages()
                            ->where('status', 1)
                            ->get();

        return view('user.services.show', compact('service', 'packages'));
    }

    /**
     * Get packages for a specific service (AJAX)
     */
    public function getPackages(Service $service)
    {
        $packages = $service->packages()
                            ->where('status', 1)
                            ->get();

        return response()->json([
            'success' => true,
            'packages' => $packages
        ]);
    }

    /**
     * Show booking form for selected service & package
     */
    public function book(Service $service, Package $package)
    {
        // Verify package belongs to service
        if ($package->service_id != $service->id) {
            return redirect()->route('user.services.index')
                ->with('error', 'Invalid package for this service');
        }

        // Semak jika kedua-duanya aktif (Guna 1, bukan 'active')
        if ($service->status != 1 || $package->status != 1) {
            return redirect()->route('user.services.show', $service)
                ->with('error', 'Service atau package tidak tersedia');
        }

        return view('user.booking.create', compact('service', 'package'));
    }
}