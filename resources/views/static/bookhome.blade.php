@extends('layouts.user')

@section('title', 'Library Books')

@section('content')
    <!-- Hero Section with Search -->
    <div class="hero-section">
        <div class="hero-content">
            <h1>Read Your Favourite Books</h1>
            <div class="search-container">
                <form action="{{ route('books') }}" method="GET">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search book titles, authors, genres..." />
                    <button class="btn btn-primary" type="submit">Search</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="books-container">
            @if($books->isEmpty())
                <p>No books found based on your search criteria.</p>
            @else
                @foreach($books as $book)
                    <div class="book-card">
                        <img src="{{ asset('images/books/' . $book->image) }}" alt="{{ $book->title }}">
                        <h3>{{ $book->title }}</h3>
                        <p class="author">Author: {{ $book->author }}</p>
                        <p class="rating">⭐ {{ $book->rating ?? 'N/A' }}</p>
                        <div class="details">
                            <p>Description: {{ Str::limit($book->synopsis, 150) }}...</p>
                        </div>
                        <!-- Commented out the "More" button -->
                        <!-- <a href="#" class="more">More</a> -->
                        <a href="{{ route('book.detail', $book->id) }}" class="rent">Rent</a>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
@endpush
