
@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="fw-bold mb-0">Book Details</h4>

        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="card-body">
        <h3 class="fw-bold">{{ $book->title }}</h3>
        <p class="text-muted">By {{ $book->author }}</p>

        <hr>

        <div class="row g-3">
            <div class="col-md-6">
                <strong>ISBN:</strong>
                <p>{{ $book->isbn }}</p>
            </div>

            <div class="col-md-6">
                <strong>Category:</strong>
                <p>{{ $book->category }}</p>
            </div>

            <div class="col-md-6">
                <strong>Publication Year:</strong>
                <p>{{ $book->year }}</p>
            </div>

            <div class="col-md-6">
                <strong>Available Copies:</strong>
                <p>{{ $book->copies }}</p>
            </div>
        </div>

        <a href="{{ route('books.edit', $book->id) }}"
           class="btn btn-rupp">
            <i class="bi bi-pencil-square"></i> Edit Book
        </a>
    </div>
</div>
@endsection
