@extends('layouts.index')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Booking Details #{{ $booking->id }}</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}">Bookings</a></li>
                    <li class="breadcrumb-item active">Details</li>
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

        <div class="row">
            {{-- Left Column --}}
            <div class="col-md-8">
                
                {{-- Booking Information --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle"></i> Booking Information</h3>
                        <div class="card-tools">
                            <span class="badge badge-{{ $booking->status_badge }} badge-lg">
                                {{ $booking->status_label }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 200px">Booking ID</th>
                                <td><strong>#{{ $booking->id }}</strong></td>
                            </tr>
                            <tr>
                                <th>Service</th>
                                <td>
                                    <strong>{{ $booking->service->service_name }}</strong><br>
                                    <small class="text-muted badge badge-info">{{ ucfirst($booking->service->category) }}</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Package</th>
                                <td>
                                    <span class="badge badge-primary">{{ $booking->package->full_name }}</span><br>
                                    <small class="text-muted">{{ $booking->package->description }}</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Booking Date</th>
                                <td>
                                    <i class="fas fa-calendar"></i> {{ $booking->formatted_date }}
                                </td>
                            </tr>
                            <tr>
                                <th>Booking Time</th>
                                <td>
                                    <i class="fas fa-clock"></i> {{ $booking->formatted_time }}
                                </td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>
                                    <i class="fas fa-map-marker-alt"></i> {{ $booking->address }}
                                </td>
                            </tr>
                            <tr>
                                <th>Contact Number</th>
                                <td>
                                    <i class="fas fa-phone"></i> {{ $booking->contact_number }}
                                </td>
                            </tr>
                            <tr>
                                <th>Special Request</th>
                                <td>{{ $booking->special_request ?? 'Tiada' }}</td>
                            </tr>
                            <tr>
                                <th>Total Price</th>
                                <td>
                                    <h4 class="text-success mb-0">{{ $booking->formatted_price }}</h4>
                                </td>
                            </tr>
                            <tr>
                                <th>Admin Notes</th>
                                <td>
                                    @if($booking->admin_notes)
                                        <div class="alert alert-info mb-0">
                                            {{ $booking->admin_notes }}
                                        </div>
                                    @else
                                        <span class="text-muted">Tiada notes</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                {{-- Customer Information --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-user"></i> Customer Information</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 200px">Name</th>
                                <td><strong>{{ $booking->user->fullname }}</strong></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $booking->user->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone Number</th>
                                <td>{{ $booking->user->no_tel ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{ $booking->user->alamat ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Total Bookings</th>
                                <td>
                                    <span class="badge badge-secondary">
                                        {{ $booking->user->bookings->count() }} bookings
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                {{-- Package Features --}}
                @if($booking->package->features && count($booking->package->features) > 0)
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-list-ul"></i> Package Features</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            @foreach($booking->package->features as $feature)
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success"></i> {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif

            </div>

            {{-- Right Column --}}
            <div class="col-md-4">
                
                {{-- Status Timeline --}}
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-history"></i> Status Timeline</h3>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            
                            {{-- Created --}}
                            <div>
                                <i class="fas fa-plus bg-secondary"></i>
                                <div class="timeline-item">
                                    <span class="time"><i class="fas fa-clock"></i> {{ $booking->created_at->format('d/m/Y H:i') }}</span>
                                    <h3 class="timeline-header">Booking Created</h3>
                                </div>
                            </div>

                            {{-- Approved --}}
                            @if($booking->approved_at)
                            <div>
                                <i class="fas fa-check bg-success"></i>
                                <div class="timeline-item">
                                    <span class="time"><i class="fas fa-clock"></i> {{ $booking->approved_at->format('d/m/Y H:i') }}</span>
                                    <h3 class="timeline-header">Approved</h3>
                                </div>
                            </div>
                            @endif

                            {{-- Completed --}}
                            @if($booking->completed_at)
                            <div>
                                <i class="fas fa-check-circle bg-success"></i>
                                <div class="timeline-item">
                                    <span class="time"><i class="fas fa-clock"></i> {{ $booking->completed_at->format('d/m/Y H:i') }}</span>
                                    <h3 class="timeline-header">Completed</h3>
                                </div>
                            </div>
                            @endif

                            {{-- Cancelled --}}
                            @if($booking->cancelled_at)
                            <div>
                                <i class="fas fa-times-circle bg-danger"></i>
                                <div class="timeline-item">
                                    <span class="time"><i class="fas fa-clock"></i> {{ $booking->cancelled_at->format('d/m/Y H:i') }}</span>
                                    <h3 class="timeline-header">Cancelled</h3>
                                </div>
                            </div>
                            @endif

                            {{-- Current Status --}}
                            <div>
                                <i class="fas fa-circle bg-{{ $booking->status_badge }}"></i>
                                <div class="timeline-item">
                                    <h3 class="timeline-header">Current: {{ $booking->status_label }}</h3>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Update Status Card --}}
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-edit"></i> Update Status</h3>
                    </div>
                    <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST">
                        @csrf
                        <div class="card-body">
                            
                            <div class="form-group">
                                <label>Change Status To:</label>
                                <select name="status" class="form-control" required>
                                    <option value="">-- Select Status --</option>
                                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ $booking->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ $booking->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    <option value="in_progress" {{ $booking->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Admin Notes (Optional):</label>
                                <textarea name="admin_notes" 
                                          class="form-control" 
                                          rows="3" 
                                          placeholder="Masukkan catatan jika perlu...">{{ old('admin_notes', $booking->admin_notes) }}</textarea>
                            </div>

                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-save"></i> Update Status
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Quick Actions --}}
                <div class="card card-secondary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-tools"></i> Quick Actions</h3>
                    </div>
                    <div class="card-body">
                        
                        {{-- Quick Status Buttons --}}
                        @if($booking->status == 'pending')
                        <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="mb-2">
                            @csrf
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="btn btn-success btn-block">
                                <i class="fas fa-check"></i> Approve Booking
                            </button>
                        </form>
                        <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="mb-2">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="btn btn-danger btn-block"
                                    onclick="return confirm('Reject booking ini?')">
                                <i class="fas fa-times"></i> Reject Booking
                            </button>
                        </form>
                        @endif

                        @if($booking->status == 'approved')
                        <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="mb-2">
                            @csrf
                            <input type="hidden" name="status" value="in_progress">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-spinner"></i> Start Work
                            </button>
                        </form>
                        @endif

                        @if($booking->status == 'in_progress')
                        <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="mb-2">
                            @csrf
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="btn btn-success btn-block">
                                <i class="fas fa-check-circle"></i> Mark as Completed
                            </button>
                        </form>
                        @endif

                        {{-- Back Button --}}
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>

                        {{-- Delete Button (only for cancelled/rejected) --}}
                        @if(in_array($booking->status, ['cancelled', 'rejected']))
                        <form action="{{ route('admin.bookings.destroy', $booking) }}" 
                              method="POST" 
                              class="mt-2"
                              onsubmit="return confirm('Adakah anda pasti mahu padam booking ini? Tindakan ini tidak boleh dibatalkan!')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-block">
                                <i class="fas fa-trash"></i> Delete Booking
                            </button>
                        </form>
                        @endif

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Confirmation for status change
    $('select[name="status"]').change(function() {
        var status = $(this).val();
        var statusLabels = {
            'approved': 'Approve',
            'rejected': 'Reject',
            'in_progress': 'Start work on',
            'completed': 'Complete',
            'cancelled': 'Cancel'
        };
        
        if (statusLabels[status]) {
            // Show confirmation hint
            console.log('Status akan ditukar kepada: ' + status);
        }
    });
});
</script>
@endpush
@endsection