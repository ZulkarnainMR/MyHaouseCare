<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Package;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class BookingController extends Controller
{
    /**
     * Store a newly created booking
     */
    public function store(Request $request)
    {
        // 1. Validation
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'package_id' => 'required|exists:packages,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required',
            'address' => 'required|string|max:500',
            'contact_number' => 'required|string|max:20',
            'special_request' => 'nullable|string|max:1000',
        ], [
            'service_id.required' => 'Service wajib dipilih',
            'package_id.required' => 'Package wajib dipilih',
            'booking_date.required' => 'Tarikh booking wajib dipilih',
            'booking_date.after_or_equal' => 'Tarikh booking mesti hari ini atau akan datang',
            'booking_time.required' => 'Masa booking wajib dipilih',
            'address.required' => 'Alamat wajib diisi',
            'contact_number.required' => 'Nombor telefon wajib diisi',
        ]);

        // 2. Ambil data package untuk dapatkan harga (Sangat Penting!)
        $package = Package::findOrFail($validated['package_id']);

        // 3. Dapatkan User ID dari session
        $userId = Session::get('user_id'); 
        if (!$userId) {
            $email = Session::get('username');
            $user = Pengguna::where('email', $email)->first();
            
            if (!$user) {
                return redirect()->back()->with('error', 'Sesi anda tamat. Sila login semula.');
            }
            $userId = $user->id;
        }

        // 4. Create booking
        $booking = Booking::create([
            'user_id' => $userId,
            'service_id' => $validated['service_id'],
            'package_id' => $validated['package_id'],
            'booking_date' => $validated['booking_date'],
            'booking_time' => $validated['booking_time'],
            'address' => $validated['address'],
            'contact_number' => $validated['contact_number'],
            'special_request' => $validated['special_request'],
            'total_price' => $package->price, // Sekarang $package sudah ada nilai
            'status' => 'pending',
        ]);

        return redirect()
            ->route('user.bookings.index')
            ->with('success', 'Booking berjaya dibuat! Sila tunggu admin approve.');
    }

    /**
     * Display a listing of user's bookings
     */
    public function index(Request $request)
    {
        $email = Session::get('username');
        $user = Pengguna::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Sila login terlebih dahulu.');
        }

        $query = Booking::with(['service', 'package'])
                        ->where('user_id', $user->id)
                        ->latest();

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(10);

        // Pastikan model Booking mempunyai scope/method ini, jika tidak guna count biasa
        $stats = [
            'total' => Booking::where('user_id', $user->id)->count(),
            'pending' => Booking::where('user_id', $user->id)->where('status', 'pending')->count(),
            'approved' => Booking::where('user_id', $user->id)->where('status', 'approved')->count(),
            'completed' => Booking::where('user_id', $user->id)->where('status', 'completed')->count(),
        ];

        return view('user.booking.index', compact('bookings', 'stats'));
    }

    /**
     * Display the specified booking
     */
    public function show(Booking $booking)
    {
        $email = Session::get('username');
        $user = Pengguna::where('email', $email)->first();

        if ($booking->user_id != $user->id) {
            return redirect()
                ->route('user.bookings.index')
                ->with('error', 'Anda tidak dibenarkan mengakses booking ini!');
        }

        $booking->load(['service', 'package']);
        return view('user.booking.show', compact('booking'));
    }

    /**
     * Show the form for editing the booking
     */
    public function edit(Booking $booking)
    {
        $email = Session::get('username');
        $user = Pengguna::where('email', $email)->first();

        if ($booking->user_id != $user->id) {
            return redirect()
                ->route('user.bookings.index')
                ->with('error', 'Anda tidak dibenarkan mengedit booking ini!');
        }

        // Pastikan status masih pending untuk diedit
        if ($booking->status != 'pending') {
            return redirect()
                ->route('user.bookings.show', $booking)
                ->with('error', 'Booking ini tidak boleh diedit!');
        }

        $services = Service::where('status', 1)->get();
        $packages = Package::where('service_id', $booking->service_id)
                          ->where('status', 1)
                          ->get();

        return view('user.booking.edit', compact('booking', 'services', 'packages'));
    }

    /**
     * Update the specified booking
     */
    public function update(Request $request, Booking $booking)
    {
        $email = Session::get('username');
        $user = Pengguna::where('email', $email)->first();

        if ($booking->user_id != $user->id || $booking->status != 'pending') {
            return redirect()->route('user.bookings.index')->with('error', 'Akses dinafikan.');
        }

        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'package_id' => 'required|exists:packages,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required',
            'address' => 'required|string|max:500',
            'contact_number' => 'required|string|max:20',
            'special_request' => 'nullable|string|max:1000',
        ]);

        $package = Package::findOrFail($validated['package_id']);
        $validated['total_price'] = $package->price;

        $booking->update($validated);

        return redirect()
            ->route('user.bookings.show', $booking)
            ->with('success', 'Booking berjaya dikemaskini!');
    }

    /**
     * Cancel the booking
     */
    public function cancel(Booking $booking)
    {
        $email = Session::get('username');
        $user = Pengguna::where('email', $email)->first();

        if ($booking->user_id != $user->id || $booking->status != 'pending') {
            return redirect()->route('user.bookings.index')->with('error', 'Booking tidak boleh dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()
            ->route('user.bookings.index')
            ->with('success', 'Booking berjaya dibatalkan!');
    }
}