@extends('layouts.index')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Manage Services</h1>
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
                <h3 class="card-title">Senarai Services</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Service Baru
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px">No.</th>
                           
                            <th>Nama Service</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-center">Packages</th>
                           
                            <th style="width: 150px" class="text-center">Status</th>
                            <th style="width: 150px" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($services as $service)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                              
                                <td>
                                    <strong>{{ $service->service_name }}</strong><br>
                                    <small class="text-muted">{{ Str::limit($service->description, 50) }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ ucfirst($service->category) }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-secondary">{{ $service->packages_count }} packages</span>
                                </td>

                                <td>
                                    <form action="{{ route('admin.services.toggle-status', $service) }}" method="POST" style="display: inline;">
                                        @csrf
                                      
                                        
    {{-- Periksa jika status adalah 1 (Aktif) --}}
    @if($service->status == 1)
        <span class="badge badge-success">aktif</span>
    @else
        <span class="badge badge-secondary">Tidak Aktif</span>
    @endif
</td>

                                    </form>
                                </td>
                                <td>
                                    
                                    <a href="{{ route('admin.services.edit', $service) }}" 
                                       class="btn btn-warning btn-sm" 
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" 
                                          method="POST" 
                                          style="display: inline;"
                                          onsubmit="return confirm('Adakah anda pasti mahu padam service ini?')">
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
                                    <p class="text-muted my-3">Tiada service dijumpai</p>
                                    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Tambah Service Pertama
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