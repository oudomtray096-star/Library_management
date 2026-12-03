@extends('layouts.app')

@section('content')
    <!-- Flash Success Alert Banner -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Page Header with Total Count Badge -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">
            Books <span class="badge bg-secondary fs-6 align-middle">{{ $totalBooks }}</span>
        </h3>
        <a href="{{ route('books.create') }}" class="btn btn-rupp">
            + New book
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <!-- Search & Category Filter Form -->
            <form method="GET" action="{{ route('books.index') }}" class="row g-2 mb-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-control border-start-0" placeholder="Search by title or author">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">All categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                {{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-rupp flex-grow-1">Filter</button>
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary flex-grow-1">Reset</a>
                </div>
            </form>

            <!-- Books Table -->
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ISBN</th>
                            <th>Title / Author</th>
                            <th>Category</th>
                            <th>Year</th>
                            <th>Copies</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $book)
                            <tr>
                                <td class="text-muted">{{ $book->isbn }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $book->title }}</div>
                                    <small class="text-muted">{{ $book->author }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $book->category }}</span>
                                </td>
                                <td>{{ $book->year }}</td>
                                <td>
                                    <!-- Green badge if copies > 0, Red badge if 0 -->
                                    @if ($book->copies > 0)
                                        <span class="badge bg-success">{{ $book->copies }}
                                            {{ Str::plural('copy', $book->copies) }}</span>
                                    @else
                                        <span class="badge bg-danger">No copies</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <!-- View Book -->
                                    <a href="{{ route('books.show', ['book' => $book->id]) }}"
                                        class="btn btn-sm btn-outline-primary" title="View Book">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <!-- Edit Book -->
                                    <a href="{{ route('books.edit', ['book' => $book->id]) }}"
                                        class="btn btn-sm btn-outline-secondary" title="Edit Book">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- Delete Book -->
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                        data-bs-target="#deleteBookModal" data-book-title="{{ $book->title }}"
                                        data-action="{{ route('books.destroy', ['book' => $book->id]) }}"
                                        title="Delete Book">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No books found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination Footer -->
        @if ($books->hasPages())
            <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Showing <strong>{{ $books->firstItem() }}</strong> to <strong>{{ $books->lastItem() }}</strong> of
                    <strong>{{ $books->total() }}</strong> results
                </small>
                <div>
                    {{ $books->onEachSide(1)->links() }}
                </div>
            </div>
        @endif
    </div>

    <!-- Shared Delete Confirmation Modal -->
    <div class="modal fade" id="deleteBookModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="deleteBookForm" class="modal-content">
                @csrf
                @method('DELETE')
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-exclamation-triangle text-danger me-2"></i>Delete book
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-muted">
                    Delete <strong class="text-dark" id="deleteBookTitle"></strong>? Its borrowings are deleted too. This
                    cannot be undone.
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i> Delete</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Populate modal title and form action dynamically when trash icon is clicked -->
    <script>
        document.getElementById('deleteBookModal').addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            document.getElementById('deleteBookTitle').textContent = button.getAttribute('data-book-title');
            document.getElementById('deleteBookForm').setAttribute('action', button.getAttribute('data-action'));
        });
    </script>
@endsection
