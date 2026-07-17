
@extends('layouts.index')

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Edit Service</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Edit Service</h3>
            </div>
            
            <form action="{{ route('admin.services.update', $service) }}" method="POST" >
                @csrf
                @method('PUT')
                
                <div class="card-body">
                    
                    {{-- Service Name --}}
                    <div class="form-group">
                        <label for="service_name">Nama Service <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="service_name" 
                               id="service_name" 
                               class="form-control @error('service_name') is-invalid @enderror" 
                               value="{{ old('service_name', $service->service_name) }}"
                               required>
                        @error('service_name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div class="form-group">
                        <label for="category">Kategori <span class="text-danger">*</span></label>
                        <select name="category" 
                                id="category" 
                                class="form-control @error('category') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="indoor" {{ old('category', $service->category) == 'indoor' ? 'selected' : '' }}>Indoor</option>
                            <option value="outdoor" {{ old('category', $service->category) == 'outdoor' ? 'selected' : '' }}>Outdoor</option>
                            <option value="windows" {{ old('category', $service->category) == 'windows' ? 'selected' : '' }}>Windows</option>
                            <option value="other" {{ old('category', $service->category) == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('category')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="form-group">
                        <label for="description">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="4" 
                                  class="form-control @error('description') is-invalid @enderror" 
                                  required>{{ old('description', $service->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                   

                   

                    {{-- Is Active --}}
                    {{-- Status Service --}}
                  <div class="form-group">
    <label for="status">Status <span class="text-danger">*</span></label>
    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
        <option value="1" {{ old('status', $service->status) == 1 ? 'selected' : '' }}>Aktif</option>
        <option value="0" {{ old('status', $service->status) == 0 ? 'selected' : '' }}>Tidak Aktif</option>
    </select>
    @error('status')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Kemaskini Service
                    </button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>



@endsection