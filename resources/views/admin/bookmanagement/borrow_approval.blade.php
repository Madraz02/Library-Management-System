@extends('layouts.admin')

@section('title', 'Borrow Approvals')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Borrow Approvals</h2>
    <div>
        <button class="btn btn-outline-primary">
            <i class="bi bi-filter me-2"></i>Filter
        </button>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>User ID</th>
                        <th>Username</th>
                        <th>Book ID</th>
                        <th>Book Title</th>
                        <th>Genre</th>
                        <th>Request Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>101</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="https://via.placeholder.com/32" class="rounded-circle me-2" alt="User">
                                JohnDoe
                            </div>
                        </td>
                        <td>BK001</td>
                        <td>The Great Gatsby</td>
                        <td><span class="badge bg-info">Fiction</span></td>
                        <td>2024-03-15</td>
                        <td>
                            <button class="btn btn-sm btn-success me-1" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" title="Reject">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>102</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="https://via.placeholder.com/32" class="rounded-circle me-2" alt="User">
                                JaneSmith
                            </div>
                        </td>
                        <td>BK002</td>
                        <td>To Kill a Mockingbird</td>
                        <td><span class="badge bg-warning">Drama</span></td>
                        <td>2024-03-15</td>
                        <td>
                            <button class="btn btn-sm btn-success me-1" title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" title="Reject">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted">
                Showing 1 to 2 of 2 entries
            </div>
            <nav aria-label="Page navigation">
                <ul class="pagination mb-0">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">Previous</a>
                    </li>
                    <li class="page-item active">
                        <a class="page-link" href="#">1</a>
                    </li>
                    <li class="page-item disabled">
                        <a class="page-link" href="#">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
@endsection
