@extends('layouts.admin')

@section('title', 'Edit User Profile')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>User Profile</h2>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-2 text-center">
                <img src="{{}}" alt="User Picture" 
                     class="rounded-circle img-thumbnail mb-2" style="width: 150px; height: 150px;">
                <button class="btn btn-sm btn-outline-primary">Change Photo</button>
            </div>
            <div class="col-md-10">
                <div class="mb-3">
                    <p class="text-muted mb-1">
                        <i class="bi bi-geo-alt me-2"></i>
                        123 Library Street, Booktown
                    </p>
                </div>
                
                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h6 class="card-title">Borrowed Books</h6>
                                <h3 class="mb-0">5</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h6 class="card-title">Overdue Books</h6>
                                <h3 class="mb-0">2</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <h6 class="card-title">Current Fine</h6>
                                <h3 class="mb-0">$15</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <form>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">User ID</label>
                    <input type="text" class="form-control" value="U001" readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" value="JohnDoe">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" value="+1234567890">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Latest Book Borrowed</label>
                    <input type="text" class="form-control" value="Harry Potter" readonly>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Borrow Date</label>
                    <input type="date" class="form-control" value="2025-01-15" readonly>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Due Date</label>
                    <input type="date" class="form-control" value="2025-01-22" readonly>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Last Visit</label>
                    <input type="date" class="form-control" value="2025-01-18" readonly>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-secondary" onclick="history.back()">
                    <i class="bi bi-arrow-left me-2"></i>Back
                </button>
                <div>
                    <button type="submit" class="btn btn-success me-2">
                        <i class="bi bi-check-lg me-2"></i>Save Changes
                    </button>
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteUserModal">
                        <i class="bi bi-trash me-2"></i>Delete User
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this user? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger">Delete User</button>
            </div>
        </div>
    </div>
</div>
@endsection
