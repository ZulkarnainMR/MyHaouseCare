@extends('layouts.index')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">Edit Booking #{{ $booking->id }}</h1>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        
        <div class="card">
            <form action="{{ route('user.bookings.update', $booking) }}" method="POST">
                @csrf
                @method('PUT')
                
                <input type="hidden" name="service_id" value="{{ $booking->service_id }}">
                <input type="hidden" name="package_id" value="{{ $booking->package_id }}">
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Booking Date *</label>
                                <input type="date" name="booking_date" class="form-control" 
                                       value="{{ old('booking_date', $booking->booking_date->format('Y-m-d')) }}" 
                                       min="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Booking Time *</label>
                                <input type="time" name="booking_time" class="form-control" 
                                       value="{{ old('booking_time', $booking->booking_time->format('H:i')) }}" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Address *</label>
                        <textarea name="address" class="form-control" rows="3" required>{{ old('address', $booking->address) }}</textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Contact Number *</label>
                        <input type="text" name="contact_number" class="form-control" 
                               value="{{ old('contact_number', $booking->contact_number) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Special Request</label>
                        <textarea name="special_request" class="form-control" rows="2">{{ old('special_request', $booking->special_request) }}</textarea>
                    </div>
                </div>
                
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Booking
                    </button>
                    <a href="{{ route('user.bookings.show', $booking) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection