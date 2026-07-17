<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Session::has('username')) {
            return redirect('/home')->with('error', 'Sila login dahulu');
        }

        $isAdmin = Session::get('userlevel') == 'admin';
        if (!$isAdmin) {
            return $this->userDashboard();
        }

        // 1. NUMBERS TYPOGRAPHY
        $stats = [
            'total_bookings' => Booking::count(),
            'total_revenue' => Booking::where('status', 'completed')->sum('total_price'),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'total_customers' => Pengguna::where('userlevel', 'user')->count(),
        ];

        // DATA UNTUK LINE & BAR GRAPH (6 Bulan Terakhir)
        $months = [];
        $revenue_data = [];
        $booking_counts = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $months[] = $month->format('M Y');
            
            $revenue_data[] = Booking::where('status', 'completed')
                ->whereMonth('booking_date', $month->month)
                ->whereYear('booking_date', $month->year)
                ->sum('total_price');

            $booking_counts[] = Booking::whereMonth('booking_date', $month->month)
                ->whereYear('booking_date', $month->year)
                ->count();
        }

        $chart_data = [
            'months' => $months,
            'revenue_data' => $revenue_data,
            'booking_counts' => $booking_counts,
        ];

        // 2. DATA UNTUK PIE CHART (Service Popularity)
        $services = Service::withCount('bookings')->get();
        $chart_data['services_labels'] = $services->pluck('service_name')->toArray();
        $chart_data['services_data'] = $services->pluck('bookings_count')->toArray();

        // 3. DATA UNTUK TABLE
        $recent_bookings = Booking::with(['user', 'service'])
                                 ->latest()
                                 ->take(6)
                                 ->get();

        return view('dashboard', compact('stats', 'chart_data', 'recent_bookings'));
    }

    private function userDashboard()
    {
        $email = Session::get('username');
        $user = Pengguna::where('email', $email)->first();
        if (!$user) { Session::flush(); return redirect('/home'); }

        $stats = [
            'total_bookings' => Booking::where('user_id', $user->id)->count(),
            'pending_bookings' => Booking::where('user_id', $user->id)->where('status', 'pending')->count(),
            'completed_bookings' => Booking::where('user_id', $user->id)->where('status', 'completed')->count(),
        ];

        $recent_bookings = Booking::with(['service', 'package'])
                                 ->where('user_id', $user->id)
                                 ->latest()
                                 ->take(5)
                                 ->get();

        return view('user.dashboard', compact('stats', 'recent_bookings', 'user'));
    }
}