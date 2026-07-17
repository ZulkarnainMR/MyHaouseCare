@extends('layouts.index')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Manage Packages</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Packages</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        
        {{-- Alert Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Senarai Packages</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.packages.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Package Baru
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px">No.</th>
                            <th>Service</th>
                            <th>Package</th>
                            <th>Harga</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th style="width: 200px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($packages as $package)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $package->service->service_name }}</strong><br>
                                    <small class="text-muted badge badge-info">{{ ucfirst($package->service->category) }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-primary">Package {{ $package->package_name }}</span>
                                    <strong>{{ $package->package_title }}</strong><br>
                                    <small class="text-muted">{{ Str::limit($package->description, 50) }}</small>
                                </td>
                                <td>
                                    <strong class="text-success">{{ $package->formatted_price }}</strong>
                                </td>
                                <td>{{ $package->duration ?? 'N/A' }}</td>
                                <td class="text-center">
                                    <form action="{{ route('admin.packages.toggle-status', $package) }}" method="POST" style="display: inline;">
                                        @csrf
                                       
                                {{-- Kita hanya paparkan badge Aktif/Tidak Aktif tanpa butang form yang bertindih --}}
                                   @if($package->status == 1)
                             <span class="badge badge-success">Aktif</span>
                                   @else
                              <span class="badge badge-secondary">Tidak Aktif</span>
                             @endif

                                    </form>
                                </td>
                                <td>
                                    <a href="{{ route('admin.packages.show', $package) }}" 
                                       class="btn btn-info btn-sm" 
                                       title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.packages.edit', $package) }}" 
                                       class="btn btn-warning btn-sm" 
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.packages.destroy', $package) }}" 
                                          method="POST" 
                                          style="display: inline;"
                                          onsubmit="return confirm('Adakah anda pasti mahu padam package ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    <p class="text-muted my-3">Tiada package dijumpai</p>
                                    <a href="{{ route('admin.packages.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Tambah Package Pertama
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection