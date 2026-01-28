@extends('layouts.user')

@section('title', 'Library Homepage')

@section('content')
    <!-- Hero Section with Search -->
    <div class="hero-section text-center py-5">
        <div class="hero-content">
            <h1>Read Your Favourite Books</h1>
            <div class="search-container mt-4">
                <input type="text" class="form-control w-75 mx-auto" placeholder="Search book titles, authors, publishers...">
            </div>
        </div>
    </div>

    <!-- Featured Book Section (Carousel for Newest Books) -->
    <div class="container mt-5">
        <h2 class="text-center mb-4">Newly Added Books</h2>
        <div id="featuredBookCarousel" class="carousel slide" data-bs-ride="carousel">
            <!-- Carousel Indicators -->
            <div class="carousel-indicators">
                @foreach ($newestBooks as $index => $book)
                    <button type="button" data-bs-target="#featuredBookCarousel" data-bs-slide-to="{{ $index }}" class="@if ($index == 0) active @endif" aria-current="@if ($index == 0) true @endif" aria-label="Slide {{ $index + 1 }}"></button>
                @endforeach
            </div>
            <div class="carousel-inner">
                @foreach ($newestBooks as $index => $book)
                    <div class="carousel-item @if ($index == 0) active @endif">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                            <!-- Book Info Section -->
                            <div class="book-info text-center text-md-left mb-3 mb-md-0 col-lg-6">
                                <h3>{{ $book->title }}</h3>
                                <p><strong>Genre:</strong> {{ $book->genre }}</p>
                                <p><strong>Author:</strong> {{ $book->author }}</p>
                                <p><strong>Description:</strong> {{ Str::limit($book->synopsis, 150) }}</p>
                                <p><strong>Status:</strong> {{ ucfirst($book->status) }}</p>
                                <p><strong>Quantity:</strong> {{ $book->quantity }}</p>
                                <div class="buttons mt-3">
                                    <!-- Borrow Now Button with animation -->
                                    <a href="{{ route('book.detail', $book->id) }}" class="btn btn-primary animated-button">Borrow Now</a>
                                </div>
                            </div>
                            <!-- Book Image Section -->
                            <div class="book-image mt-4 mt-md-0 col-lg-6">
                                <img src="{{ asset('images/books/' . $book->image) }}" alt="{{ $book->title }}" class="img-fluid rounded shadow" style="max-height: 250px; object-fit: contain;">
                            </div>
                        </div>
                        <!-- Carousel Caption -->
                        <div class="carousel-caption d-none d-md-block">
                            <h5>{{ $book->title }}</h5>
                            <p>{{ Str::limit($book->synopsis, 100) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#featuredBookCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#featuredBookCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>

    <!-- Best Books Section -->
    <div class="best-books mt-5">
        <h2 class="text-center mb-4">Best Authors' Books</h2>
        <div class="container">
            <div class="row justify-content-center">
                @foreach ($bestBooks as $book)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <!-- Wrap the entire card in a link -->
                        <a href="{{ route('book.detail', $book->id) }}" class="book-card text-center">
                            <div class="book-image-container">
                                <img src="{{ asset('images/books/' . $book->image) }}" alt="{{ $book->title }}" class="img-fluid rounded shadow book-image" style="max-height: 300px; object-fit: contain;">
                            </div>
                            <p class="mt-2">{{ $book->title }}</p>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

{{-- @push('styles')
<style>
    /* Hero section adjustments */
    .hero-section {
        background: #f8f9fa;
        border-bottom: 1px solid #ddd;
    }

    .search-container input {
        font-size: 1.2rem;
        padding: 15px;
        width: 80%;
        max-width: 500px;
    }

    .hero-content h1 {
        font-size: 2.5rem;
        font-weight: bold;
    }

    /* Carousel adjustments */
    .carousel-inner img, .book-card img {
        object-fit: cover;
        height: 250px;
        width: 100%;
    }

    .carousel-inner .carousel-item {
        transition: transform 0.5s ease;
    }

    .carousel-control-prev-icon, .carousel-control-next-icon {
        background-color: #007bff;
    }

    /* Best Books Section */
    .best-books .book-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 350px;
        text-align: center;
        transition: transform 0.3s ease;
    }

    .best-books .book-image-container {
        flex-grow: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        max-height: 250px;
        overflow: hidden;
    }

    .best-books .book-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .best-books p {
        font-weight: bold;
        margin-top: 10px;
        font-size: 16px;
    }

    .book-card:hover {
        transform: scale(1.05);
    }

    /* Animated button on hover */
    .animated-button {
        padding: 12px 30px;
        background-color: #007bff;
        color: #fff;
        font-weight: bold;
        text-transform: uppercase;
        border-radius: 25px;
        border: 2px solid #007bff;
        transition: 0.3s;
    }

    .animated-button:hover {
        background-color: #fff;
        color: #007bff;
        transform: translateY(-5px);
    }

    .animated-button:active {
        transform: translateY(0);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .hero-content h1 {
            font-size: 2rem;
        }

        .search-container input {
            width: 90%;
        }

        .carousel-inner .carousel-item {
            flex-direction: column;
        }

        .carousel-item .book-info {
            margin-bottom: 20px;
        }
    }
</style>
@endpush --}}
