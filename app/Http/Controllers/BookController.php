<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Display all books with search, category filter, and pagination
    public function index(Request $request)
    {
        $query = Book::query();

        // 1. Search by title or author
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // 2. Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // 3. Paginate 10 books per page
        $books = $query->latest()
                       ->paginate(10)
                       ->withQueryString();

        // 4. Count all books
        $totalBooks = Book::count();

        // 5. Available categories
        $categories = [
            'Computer Science',
            'Engineering',
            'Mathematics',
            'Khmer Literature',
            'English'
        ];

        return view('books.index', compact(
            'books',
            'totalBooks',
            'categories'
        ));
    }

    // Show the create book form
    public function create()
    {
        $categories = [
            'Computer Science',
            'Engineering',
            'Mathematics',
            'Khmer Literature',
            'English'
        ];

        return view('books.create', compact('categories'));
    }

    // Save a new book
    public function store(Request $request)
    {
        $validated = $request->validate([
            'isbn'     => 'required|string|unique:books,isbn',
            'category' => 'required|string',
            'title'    => 'required|string|max:255',
            'author'   => 'required|string|max:255',
            'year'     => 'required|integer|between:1900,2026',
            'copies'   => 'required|integer|min:0',
            'shelf'    => 'nullable|string|max:50',
        ], [
            'year.between' => 'Must be 1900 to 2026.',
        ]);

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', "Book \"{$validated['title']}\" created");
    }

    // Display one book
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    // Show the edit form
    public function edit(Book $book)
    {
        $categories = [
            'Computer Science',
            'Engineering',
            'Mathematics',
            'Khmer Literature',
            'English'
        ];

        return view('books.edit', compact('book', 'categories'));
    }

    // Update an existing book
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'isbn'     => 'required|string|unique:books,isbn,' . $book->id,
            'category' => 'required|string',
            'title'    => 'required|string|max:255',
            'author'   => 'required|string|max:255',
            'year'     => 'required|integer|between:1900,2026',
            'copies'   => 'required|integer|min:0',
            'shelf'    => 'nullable|string|max:50',
        ], [
            'year.between' => 'Must be 1900 to 2026.',
        ]);

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', "Book \"{$book->title}\" updated");
    }

    // Delete a book
    public function destroy(Book $book)
    {
        $title = $book->title;

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', "Book \"{$title}\" deleted");
    }
}
