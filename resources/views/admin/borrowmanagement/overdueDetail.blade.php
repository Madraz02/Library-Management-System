@extends('layouts.admin')

@section('title', 'Overdue Book Details')

@section('content')
<div class="card">
    <div class="card-body">
        <h3>Overdue Book Details</h3>

        <p><strong>Book Title:</strong> {{ $borrowRequest->book->title }}</p>
        <p><strong>User Name:</strong> {{ $borrowRequest->user->name }}</p>
        <p><strong>Borrow Date:</strong> {{ $borrowRequest->pickup_date }}</p>
        <p><strong>Due Date:</strong> {{ $borrowRequest->return_date }}</p>
        <p><strong>Status:</strong> {{ ucfirst($borrowRequest->status) }}</p>

        @if ($overdueCharge > 0)
            <p><strong>Overdue Charge:</strong> ${{ $overdueCharge }} ({{ $overdueCharge / 5 }} days overdue)</p>
        @else
            <p><strong>No overdue charge (on time or already returned).</strong></p>
        @endif

        <a href="{{ route('admin.borrows') }}" class="btn btn-primary">Back to Borrow Requests</a>
    </div>
</div>
@endsection