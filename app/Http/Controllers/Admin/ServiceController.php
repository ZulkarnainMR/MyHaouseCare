<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    /**
     * Display a listing of the services.
     */
    public function index()
    {
        $services = Service::withCount('packages')
                          ->latest()
                          ->get();
        
        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        return view('admin.services.create');
    }

    /**
     * Store a newly created service in storage.
     */
 public function store(Request $request)
{
    $validated = $request->validate([
        'service_name' => 'required|string|max:255',
        'category'     => 'required',
        'description'  => 'required',
    ]);

    // Kita terus simpan tanpa status
    Service::create($validated);

    return redirect()->route('admin.services.index')->with('success', 'Service berjaya ditambah!');
}

    /**
     * Display the specified service.
     */
    public function show(Service $service)
    {
        $service->load('packages');
        return view('admin.services.show', compact('service'));
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service)
    {
       return view('admin.services.edit', compact('service'));
    }

    /**
     * Update the specified service in storage.
     */
 public function update(Request $request, Service $service)
{
    $validated = $request->validate([
        'service_name' => 'required|string|max:255',
        'category'     => 'required',
        'description'  => 'required',
    ]);

    $service->update($validated);

    return redirect()->route('admin.services.index');
    }

    /**
     * Remove the specified service from storage.
     */
   public function destroy(Service $service)
{
    try {
        // Terus padam rekod service
        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service berjaya dipadam!');
            
    } catch (\Exception $e) {
        return redirect()
            ->route('admin.services.index')
            ->with('error', 'Service tidak dapat dipadam kerana ada packages atau bookings yang berkaitan.');
    }
}

    /**
     * Toggle service active status
     */
   public function toggleStatus(Service $service)
{
    // Tukar 1 jadi 0, atau 0 jadi 1
    $newStatus = $service->status == 1 ? 0 : 1;
    
    $service->update([
        'status' => $newStatus
    ]);

    $text = $newStatus == 1 ? 'aktif' : 'tidak aktif';
    
    return redirect()
        ->route('admin.services.index')
        ->with('success', "Service berjaya ditukar kepada {$text}!");
}
}