@extends('layouts.index')

@section('title', 'User Dashboard')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Welcome, {{ $user->fullname ?? Session::get('fullname') }}!</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        
        {{-- Statistics Cards --}}
        <div class="row">
            <div class="col-lg-4 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                       <h3>{{ $stats['total_bookings'] ?? 0 }}</h3>
                        <p>Total Bookings</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $stats['pending_bookings']?? 0 }}</h3>
                        <p>Pending Bookings</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $stats['completed_bookings']?? 0 }}</h3>
                        <p>Completed Bookings</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-bolt"></i> Quick Actions
                        </h3>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('user.services.index') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus"></i> Book New Service
                        </a>
                        <a href="{{ route('user.bookings.index') }}" class="btn btn-info btn-lg">
                            <i class="fas fa-list"></i> View My Bookings
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Bookings --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-history"></i> Recent Bookings
                        </h3>
                    </div>
                    <div class="card-body table-responsive p-0">
                 @if(isset($recent_bookings) && $recent_bookings->count() > 0)
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Service</th>
                                        <th>Package</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recent_bookings as $booking)
                                    <tr>
                                        <td><strong>#{{ $booking->id }}</strong></td>
                                        <td>{{ $booking->service->service_name ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge badge-primary">
                                                {{ $booking->package->package_name ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>{{ $booking->booking_date }}</td>
                                        <td>
                                            @php
                                                $statusBadge = 'secondary';
                                                switch($booking->status) {
                                                    case 'pending': $statusBadge = 'warning'; break;
                                                    case 'approved': $statusBadge = 'info'; break;
                                                    case 'in_progress': $statusBadge = 'primary'; break;
                                                    case 'completed': $statusBadge = 'success'; break;
                                                    case 'cancelled': $statusBadge = 'danger'; break;
                                                }
                                            @endphp
                                            <span class="badge badge-{{ $statusBadge }}">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('user.bookings.show', $booking) }}" 
                                               class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No bookings yet</h5>
                                <p>Start by browsing our available services!</p>
                                <a href="{{ route('user.services.index') }}" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Browse Services
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection


