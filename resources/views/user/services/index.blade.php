@extends('user.dashboard')

@section('title', 'Available Services')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Available Services</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Services</li>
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

        <div class="row">
            @forelse($services as $service)
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                    
                        
                        <div class="card-body">
                            <h5 class="card-title">{{ $service->service_name }}</h5>
                            <p class="card-text text-muted">
                                {{ Str::limit($service->description, 100) }}
                            </p>
                            
                            <div class="mb-3">
                                <span class="badge badge-info">{{ $service->category }}</span>
                                <span class="badge badge-primary">
                                    {{ $service->packages_count }} Package{{ $service->packages_count != 1 ? 's' : '' }}
                                </span>
                            </div>
                            
                            <a href="{{ route('user.services.show', $service) }}" 
                               class="btn btn-primary btn-block">
                                <i class="fas fa-eye"></i> View Details & Packages
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle fa-3x mb-3"></i>
                        <h4>No services available at the moment</h4>
                        <p>Please check back later for new services.</p>
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection