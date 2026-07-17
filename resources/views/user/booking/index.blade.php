@extends('layouts.index')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">My Bookings</h1>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        {{-- Stats Section --}}
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $stats['total'] }}</h3>
                        <p>Total Bookings</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-list"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $stats['pending'] }}</h3>
                        <p>Pending</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $stats['approved'] }}</h3>
                        <p>Approved</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-check"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $stats['completed'] }}</h3>
                        <p>Completed</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-flag-checkered"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Senarai Tempahan Anda</h3>
                <div class="card-tools">
                    <a href="{{ route('user.services.index') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> New Booking
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="p-3">
                    {{-- Filter Status --}}
                    <form method="GET" class="mb-0">
                        <div class="form-group mb-0" style="max-width: 250px;">
                            <label class="small">Tapis mengikut status:</label>
                            <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>ID</th>
                                <th>Service & Package</th>
                                <th>Date & Time</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                                <tr>
                                    <td>#{{ $booking->id }}</td>
                                    <td>
                                        <strong>{{ $booking->service->service_name ?? 'N/A' }}</strong><br>
                                        <span class="text-muted small">{{ $booking->package->package_name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <i class="far fa-calendar-alt text-muted mr-1"></i> {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}<br>
                                        <i class="far fa-clock text-muted mr-1"></i> {{ $booking->booking_time }}
                                    </td>
                                    <td class="text-success font-weight-bold">
                                        RM {{ number_format($booking->total_price, 2) }}
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = [
                                                'pending'   => 'warning',
                                                'approved'  => 'primary',
                                                'completed' => 'success',
                                                'cancelled' => 'danger'
                                            ][$booking->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $statusClass }} px-2 py-1">
                                            {{ strtoupper($booking->status) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ route('user.bookings.show', $booking->id) }}" class="btn btn-info btn-sm" title="Lihat">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($booking->status == 'pending')
                                                <a href="{{ route('user.bookings.edit', $booking->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-folder-open fa-3x mb-3"></i>
                                            <p>Tiada rekod tempahan dijumpai.</p>
                                            <a href="{{ route('user.services.index') }}" class="btn btn-primary btn-sm">Mula Booking Sekarang</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($bookings->hasPages())
                <div class="card-footer clearfix">
                    {{ $bookings->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection