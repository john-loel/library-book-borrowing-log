<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with('book');

        // Search by book title, borrower name, or borrower ID
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('borrower_name', 'like', "%{$search}%")
                  ->orWhere('borrower_id_number', 'like', "%{$search}%")
                  ->orWhereHas('book', function ($bookQuery) use ($search) {
                      $bookQuery->where('title', 'like', "%{$search}%");
                  });
            });
        }

        // Filter records by borrowing status
        if ($request->status === 'returned') {
            $query->whereNotNull('returned_at');
        } elseif ($request->status === 'overdue') {
            $query->whereNull('returned_at')
                  ->whereDate('due_date', '<', today());
        } elseif ($request->status === 'borrowed') {
            $query->whereNull('returned_at')
                  ->whereDate('due_date', '>=', today());
        }

        $borrowings = $query->latest()->get();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $books = Book::where('copies_available', '>', 0)->get();

        return view('borrowings.create', compact('books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_id_number' => 'required|string|max:255',
            'due_date' => 'required|date|after:today',
        ]);

        $borrowing = DB::transaction(function () use ($validated) {
            $book = Book::whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->copies_available < 1) {
                return null;
            }

            $book->decrement('copies_available');

            return Borrowing::create([
                ...$validated,
                'borrowed_at' => now()->toDateString(),
            ]);
        });

        if (!$borrowing) {
            return back()->withInput()
                ->withErrors([
                    'book_id' => 'This book has no available copies.'
                ]);
        }

        return redirect()->route('borrowings.index')
            ->with('success', 'Book borrowed successfully!');
    }

    public function returnBook(Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing) {
            $borrowing = Borrowing::whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($borrowing->returned_at !== null) {
                return;
            }

            $borrowing->update([
                'returned_at' => now()->toDateString(),
            ]);

            Book::whereKey($borrowing->book_id)
                ->increment('copies_available');
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Book returned successfully!');
    }
}