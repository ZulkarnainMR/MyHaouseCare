<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::withCount(['bookings', 'packages'])->latest()->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            // 'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', ← DELETE
            'status' => 'required|in:active,inactive',
        ]);

        try {
            // ❌ DELETE ALL IMAGE HANDLING CODE
            // $data = $request->all();
            // if ($request->hasFile('image')) { ... }
            
            // ✅ SIMPLE CREATE
            Service::create([
                'service_name' => $request->service_name,
                'description' => $request->description,
                'category' => $request->category,
                'status' => $request->status,
            ]);

            return redirect()->route('admin.services.index')
                ->with('success', 'Service berjaya ditambah!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambah service: ' . $e->getMessage());
        }
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:100',
            // 'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', ← DELETE
            'status' => 'required|in:active,inactive',
        ]);

        try {
            // ❌ DELETE ALL IMAGE HANDLING CODE
            
            // ✅ SIMPLE UPDATE
            $service->update([
                'service_name' => $request->service_name,
                'description' => $request->description,
                'category' => $request->category,
                'status' => $request->status,
            ]);

            return redirect()->route('admin.services.index')
                ->with('success', 'Service berjaya dikemaskini!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mengemaskini service: ' . $e->getMessage());
        }
    }

    public function destroy(Service $service)
    {
        try {
            $bookingsCount = $service->bookings()->count();
            if ($bookingsCount > 0) {
                return redirect()->route('admin.services.index')
                    ->with('error', 'Service tidak boleh dipadam kerana ada ' . $bookingsCount . ' booking!');
            }
            
            $packagesCount = $service->packages()->count();
            if ($packagesCount > 0) {
                return redirect()->route('admin.services.index')
                    ->with('error', 'Service tidak boleh dipadam kerana ada ' . $packagesCount . ' package!');
            }
            
            // ❌ DELETE IMAGE DELETION CODE
            // if ($service->image && File::exists(...)) { ... }
            
            $service->delete();
            
            return redirect()->route('admin.services.index')
                ->with('success', 'Service berjaya dipadam!');
                
        } catch (\Exception $e) {
            return redirect()->route('admin.services.index')
                ->with('error', 'Gagal memadam service: ' . $e->getMessage());
        }
    }

    public function toggleStatus(Service $service)
    {
        try {
            $service->status = ($service->status === 'active') ? 'inactive' : 'active';
            $service->save();
            
            $statusText = ($service->status === 'active') ? 'diaktifkan' : 'dinyahaktifkan';
            
            return redirect()->route('admin.services.index')
                ->with('success', "Service berjaya {$statusText}!");
                
        } catch (\Exception $e) {
            return redirect()->route('admin.services.index')
                ->with('error', 'Gagal mengubah status: ' . $e->getMessage());
        }
    }
}