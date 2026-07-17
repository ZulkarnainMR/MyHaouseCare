@extends('layouts.index')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0 text-dark font-weight-bold">Admin Dashboard Analytics</h1>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        
        {{-- 5) NUMBERS TYPOGRAPHY --}}
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info shadow">
                    <div class="inner">
                        <h3>{{ $stats['total_bookings'] }}</h3>
                        <p>Total Bookings</p>
                    </div>
                    <div class="icon"><i class="fas fa-shopping-cart"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success shadow">
                    <div class="inner">
                        <h3>RM {{ number_format($stats['total_revenue'], 0) }}</h3>
                        <p>Total Revenue</p>
                    </div>
                    <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning shadow">
                    <div class="inner">
                        <h3 class="text-white">{{ $stats['pending_bookings'] }}</h3>
                        <p class="text-white">Pending Approval</p>
                    </div>
                    <div class="icon"><i class="fas fa-clock"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger shadow">
                    <div class="inner">
                        <h3>{{ $stats['total_customers'] }}</h3>
                        <p>Total Customers</p>
                    </div>
                    <div class="icon"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- 3) LINE GRAPH --}}
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="card-header bg-white border-0">
                        <h3 class="card-title font-weight-bold text-primary"><i class="fas fa-chart-line mr-1"></i> Revenue Trend (RM)</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueLineChart" style="height: 250px;"></canvas>
                    </div>
                </div>
            </div>

            {{-- 4) PIE CHART (Sebab anda mahu Pie Chart) --}}
            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-header bg-white border-0">
                        <h3 class="card-title font-weight-bold text-primary">Service Popularity</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="servicePieChart" style="height: 250px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- 2) BAR GRAPH --}}
            <div class="col-md-4">
                <div class="card shadow border-0 bg-primary">
                    <div class="card-header border-0 bg-transparent">
                        <h3 class="card-title font-weight-bold text-white">Monthly Bookings Count</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="bookingBarChart" style="height: 250px;"></canvas>
                    </div>
                </div>
            </div>

            {{-- 1) TABLE --}}
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="card-header bg-white border-0">
                        <h3 class="card-title font-weight-bold text-primary">Recent Transactions</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover table-striped mb-0 text-center">
                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Customer</th>
                                    <th>Service</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_bookings as $booking)
                                <tr>
                                    <td class="font-weight-bold">#{{ $booking->id }}</td>
                                    <td>{{ $booking->user->fullname ?? 'N/A' }}</td>
                                    <td>{{ $booking->service->service_name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $booking->status == 'completed' ? 'success' : 'warning' }} p-2">
                                            {{ strtoupper($booking->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    
    // 3) LINE GRAPH
    new Chart(document.getElementById('revenueLineChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: {!! json_encode($chart_data['months']) !!},
            datasets: [{
                label: 'Revenue (RM)',
                data: {!! json_encode($chart_data['revenue_data']) !!},
                borderColor: '#007bff',
                backgroundColor: 'rgba(0,123,255,0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: { maintainAspectRatio: false }
    });

    // 4) PIE CHART (Full Pie)
    new Chart(document.getElementById('servicePieChart').getContext('2d'), {
        type: 'pie',
        data: {
            labels: {!! json_encode($chart_data['services_labels']) !!},
            datasets: [{
                data: {!! json_encode($chart_data['services_data']) !!},
                backgroundColor: ['#f56954', '#00a65a', '#f39c12', '#00c0ef', '#3c8dbc', '#d2d6de']
            }]
        },
        options: { 
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // 2) BAR GRAPH
    new Chart(document.getElementById('bookingBarChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($chart_data['months']) !!},
            datasets: [{
                label: 'Bookings',
                data: {!! json_encode($chart_data['booking_counts']) !!},
                backgroundColor: 'rgba(255,255,255,0.8)',
                borderRadius: 5
            }]
        },
        options: { 
            maintainAspectRatio: false,
            scales: {
                y: { display: false },
                x: { ticks: { color: '#ffffff' } }
            },
            plugins: { legend: { display: false } }
        }
    });
});
</script>
@endsection