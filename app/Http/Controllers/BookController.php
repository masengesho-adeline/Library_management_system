<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                    ->orWhere('author', 'like', "%{$request->search}%")
                    ->orWhere('isbn', 'like', "%{$request->search}%");
            });
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $books = $query->latest()->paginate(12);
        $categories = Category::active()->get();

        return view('books.index', compact('books', 'categories'));
    }

    public function show(Book $book)
    {
        $book->load(['category', 'reviews.user', 'activeBorrows.user']);
        $relatedBooks = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->where('available_quantity', '>', 0)
            ->take(4)
            ->get();

        return view('books.show', compact('book', 'relatedBooks'));
    }

    public function create()
    {
        $categories = Category::active()->get();

        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:20|unique:books',
            'publisher' => 'nullable|string|max:255',
            'published_year' => 'nullable|integer|min:1800|max:'.date('Y'),
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'quantity' => 'required|integer|min:1',
            'location' => 'nullable|string|max:100',
            'language' => 'nullable|string|max:50',
            'pages' => 'nullable|integer|min:1',
        ]);

        $validated['available_quantity'] = $validated['quantity'];

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('books/covers', 'public');
        }

        $book = Book::create($validated);
        ActivityLog::log('book_created', "Book '{$book->title}' was added", $book);

        return redirect()->route('books.show', $book)->with('success', 'Book added successfully.');
    }

    public function edit(Book $book)
    {
        $categories = Category::active()->get();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:20|unique:books,isbn,'.$book->id,
            'publisher' => 'nullable|string|max:255',
            'published_year' => 'nullable|integer|min:1800|max:'.date('Y'),
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'quantity' => 'required|integer|min:'.($book->quantity - $book->available_quantity),
            'location' => 'nullable|string|max:100',
            'language' => 'nullable|string|max:50',
            'pages' => 'nullable|integer|min:1',
            'status' => 'required|in:available,damaged,lost,discarded',
        ]);

        $diff = $validated['quantity'] - ($book->quantity - $book->available_quantity);
        $validated['available_quantity'] = max(0, $diff);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('books/covers', 'public');
        }

        $book->update($validated);
        ActivityLog::log('book_updated', "Book '{$book->title}' was updated", $book);

        return redirect()->route('books.show', $book)->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        ActivityLog::log('book_deleted', "Book '{$book->title}' was deleted", $book);
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}
