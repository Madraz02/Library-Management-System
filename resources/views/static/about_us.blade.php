@extends('layouts.user')

@section('title', 'About Us')

@section('content')
<section class="about-us">
    <div class="about-container">
        <!-- Left Content -->
        <div class="left-content">
            <div class="image-grid">
                <img src="https://bibliolifestyle.com/wp-content/uploads/2022/02/10-Reasons-Why-Libraries-Are-Important.jpeg" alt="Library 1" class="image-item">
                <img src="https://img.freepik.com/premium-photo/image-is-long-narrow-room-with-wooden-shelves-both-sides-shelves-are-filled-with-books_1209158-40214.jpg" alt="Library 2" class="image-item">
            </div>
            <div class="ratings">
                <h4>Our Ratings</h4>
                <div class="rating-stats">
                    <div class="rating-bar">
                        <span class="stars">⭐⭐⭐⭐⭐</span>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: 75%"></div>
                        </div>
                        <span class="percentage">75%</span>
                    </div>
                    <div class="rating-bar">
                        <span class="stars">⭐⭐⭐⭐</span>
                        <div class="progress">
                            <div class="progress-bar bg-info" style="width: 20%"></div>
                        </div>
                        <span class="percentage">20%</span>
                    </div>
                    <div class="rating-bar">
                        <span class="stars">⭐⭐⭐</span>
                        <div class="progress">
                            <div class="progress-bar bg-warning" style="width: 5%"></div>
                        </div>
                        <span class="percentage">5%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Content -->
        <div class="right-content">
            <div class="stats">
                <div class="stat-card">
                    <h2>1,000+</h2>
                    <p>Monthly Visitors</p>
                </div>
                <div class="stat-card">
                    <h2>5,000+</h2>
                    <p>Books Available</p>
                </div>
                <div class="stat-card">
                    <h2>98%</h2>
                    <p>Happy Readers</p>
                </div>
            </div>
            <div class="about-text">
                <h4>A BIT ABOUT US</h4>
                <h1>Your Gateway to Knowledge</h1>
                <p>Established in 2020, our library has been a cornerstone of learning and culture in Melaka. Over the years, we have grown from a small collection of books to a modern hub of digital and physical resources.</p>
                <p>Our mission is to inspire lifelong learning, advance knowledge, and strengthen our community through:</p>
                <ul>
                    <li>Extensive collection of books and digital resources</li>
                    <li>Modern facilities and comfortable reading spaces</li>
                    <li>Knowledgeable and friendly staff</li>
                    <li>Regular educational programs and events</li>
                </ul>
                <a href="#" class="explore-btn">Explore More</a>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    .about-us {
        padding: 2rem;
        background-color: #fff;
    }

    .about-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        gap: 3rem;
    }

    .left-content {
        flex: 1;
    }

    .image-grid {
        display: grid;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .image-item {
        width: 100%;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .image-item:hover {
        transform: scale(1.02);
    }

    .ratings {
        background-color: #f8f9fa;
        padding: 1.5rem;
        border-radius: 10px;
    }

    .rating-stats {
        margin-top: 1rem;
    }

    .rating-bar {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 0.5rem;
    }

    .progress {
        flex: 1;
        height: 8px;
    }

    .right-content {
        flex: 1;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background-color: #f8f9fa;
        padding: 1.5rem;
        border-radius: 10px;
        text-align: center;
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-card h2 {
        color: #007bff;
        margin-bottom: 0.5rem;
    }

    .about-text {
        background-color: #fff;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .about-text h4 {
        color: #007bff;
        margin-bottom: 1rem;
    }

    .about-text h1 {
        margin-bottom: 1.5rem;
        font-size: 2.5rem;
    }

    .about-text ul {
        margin: 1rem 0;
        padding-left: 1.5rem;
    }

    .about-text li {
        margin-bottom: 0.5rem;
        color: #666;
    }

    .explore-btn {
        display: inline-block;
        padding: 0.8rem 2rem;
        background-color: #007bff;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        margin-top: 1.5rem;
        transition: background-color 0.3s ease;
    }

    .explore-btn:hover {
        background-color: #0056b3;
    }

    @media (max-width: 768px) {
        .about-container {
            flex-direction: column;
        }

        .stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .about-text h1 {
            font-size: 2rem;
        }
    }

    @media (max-width: 480px) {
        .stats {
            grid-template-columns: 1fr;
        }

        .about-text h1 {
            font-size: 1.5rem;
        }
    }
</style>
@endpush
@endsection
