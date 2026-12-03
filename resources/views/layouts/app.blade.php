<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RUPP Library</title>
    <!-- Bootstrap 5 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* Sticky footer layout */
        body { background-color: #f8f9fa; min-height: 100vh; display: flex; flex-direction: column; }
        /* Custom RUPP green theme overrides */
        .navbar-rupp { background-color: #15803d; }
        .btn-rupp { background-color: #15803d; border-color: #15803d; color: #fff; }
        .btn-rupp:hover { background-color: #166534; border-color: #166534; color: #fff; }
        .pagination .page-item.active .page-link { background-color: #15803d; border-color: #15803d; }
        .pagination .page-link { color: #374151; }
    </style>
</head>
<body>
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-rupp">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('books.index') }}">
                <i class="bi bi-book-half me-1"></i> RUPP Library
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
                    <!-- Highlight active nav link based on current route -->
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('books.*') ? 'active fw-semibold' : '' }}" href="{{ route('books.index') }}">Books</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('members.*') ? 'active fw-semibold' : '' }}" href="{{ route('members.index') }}">Members</a></li>
                </ul>
                <a href="{{ route('books.create') }}" class="btn btn-light btn-sm fw-semibold text-dark">
                    + New book
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Page Content -->
    <main class="container my-4 flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-center text-muted small py-3">
        Web & Cloud Technology | Faculty of Engineering, RUPP
    </footer>

    <!-- Bootstrap 5 JS Bundle (required for dismissible alerts and modals) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
