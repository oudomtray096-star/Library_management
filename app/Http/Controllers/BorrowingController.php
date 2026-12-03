<?php

namespace App\Http\Controllers;



use App\Models\Borrowing;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    // 1. Display all borrowing records
    public function index()
    {
        $borrowings = Borrowing::with(['book', 'member'])->get();

        return view('borrowings.index', compact('borrowings'));
    }

    // 2. Show the borrowing form
    public function create()
    {
        return view('borrowings.create');
    }

    // 3. Save a new borrowing record
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:borrow_date',
            'return_date' => 'nullable|date|after_or_equal:borrow_date',
            'status' => 'required|in:borrowed,returned',
        ]);

        Borrowing::create($validated);

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Borrowing created successfully!');
    }

    // 4. Display one borrowing record
    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['book', 'member']);

        return view('borrowings.show', compact('borrowing'));
    }

    // 5. Show the edit form
    public function edit(Borrowing $borrowing)
    {
        return view('borrowings.edit', compact('borrowing'));
    }

    // 6. Update an existing borrowing record
    public function update(Request $request, Borrowing $borrowing)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:borrow_date',
            'return_date' => 'nullable|date|after_or_equal:borrow_date',
            'status' => 'required|in:borrowed,returned',
        ]);

        $borrowing->update($validated);

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Borrowing updated successfully!');
    }

    // 7. Delete a borrowing record
    public function destroy(Borrowing $borrowing)
    {
        $borrowing->delete();

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Borrowing deleted successfully!');
    }
}

