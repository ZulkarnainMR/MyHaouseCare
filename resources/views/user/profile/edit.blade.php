@extends('layouts.index')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0">Edit Profile</h1>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        
        {{-- Alert Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible">
                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        <div class="row">
            {{-- Profile Information --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-user"></i> Profile Information</h3>
                    </div>
                    
                    <form action="{{ route('user.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="card-body">
                            
                            <div class="form-group">
                                <label>Full Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="fullname" 
                                       class="form-control @error('fullname') is-invalid @enderror" 
                                       value="{{ old('fullname', $user->fullname) }}"
                                       required>
                                @error('fullname')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" 
                                       name="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $user->email) }}"
                                       required>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" 
                                       name="no_tel" 
                                       class="form-control @error('no_tel') is-invalid @enderror" 
                                       value="{{ old('no_tel', $user->no_tel) }}"
                                       placeholder="0123456789">
                                @error('no_tel')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Address</label>
                                <textarea name="alamat" 
                                          class="form-control @error('alamat') is-invalid @enderror" 
                                          rows="3"
                                          placeholder="Your address...">{{ old('alamat', $user->alamat) }}</textarea>
                                @error('alamat')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Change Password --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-lock"></i> Change Password</h3>
                    </div>
                    
                    <form action="{{ route('user.profile.change-password') }}" method="POST">
                        @csrf
                        
                        <div class="card-body">
                            
                            <div class="form-group">
                                <label>Current Password <span class="text-danger">*</span></label>
                                <input type="password" 
                                       name="current_password" 
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       required>
                                @error('current_password')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>New Password <span class="text-danger">*</span></label>
                                <input type="password" 
                                       name="new_password" 
                                       class="form-control @error('new_password') is-invalid @enderror"
                                       required>
                                @error('new_password')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">Minimum 6 characters</small>
                            </div>

                            <div class="form-group">
                                <label>Confirm New Password <span class="text-danger">*</span></label>
                                <input type="password" 
                                       name="new_password_confirmation" 
                                       class="form-control"
                                       required>
                            </div>

                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-key"></i> Change Password
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Account Info --}}
                <div class="card bg-light">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-info-circle"></i> Account Info</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>User Level:</strong> <span class="badge badge-info">{{ ucfirst($user->userlevel) }}</span></p>
                        <p><strong>Total Bookings:</strong> <span class="badge badge-secondary">{{ $user->bookings->count() }}</span></p>
                        <p><strong>Member Since:</strong><br>{{ $user->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection