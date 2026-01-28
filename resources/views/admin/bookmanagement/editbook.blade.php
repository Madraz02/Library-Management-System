@extends('layouts.admin')

@section('title', 'Edit Book')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Book</h2>
    <a href="{{ route('admin.books') }}" class="btn btn-secondary">Back to Book List</a>
</div>

<div class="card">
    <div class="card-body">
        <form id="updateBookForm" action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- No need for @method('PUT') because we're using POST for update -->
            <input type="hidden" name="book_id" value="{{ $book->id }}">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Book Picture</label>
                    <input type="file" class="form-control" name="image">
                    @if($book->image)
                        <img src="{{ asset('images/books/' . $book->image) }}" alt="Book Image" width="100" height="auto">
                    @endif
                    @error('image')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Book Title</label>
                    <input type="text" class="form-control" name="book_name" value="{{ $book->title }}" required>
                    @error('book_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Author</label>
                    <input type="text" class="form-control" name="author_name" value="{{ $book->author }}" required>
                    @error('author_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">ISBN</label>
                    <input type="text" class="form-control" name="isbn" value="{{ $book->isbn }}" required> 
                    <!-- Changed 'Isbn' to 'isbn' -->
                    @error('isbn')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Genre</label>
                    <input type="text" class="form-control" name="genre" value="{{ $book->genre }}" required>
                    @error('genre')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Quantity</label>
                    <input type="number" class="form-control" name="quantity" value="{{ $book->quantity }}" required>
                    @error('quantity')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Synopsis</label>
                <textarea class="form-control" name="description" rows="4" required>{{ $book->synopsis }}</textarea>
                @error('description')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmUpdateModal">Update Book</button>
        </form>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="confirmUpdateModal" tabindex="-1" aria-labelledby="confirmUpdateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmUpdateModalLabel">Confirm Update</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to update this book?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="document.getElementById('updateBookForm').submit();">Confirm</button>
            </div>
        </div>
    </div>
</div>
@endsection
