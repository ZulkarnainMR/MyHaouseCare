<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of bookings.
     */
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'service', 'package'])
                       ->latest();

        // Filter by status if provided
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Search by user name or booking ID
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q2) use ($search) {
                      $q2->where('fullname', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $bookings = $query->paginate(15);

        // Get statistics
        $stats = [
            'total' => Booking::count(),
            'pending' => Booking::pending()->count(),
            'approved' => Booking::approved()->count(),
            'in_progress' => Booking::where('status', 'in_progress')->count(),
            'completed' => Booking::completed()->count(),
            'cancelled' => Booking::cancelled()->count(),
            'rejected' => Booking::where('status', 'rejected')->count(),
        ];

        return view('admin.bookings.index', compact('bookings', 'stats'));
    }

    /**
     * Display the specified booking.
     */
    public function show(Booking $booking)
    {
        $booking->load(['user', 'service', 'package']);
        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Update booking status
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,in_progress,completed,cancelled',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $status = $request->status;
        $notes = $request->admin_notes;

        // Call appropriate method based on status
        switch ($status) {
            case 'approved':
                $booking->approve($notes);
                $message = 'Booking berjaya diluluskan!';
                break;
            case 'rejected':
                $booking->reject($notes);
                $message = 'Booking berjaya ditolak!';
                break;
            case 'in_progress':
                $booking->setInProgress($notes);
                $message = 'Booking status ditukar kepada In Progress!';
                break;
            case 'completed':
                $booking->complete($notes);
                $message = 'Booking berjaya diselesaikan!';
                break;
            case 'cancelled':
                $booking->cancel($notes);
                $message = 'Booking berjaya dibatalkan!';
                break;
            default:
                $booking->update(['status' => $status, 'admin_notes' => $notes]);
                $message = 'Booking status berjaya dikemaskini!';
        }

        return redirect()
            ->route('admin.bookings.show', $booking)
            ->with('success', $message);
    }

    /**
     * Delete booking
     */
    public function destroy(Booking $booking)
    {
        // Only allow deletion of cancelled or rejected bookings
        if (!in_array($booking->status, ['cancelled', 'rejected'])) {
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', 'Hanya booking yang cancelled atau rejected boleh dipadam!');
        }

        $booking->delete();

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking berjaya dipadam!');
    }

    /**
     * Dashboard statistics
     */
    public function dashboard()
    {
        $stats = [
            'today' => Booking::today()->count(),
            'this_month' => Booking::thisMonth()->count(),
            'pending' => Booking::pending()->count(),
            'total_revenue' => Booking::completed()->sum('total_price'),
        ];

        $recent_bookings = Booking::with(['user', 'service', 'package'])
                                 ->latest()
                                 ->take(10)
                                 ->get();

        $upcoming_bookings = Booking::with(['user', 'service', 'package'])
                                   ->upcoming()
                                   ->orderBy('booking_date')
                                   ->take(10)
                                   ->get();

        return view('admin.bookings.dashboard', compact('stats', 'recent_bookings', 'upcoming_bookings'));
    }
}