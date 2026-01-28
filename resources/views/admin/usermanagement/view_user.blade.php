@extends('layouts.admin')

@section('title', 'View User')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">User Details</h2>
    <a href="{{ route('admin.users') }}" class="btn btn-primary">
        <i class="bi bi-arrow-left me-2"></i>Back to Users
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">User Information</h5>
    </div>
    <div class="card-body">
        <div class="row mb-4 align-items-center">
            <div class="col-md-3 text-center">
                <img src="{{ $user->photo ? asset('images/user/' . $user->photo) : asset('images/user/default-user.png') }}" 
                     alt="User Photo" class="rounded-circle img-thumbnail shadow" 
                     style="width: 200px; height: 200px; object-fit: cover; border: 5px solid #ddd;">
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Full Name:</label>
                        <p class="form-control-plaintext">{{ $user->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email Address:</label>
                        <p class="form-control-plaintext">{{ $user->email }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone Number:</label>
                        @if ($user->phone == null)
                            <p class="form-control-plaintext text-danger">No phone number provided</p>
                        
                        @endif
                        <p class="form-control-plaintext">{{ $user->phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">User Role:</label>
                        <p class="form-control-plaintext">
                            @if ($user->role == 'admin')
                                <span class="badge bg-success px-3 py-2">{{ ucfirst($user->role) }}</span>
                            @endif
                            @if ($user->role == 'user')
                                <span class="badge bg-primary px-3 py-2">{{ ucfirst($user->role) }}</span>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Address</label>
                        @if ($user->address == null)
                            <p class="form-control-plaintext text-danger">No address provided</p>
                        @endif
                        <p class="form-control-plaintext">{{ $user->address }}</p>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection
