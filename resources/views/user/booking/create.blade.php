@extends('user.dashboard')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Maklumat Tempahan</h4>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info border-0 shadow-sm">
                        <div class="row">
                            <div class="col-sm-6">
                                <strong>Servis:</strong> {{ $service->service_name }}
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                <strong>Pakej:</strong> {{ $package->package_name }} ({{ $package->package_title }})
                            </div>
                        </div>
                        <hr>
                        <div class="h5 mb-0 text-primary">
                            Total Harga: <strong>RM {{ number_format($package->price, 2) }}</strong>
                        </div>
                    </div>

                    <form action="{{ route('user.bookings.store') }}" method="POST">
                        @csrf
                        
                        <input type="hidden" name="service_id" value="{{ $service->id }}">
                        <input type="hidden" name="package_id" value="{{ $package->id }}">
                        <input type="hidden" name="total_price" value="{{ $package->price }}">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Tarikh Temujanji</label>
                                <input type="date" name="booking_date" class="form-control" required min="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Masa</label>
                                <input type="time" name="booking_time" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. Telefon</label>
                            <input type="text" name="contact_number" class="form-control" placeholder="Contoh: 0123456789" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Sila masukkan alamat lokasi servis..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Nota Tambahan (Opsional)</label>
                            <textarea name="special_request" class="form-control" rows="2" placeholder="Arahan khas kepada pekerja kami..."></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg shadow">
                                <i class="fas fa-paper-plane me-2"></i>Sahkan Tempahan
                            </button>
                            <a href="{{ route('user.services.show', $service->id) }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection