@extends('layouts.index')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Tambah Package Baru</h1>
                
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.packages.index') }}">Packages</a></li>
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
                <h3 class="card-title">Form Tambah Package</h3>
            </div>
            
            <form action="{{ route('admin.packages.store') }}" method="POST">
                @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                @csrf
                
                <div class="card-body">
                    
                    <div class="row">
                        <div class="col-md-6">
                            {{-- Service --}}
                            <div class="form-group">
                                <label for="service_id">Service <span class="text-danger">*</span></label>
                                <select name="service_id" 
                                        id="service_id" 
                                        class="form-control @error('service_id') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Service --</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                            {{ $service->service_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('service_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            {{-- Package Name --}}
                            <div class="form-group">
                                <label for="package_name">Package Name <span class="text-danger">*</span></label>
                                <select name="package_name" 
                                        id="package_name" 
                                        class="form-control @error('package_name') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih --</option>
                                    <option value="A" {{ old('package_name') == 'A' ? 'selected' : '' }}>Package A</option>
                                    <option value="B" {{ old('package_name') == 'B' ? 'selected' : '' }}>Package B</option>
                                    <option value="C" {{ old('package_name') == 'C' ? 'selected' : '' }}>Package C</option>
                                    <option value="D" {{ old('package_name') == 'D' ? 'selected' : '' }}>Package D</option>
                                </select>
                                @error('package_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            {{-- Package Title --}}
                            <div class="form-group">
                                <label for="package_title">Package Title <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="package_title" 
                                       id="package_title" 
                                       class="form-control @error('package_title') is-invalid @enderror" 
                                       placeholder="Contoh: Basic, Standard"
                                       value="{{ old('package_title') }}"
                                       required>
                                @error('package_title')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">Basic, Standard, Premium, Deluxe</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            {{-- Price --}}
                            <div class="form-group">
                                <label for="price">Harga (RM) <span class="text-danger">*</span></label>
                                <input type="number" 
                                       name="price" 
                                       id="price" 
                                       class="form-control @error('price') is-invalid @enderror" 
                                       placeholder="0.00"
                                       step="0.01"
                                       min="0"
                                       value="{{ old('price') }}"
                                       required>
                                @error('price')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            {{-- Duration --}}
                            <div class="form-group">
                                <label for="duration">Durasi (Optional)</label>
                                <input type="text" 
                                       name="duration" 
                                       id="duration" 
                                       class="form-control @error('duration') is-invalid @enderror" 
                                       placeholder="Contoh: 2 jam, 3 jam"
                                       value="{{ old('duration') }}">
                                @error('duration')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="form-group">
                        <label for="description">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="3" 
                                  class="form-control @error('description') is-invalid @enderror" 
                                  placeholder="Masukkan deskripsi package..."
                                  required>{{ old('description') }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Features --}}
                    <div class="form-group">
                        <label>Features / Apa Yang Disertakan</label>
                        <div id="features-container">
                            @if(old('features'))
                                @foreach(old('features') as $index => $feature)
                                    <div class="input-group mb-2 feature-item">
                                        <input type="text" 
                                               name="features[]" 
                                               class="form-control" 
                                               placeholder="Contoh: Vakum & mop lantai"
                                               value="{{ $feature }}">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-danger remove-feature">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="input-group mb-2 feature-item">
                                    <input type="text" 
                                           name="features[]" 
                                           class="form-control" 
                                           placeholder="Contoh: Vakum & mop lantai">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-danger remove-feature">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-sm btn-secondary" id="add-feature">
                            <i class="fas fa-plus"></i> Tambah Feature
                        </button>
                    </div>

                    {{-- Is Active --}}
                    <div class="form-group">
                     <label>Status</label>
                      <select name="status" class="form-control">
                   <option value="active">Aktif</option>
                    <option value="inactive">Tidak Aktif</option>
                    </select>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Package
                    </button>
                    <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Add new feature input
    $('#add-feature').click(function() {
        var html = `
            <div class="input-group mb-2 feature-item">
                <input type="text" 
                       name="features[]" 
                       class="form-control" 
                       placeholder="Contoh: Vakum & mop lantai">
                <div class="input-group-append">
                    <button type="button" class="btn btn-danger remove-feature">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        $('#features-container').append(html);
    });

    // Remove feature input
    $(document).on('click', '.remove-feature', function() {
        $(this).closest('.feature-item').remove();
    });

    // Auto-suggest package title based on package name
    $('#package_name').change(function() {
        var packageName = $(this).val();
        var suggestions = {
            'A': 'Basic',
            'B': 'Standard',
            'C': 'Premium',
            'D': 'Deluxe'
        };
        
        if (suggestions[packageName] && !$('#package_title').val()) {
            $('#package_title').val(suggestions[packageName]);
        }
    });
});
</script>
@endpush
@endsection