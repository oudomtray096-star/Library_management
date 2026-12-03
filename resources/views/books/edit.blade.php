
@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <h4 class="fw-bold mb-0">Edit Book</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">ISBN</label>
                <input type="text" name="isbn"
                       value="{{ old('isbn', $book->isbn) }}"
                       class="form-control">
                @error('isbn')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Book Title</label>
                <input type="text" name="title"
                       value="{{ old('title', $book->title) }}"
                       class="form-control">
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Author</label>
                <input type="text" name="author"
                       value="{{ old('author', $book->author) }}"
                       class="form-control">
                @error('author')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select">
                    @foreach($categories as $category)
                        <option value="{{ $category }}"
                            {{ old('category', $book->category) == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
                @error('category')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Year</label>
                <input type="number" name="year"
                       value="{{ old('year', $book->year) }}"
                       class="form-control">
                @error('year')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Copies</label>
                <input type="number" name="copies"
                       value="{{ old('copies', $book->copies) }}"
                       class="form-control">
                @error('copies')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="btn btn-rupp">
                <i class="bi bi-check-circle"></i> Update Book
            </button>

            <a href="{{ route('books.index') }}"
               class="btn btn-outline-secondary">
                Cancel
            </a>
        </form>
    </div>
</div>
@endsection
