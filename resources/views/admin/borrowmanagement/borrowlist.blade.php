@extends('layouts.admin')

@section('title', 'Borrow Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Borrow Management</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newBorrowModal">
        <i class="bi bi-plus-lg me-2"></i>New Borrow
    </button>
</div>

<div class="card">
    <div class="card-body">
        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-md-3">
                <form method="GET" action="{{ route('admin.borrows') }}">
                    <select class="form-select" name="status" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                        <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </form>
            </div>
            <div class="col-md-3">
                <form method="GET" action="{{ route('admin.borrows') }}">
                    <input type="date" class="form-control" name="date" value="{{ request('date') }}" onchange="this.form.submit()">
                </form>
            </div>
            <div class="col-md-6">
                <form method="GET" action="{{ route('admin.borrows') }}">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" placeholder="Search by book or user..." value="{{ request('search') }}" oninput="this.form.submit()">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Borrow ID</th>
                        <th>Book Title</th>
                        <th>User</th>
                        <th>Borrow Date</th>
                        <th>Due Date</th>
                        <th>Reason</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Actions</th>
                        <th>Generate Report</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($borrowRequests as $request)
                        <tr>
                            <td>#{{ $request->id }}</td>
                            <td>{{ $request->book->title }}</td>
                            <td>{{ $request->user->name }}</td>
                            <td>{{ $request->pickup_date }}</td>
                            <td>{{ $request->return_date }}</td>
                            {{-- <td>{{ $request->book->quantity }}</td> --}}
                            <td>{{ $request->reason }}</td>
                            <td>{{ $request->location }}</td>
                            <td>
                                <!-- Status Badge with custom color based on status -->
                                <span class="badge
                                    @if($request->status == 'pending') bg-warning text-dark @endif
                                    @if($request->status == 'approved') bg-success text-white @endif
                                    @if($request->status == 'borrowed') bg-primary text-white @endif
                                    @if($request->status == 'returned') bg-secondary text-white @endif
                                    @if($request->status == 'rejected') bg-danger text-white @endif
                                    @if($request->status == 'overdue') bg-danger text-white @endif">
                                    {{ ucfirst($request->status) }}
                                </span>
                            </td>
                            <td>
                                <!-- Approve Button -->
                                @if ($request->status == 'pending')
                                    <form action="{{ route('admin.borrows.update', ['id' => $request->id, 'status' => 'approved']) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-success me-1">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.borrows.update', ['id' => $request->id, 'status' => 'rejected']) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                    </form>
                                @elseif ($request->status == 'approved')
                                    <!-- Borrowed Button -->
                                    <form action="{{ route('admin.borrows.update', ['id' => $request->id, 'status' => 'borrowed']) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-primary">Mark as Borrowed</button>
                                    </form>
                                @elseif ($request->status == 'borrowed')
                                    <!-- Return Button -->
                                    <form action="{{ route('admin.borrows.return', ['id' => $request->id]) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-warning">Return Book</button>
                                    </form>
                                @elseif ($request->status == 'returned')
                                    <!-- Re-approve Button (Optional: to approve again after return) -->
                                    <form action="{{ route('admin.borrows.update', ['id' => $request->id, 'status' => 'approved']) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-success">Re-Approve</button>
                                    </form>
                                @endif

                                <!-- View Overdue Details Button -->
                                @if ($request->status == 'overdue')
                                    <a href="{{ route('admin.borrow.overdueDetail', ['id' => $request->id]) }}" class="btn btn-sm btn-info">
                                        View Overdue Details
                                    </a>
                                @endif
                            </td>
                            <td>
                                <!-- Generate Report Button -->
                                <a href="{{ route('admin.generateReport', ['id' => $request->id]) }}" class="btn btn-sm btn-secondary">Generate Report</a>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item @if($borrowRequests->onFirstPage()) disabled @endif">
                    <a class="page-link" href="{{ $borrowRequests->previousPageUrl() }}" tabindex="-1">Previous</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">{{ $borrowRequests->currentPage() }}</a></li>
                <li class="page-item @if($borrowRequests->hasMorePages()) "" @endif">
                    <a class="page-link" href="{{ $borrowRequests->nextPageUrl() }}">Next</a>
                </li>
            </ul>
        </nav>
    </div>
</div>

<!-- New Borrow Modal -->
<div class="modal fade" id="newBorrowModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New Borrow</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.borrows.create') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Select Book</label>
                        <select class="form-select" name="book_id" required>
                            <option value="">Choose a book...</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}">{{ $book->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Select User</label>
                        <select class="form-select" name="user_id" required>
                            <option value="">Choose a user...</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Borrow Date</label>
                        <input type="date" class="form-control" name="pickup_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" class="form-control" name="return_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason for Borrowing</label>
                        <textarea class="form-control" name="reason" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <select class="form-select" name="location" required>
                            <option value="Jasin Library">Jasin Library</option>
                            <option value="Melaka Library">Melaka Library</option>
                            <option value="KL Central Library">KL Central Library</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Number</label>
                        <input type="text" class="form-control" name="contact" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Create Borrow</button>
                </form>
                
            </div>
        </div>
    </div>
</div>

<!-- Cancel Borrow Modal -->
<div class="modal fade" id="cancelBorrowModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Borrow</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to cancel this borrow? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, Keep it</button>
                <button type="button" class="btn btn-danger">Yes, Cancel Borrow</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Handle cancel modal
    const cancelModal = document.getElementById('cancelBorrowModal');
    cancelModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const borrowId = button.getAttribute('data-borrow-id');
        // You can use borrowId to handle the cancellation
    });
</script>
@endpush

@endsection