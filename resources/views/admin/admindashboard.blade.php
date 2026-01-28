@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')

<!-- Main Content -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Welcome, Admin!</h1>
        <p class="text-muted">{{ date('F d, Y | h:i A') }}</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-5">
    <!-- Returned Books Card -->
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <h5 class="card-title">Returned Books</h5>
                <h2 class="mb-0">{{ $returnedBooks ?? 0 }}</h2>
            </div>
        </div>
    </div>

    <!-- Borrowed Books Card -->
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Borrowed Books</h5>
                <h2 class="mb-0">{{ $borrowedBooks ?? 0 }}</h2>
            </div>
        </div>
    </div>

    <!-- Overdue Books Card -->
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Overdue Books</h5>
                <h2 class="mb-0">{{ $overdueBooks ?? 0 }}</h2>
            </div>
        </div>
    </div>

    <!-- New Members Card -->
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">New Members</h5>
                <h2 class="mb-0">{{ $newMembers ?? 0 }}</h2>
            </div>
        </div>
    </div>

    <!-- Total Visitors Card -->
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Total Visitors</h5>
                <h2 class="mb-0">{{ $totalVisitors ?? 0 }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- User List -->
<div class="card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Recent Users</h5>
        <a href="{{ route('admin.users') }}" class="btn btn-primary btn-sm">View All</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Username</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($userList))
                        @foreach($userList as $user)
                        <tr>
                            <td>{{ $user['user_id'] }}</td>
                            <td>{{ $user['username'] }}</td>
                            <td>{{ $user['email'] }}</td>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Book List -->
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Recent Books</h5>
        <a href="{{ route('admin.books') }}" class="btn btn-primary btn-sm">View All</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Book ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Genre</th>
                        <th>ISBN</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($bookList))
                        @foreach($bookList as $book)
                        <tr>
                            <td>{{ $book['book_id'] }}</td>
                            <td>{{ $book['title'] }}</td>
                            <td>{{ $book['author'] }}</td>
                            <td>{{ $book['genre'] }}</td>
                            <td>{{ $book['isbn'] }}</td>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
