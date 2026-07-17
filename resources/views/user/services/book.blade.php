@extends('layouts.index')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">Book Service</h1>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Booking Details</h3>
                    </div>
                    
                    <form action="{{ route('user.bookings.store') }}" method="POST">
                        @csrf
                        
                        <input type="hidden" name="service_id" value="{{ $service->id }}">
                        <input type="hidden" name="package_id" value="{{ $package->id }}">
                        
                        <div class="card-body">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Booking Date <span class="text-danger">*</span></label>
                                        <input type="date" 
                                               name="booking_date" 
                                               class="form-control @error('booking_date') is-invalid @enderror" 
                                               value="{{ old('booking_date') }}"
                                               min="{{ date('Y-m-d') }}"
                                               required>
                                        @error('booking_date')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Booking Time <span class="text-danger">*</span></label>
                                        <input type="time" 
                                               name="booking_time" 
                                               class="form-control @error('booking_time') is-invalid @enderror" 
                                               value="{{ old('booking_time') }}"
                                               required>
                                        @error('booking_time')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Address <span class="text-danger">*</span></label>
                                <textarea name="address" 
                                          class="form-control @error('address') is-invalid @enderror" 
                                          rows="3"
                                          required>{{ old('address', Session::get('alamat')) }}</textarea>
                                @error('address')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Contact Number <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="contact_number" 
                                       class="form-control @error('contact_number') is-invalid @enderror" 
                                       value="{{ old('contact_number', Session::get('no_tel')) }}"
                                       required>
                                @error('contact_number')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Special Request (Optional)</label>
                                <textarea name="special_request" 
                                          class="form-control" 
                                          rows="2"
                                          placeholder="Any special instructions?">{{ old('special_request') }}</textarea>
                            </div>

                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check"></i> Confirm Booking
                            </button>
                            <a href="{{ route('user.services.show', $service) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-4">
                {{-- Booking Summary --}}
                <div class="card bg-light">
                    <div class="card-header">
                        <h5 class="mb-0">Booking Summary</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Service:</strong><br>{{ $service->service_name }}</p>
                        <p><strong>Package:</strong><br>{{ $package->full_name }}</p>
                        <p><strong>Duration:</strong><br>{{ $package->duration }}</p>
                        <hr>
                        <h4><strong>Total:</strong> <span class="text-success">{{ $package->formatted_price }}</span></h4>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection