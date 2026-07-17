@extends('layouts.index')

@section('title', 'Service Details')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Service Details</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
                    <li class="breadcrumb-item active">{{ $service->service_name }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        
        {{-- Service Information Card --}}
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-info-circle"></i> Service Information
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 200px">Service ID</th>
                                <td><strong>#{{ $service->id }}</strong></td>
                            </tr>
                            <tr>
                                <th>Service Name</th>
                                <td><strong>{{ $service->service_name }}</strong></td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td>
                                    <span class="badge badge-info">{{ $service->category }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $service->description }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge badge-{{ $service->status_badge }}">
                                        {{ ucfirst($service->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Total Packages</th>
                                <td>
                                    <span class="badge badge-primary">
                                        {{ $service->packages->count() }} packages
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Total Bookings</th>
                                <td>
                                    <span class="badge badge-success">
                                        {{ $service->bookings->count() }} bookings
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $service->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Last Updated</th>
                                <td>{{ $service->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Service Image --}}
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-image"></i> Service Image
                        </h3>
                    </div>
                    <div class="card-body text-center">
                        @if($service->image)
                            <img src="{{ asset('images/services/' . $service->image) }}" 
                                 alt="{{ $service->service_name }}"
                                 class="img-fluid rounded"
                                 style="max-height: 300px;">
                        @else
                            <img src="{{ asset('images/no-image.png') }}" 
                                 alt="No Image"
                                 class="img-fluid rounded"
                                 style="max-height: 300px; opacity: 0.5;">
                            <p class="text-muted mt-2">No image available</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Packages List --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-box"></i> Packages ({{ $service->packages->count() }})
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('admin.packages.create', ['service_id' => $service->id]) }}" 
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Add Package
                            </a>
                        </div>
                    </div>
                    <div class="card-body table-responsive p-0">
                        @if($service->packages->count() > 0)
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Package Name</th>
                                        <th>Duration</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($service->packages as $package)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $package->package_name }}</strong></td>
                                        <td>{{ $package->duration_hours }} hours</td>
                                        <td><strong class="text-success">RM {{ number_format($package->price, 2) }}</strong></td>
                                        <td>
                                            <span class="badge badge-{{ $package->status == 'active' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($package->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.packages.edit', $package) }}" 
                                               class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="text-center py-5">
                                <p class="text-muted">No packages available for this service</p>
                                <a href="{{ route('admin.packages.create', ['service_id' => $service->id]) }}" 
                                   class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add First Package
                                </a>
                            </div>
                        @endif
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
                            <i class="fas fa-calendar-check"></i> Recent Bookings ({{ $service->bookings->count() }})
                        </h3>
                    </div>
                    <div class="card-body table-responsive p-0">
                        @if($service->bookings->count() > 0)
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Customer</th>
                                        <th>Package</th>
                                        <th>Date</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($service->bookings->take(10) as $booking)
                                    <tr>
                                        <td><strong>#{{ $booking->id }}</strong></td>
                                        <td>{{ $booking->user->fullname ?? 'N/A' }}</td>
                                        <td>{{ $booking->package->package_name ?? 'N/A' }}</td>
                                        <td>{{ $booking->booking_date }}</td>
                                        <td><strong>RM {{ number_format($booking->total_price, 2) }}</strong></td>
                                        <td>
                                            <span class="badge badge-{{ $booking->status_badge ?? 'secondary' }}">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.bookings.show', $booking) }}" 
                                               class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="text-center py-5">
                                <p class="text-muted">No bookings for this service yet</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection