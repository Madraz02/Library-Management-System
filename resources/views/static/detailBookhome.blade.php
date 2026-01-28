@extends('layouts.user')

@section('title', 'Book Details')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Book Info Section -->
        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <div class="text-center">
                    <img src="{{ asset('images/books/' . $book->image) }}" alt="{{ $book->title }}" class="img-fluid rounded shadow" style="max-height: 300px;">
                </div>
                <div class="mt-4">
                    <h1 class="fw-bold">{{ $book->title }}</h1>
                    <h4 class="text-muted">Quantity<p class="text-muted">{{ $book->quantity }}</p></h4>
                    <p class="text-secondary">
                        <i class="bi bi-person-circle"></i> <strong>Author:</strong> {{ $book->author }}
                    </p>
                    <div class="rating-section">
                        <div class="stars text-warning">⭐⭐⭐⭐⭐</div>
                        <span class="rating-count text-muted">({{ $book->rating ?? 'N/A' }} / 5 from 2.3k reviews)</span>
                    </div>
                    <div class="tags my-3">
                        <span class="badge bg-primary">{{ $book->genre }}</span>
                    </div>
                    <div class="description">
                        <h5 class="fw-bold">Description</h5>
                        <p class="text-muted">{{ $book->synopsis }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Borrow Form Section -->
        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <h2 class="text-center fw-bold mb-3">Book Borrowing Form</h2>
                <p class="text-muted text-center mb-4">Please fill in the details to borrow this book</p>
                
                <!-- Display Success Message -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('book.borrow', $book->id) }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="full_name" value="{{ old('full_name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact</label>
                            <input type="text" class="form-control" name="contact" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <select class="form-select" name="location" required>
                                <option selected>Jasin Library</option>
                                <option>Melaka Library</option>
                                <option>KL Central Library</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pickup Date</label>
                            <input type="date" class="form-control" name="pickup_date" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Return Date</label>
                            <input type="date" class="form-control" name="return_date" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Reason for Borrowing</label>
                            <textarea class="form-control" rows="3" name="reason" required></textarea>
                        </div>
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-primary w-100">Submit Borrowing Request</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
