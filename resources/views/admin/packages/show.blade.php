@extends('layouts.index')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Package Details</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.packages.index') }}">Packages</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        
        <div class="row">
            <div class="col-md-8">
                {{-- Package Info --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Maklumat Package</h3>
                        <div class="card-tools">
                            <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 200px">Service</th>
                                <td>
                                    <strong>{{ $package->service->service_name }}</strong><br>
                                    <span class="badge badge-info">{{ ucfirst($package->service->category) }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Package</th>
                                <td>
                                    <span class="badge badge-primary">Package {{ $package->package_name }}</span>
                                    <strong>{{ $package->package_title }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>
                                    <h4 class="text-success mb-0">{{ $package->formatted_price }}</h4>
                                </td>
                            </tr>
                            <tr>
                                <th>Durasi</th>
                                <td>{{ $package->duration ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($package->status)
                                        <span class="badge badge-success"><i class="fas fa-check-circle"></i> Aktif</span>
                                    @else
                                        <span class="badge badge-danger"><i class="fas fa-times-circle"></i> Tidak Aktif</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>{{ $package->description }}</td>
                            </tr>
                            <tr>
                                <th>Dicipta Pada</th>
                                <td>{{ $package->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Dikemaskini Pada</th>
                                <td>{{ $package->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                {{-- Features Card --}}
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-list-ul"></i> Features</h3>
                    </div>
                    <div class="card-body">
                        @if($package->features && is_array($package->features) && count($package->features) > 0)
                            <ul class="list-unstyled">
                                @foreach($package->features as $feature)
                                    <li class="mb-2">
                                        <i class="fas fa-check-circle text-success"></i> 
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">Tiada features disenaraikan</p>
                        @endif
                    </div>
                </div>

                {{-- Statistics Card --}}
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-chart-bar"></i> Statistik</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="info-box bg-light">
                                    <span class="info-box-icon bg-info">
                                        <i class="fas fa-calendar-check"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Bookings</span>
                                        <span class="info-box-number">{{ $package->bookings->count() }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="card card-secondary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-tools"></i> Quick Actions</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.packages.toggle-status', $package) }}" method="POST" class="mb-2">
                            @csrf
                            @if($package->status)
                                <button type="submit" class="btn btn-block btn-warning">
                                    <i class="fas fa-eye-slash"></i> Set Tidak Aktif
                                </button>
                            @else
                                <button type="submit" class="btn btn-block btn-success">
                                    <i class="fas fa-eye"></i> Set Aktif
                                </button>
                            @endif
                        </form>

                        <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-block btn-primary">
                            <i class="fas fa-edit"></i> Edit Package
                        </a>

                        <form action="{{ route('admin.packages.destroy', $package) }}" 
                              method="POST" 
                              onsubmit="return confirm('Adakah anda pasti mahu padam package ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-block btn-danger">
                                <i class="fas fa-trash"></i> Padam Package
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection