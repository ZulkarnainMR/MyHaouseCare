
@extends('layouts.index')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Tambah Service Baru</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}">Services</a></li>
                    <li class="breadcrumb-item active">Tambah Baru</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Service</h3>
                @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            </div>
            
            <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="card-body">
                    
                    {{-- Service Name --}}
                    <div class="form-group">
                        <label for="service_name">Nama Service <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="service_name" 
                               id="service_name" 
                               class="form-control @error('service_name') is-invalid @enderror" 
                               placeholder="Contoh: Pembersihan Rumah (Indoor)"
                               value="{{ old('service_name') }}"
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
                            <option value="indoor" {{ old('category') == 'indoor' ? 'selected' : '' }}>Indoor</option>
                            <option value="outdoor" {{ old('category') == 'outdoor' ? 'selected' : '' }}>Outdoor</option>
                            <option value="windows" {{ old('category') == 'windows' ? 'selected' : '' }}>Windows</option>
                            <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>Other</option>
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
                                  placeholder="Masukkan deskripsi service..."
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                  

                   
                   {{-- Tukar is_active kepada status --}}
              <div class="form-group">
                  <div class="custom-control custom-checkbox">
                  <input type="checkbox" 
       name="status" 
       id="status" 
       class="custom-control-input" 
       value="1" {{-- Pastikan ada baris ini --}}
       {{ old('status', '1') == '1' ? 'checked' : '' }}>
                 <label class="custom-control-label" for="status">
                  Service Aktif (boleh dilihat oleh customer)
               </label>
    </div>
</div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Service
                    </button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>

@push('scripts')
<script>
// Preview image before upload
function previewImage(input) {
    const preview = document.getElementById('preview');
    const previewDiv = document.getElementById('imagePreview');
    const fileLabel = input.nextElementSibling;
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewDiv.style.display = 'block';
        }
        
        reader.readAsDataURL(input.files[0]);
        fileLabel.textContent = input.files[0].name;
    } else {
        previewDiv.style.display = 'none';
        fileLabel.textContent = 'Pilih gambar...';
    }
}
</script>
@endpush
@endsection