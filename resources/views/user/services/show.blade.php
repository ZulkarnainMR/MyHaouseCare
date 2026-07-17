@extends('user.dashboard')

@section('title', $service->service_name)

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">{{ $service->service_name }}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('user.services.index') }}">Services</a></li>
                    <li class="breadcrumb-item active">{{ $service->service_name }}</li>
                </ol>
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

        {{-- Service Details --}}
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-info-circle"></i> Service Information
                        </h3>
                    </div>
                    <div class="card-body">
                        <h4>{{ $service->service_name }}</h4>
                        <p class="text-muted mb-3">
                            <span class="badge badge-info">{{ $service->category }}</span>
                        </p>
                        <p>{{ $service->description }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                
            </div>
        </div>

        {{-- Available Packages --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-box"></i> Available Packages
                        </h3>
                    </div>
                    <div class="card-body">
                        @if($packages->count() > 0)
                            <div class="row">
                                @foreach($packages as $package)
                                    <div class="col-lg-4 col-md-6 mb-3">
                                        <div class="card h-100 border-primary">
                                            <div class="card-header bg-primary text-white">
                                                <h5 class="mb-0">{{ $package->package_name }}</h5>
                                            </div>
                                            <div class="card-body">
                                                <p class="card-text">{{ $package->description }}</p>
                                                
                                                <ul class="list-unstyled">
                                                    <li class="mb-2">
                                                        <i class="fas fa-clock text-info"></i> 
                                                        <strong>Duration:</strong> {{ $package->duration_hours }} hours
                                                    </li>
                                                    <li class="mb-2">
                                                        <i class="fas fa-money-bill-wave text-success"></i>
                                                        <strong>Price:</strong> 
                                                        <span class="text-success font-weight-bold">
                                                            RM {{ number_format($package->price, 2) }}
                                                        </span>
                                                    </li>
                                                </ul>

                                                @if($package->features)
                                                    <hr>
                                                    <h6><i class="fas fa-check-circle"></i> Features:</h6>
                                                   <small class="text-muted">
                                              @if(is_array($package->features))
                                             {{ implode(', ', $package->features) }}
                                               @else
                                             {{ $package->features }}
                                                @endif
                                            </small>
                                                @endif
                                            </div>
                                            <div class="card-footer bg-white">
                                                <a href="{{ route('user.services.book', [$service, $package]) }}" 
                                                   class="btn btn-primary btn-block">
                                                    <i class="fas fa-calendar-plus"></i> Book Now
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-warning text-center">
                                <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                                <h5>No packages available for this service</h5>
                                <p>Please check back later or contact us for custom packages.</p>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('user.services.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Services
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection