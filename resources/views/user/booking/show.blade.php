@extends('layouts.index')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">Booking #{{ $booking->id }}</h1>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Booking Details</h3>
                        <div class="card-tools">
                            <span class="badge badge-{{ $booking->status_badge }} badge-lg">{{ $booking->status_label }}</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th width="200">Service</th>
                                <td><strong>{{ $booking->service->service_name }}</strong></td>
                            </tr>
                            <tr>
                                <th>Package</th>
                                <td>{{ $booking->package->full_name }}</td>
                            </tr>
                            <tr>
                                <th>Date</th>
                                <td>{{ $booking->formatted_date }}</td>
                            </tr>
                            <tr>
                                <th>Time</th>
                                <td>{{ $booking->formatted_time }}</td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{ $booking->address }}</td>
                            </tr>
                            <tr>
                                <th>Contact</th>
                                <td>{{ $booking->contact_number }}</td>
                            </tr>
                            <tr>
                                <th>Special Request</th>
                                <td>{{ $booking->special_request ?? 'None' }}</td>
                            </tr>
                            <tr>
                                <th>Total Price</th>
                                <td><h4 class="text-success">{{ $booking->formatted_price }}</h4></td>
                            </tr>
                            @if($booking->admin_notes)
                            <tr>
                                <th>Admin Notes</th>
                                <td><div class="alert alert-info mb-0">{{ $booking->admin_notes }}</div></td>
                            </tr>
                            @endif
                        </table>
                    </div>
                    <div class="card-footer">
                        @if($booking->can_edit)
                            <a href="{{ route('user.bookings.edit', $booking) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit Booking
                            </a>
                        @endif
                        
                        @if($booking->can_cancel)
                            <form action="{{ route('user.bookings.cancel', $booking) }}" method="POST" style="display: inline;"
                                  onsubmit="return confirm('Are you sure want to cancel this booking?')">
                                @csrf
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-times"></i> Cancel Booking
                                </button>
                            </form>
                        @endif
                        
                        <a href="{{ route('user.bookings.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                {{-- Package Features --}}
                @if($booking->package->features && count($booking->package->features) > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Package Features</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            @foreach($booking->package->features as $feature)
                                <li class="mb-2"><i class="fas fa-check text-success"></i> {{ $feature }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection