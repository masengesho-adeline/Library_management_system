<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\Fine;
use App\Models\User;
use Illuminate\Http\Request;

class BorrowController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrow::with(['user', 'book']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $borrows = $query->latest()->paginate(15);

        return view('borrows.index', compact('borrows'));
    }

    public function create()
    {
        $users = User::role('client')->get();
        $books = Book::where('available_quantity', '>', 0)->where('status', 'available')->get();

        return view('borrows.create', compact('users', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'notes' => 'nullable|string',
        ]);

        $user = User::findOrFail($validated['user_id']);
        if (! $user->canBorrow()) {
            return back()->with('error', 'User cannot borrow: exceeds limit or has pending fines.');
        }

        $book = Book::findOrFail($validated['book_id']);
        if (! $book->is_available) {
            return back()->with('error', 'Book is not available.');
        }

        $borrow = Borrow::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrow_date' => now(),
            'due_date' => now()->addDays(14),
            'status' => 'active',
            'processed_by' => auth()->id(),
            'notes' => $validated['notes'] ?? null,
        ]);

        $book->decrementAvailable();

        ActivityLog::log('book_borrowed', "Book '{$book->title}' borrowed by {$user->name}", $borrow);

        return redirect()->route('borrows.index')->with('success', 'Book borrowed successfully.');
    }

    public function show(Borrow $borrow)
    {
        $borrow->load(['user', 'book', 'fine', 'processor']);

        return view('borrows.show', compact('borrow'));
    }

    public function returnBook(Request $request, Borrow $borrow)
    {
        if (! in_array($borrow->status, ['active', 'overdue'])) {
            return back()->with('error', 'This borrow cannot be returned.');
        }

        $borrow->update([
            'return_date' => now(),
            'status' => 'returned',
            'processed_by' => auth()->id(),
        ]);

        $borrow->book->incrementAvailable();

        if ($borrow->days_overdue > 0) {
            $fineAmount = $borrow->days_overdue * 50;
            Fine::create([
                'borrow_id' => $borrow->id,
                'user_id' => $borrow->user_id,
                'amount' => $fineAmount,
                'status' => 'pending',
            ]);
        }

        // Check reservations queue
        $nextReservation = $borrow->book->activeReservations()->oldest()->first();
        if ($nextReservation) {
            $nextReservation->update(['status' => 'fulfilled', 'fulfilled_at' => now()]);
        }

        ActivityLog::log('book_returned', "Book '{$borrow->book->title}' was returned", $borrow);

        return redirect()->route('borrows.index')->with('success', 'Book returned successfully.');
    }

    public function renew(Request $request, Borrow $borrow)
    {
        if (! $borrow->canRenew()) {
            return back()->with('error', 'This borrow cannot be renewed.');
        }

        $borrow->update([
            'due_date' => $borrow->due_date->addDays(7),
            'renewal_count' => $borrow->renewal_count + 1,
            'renewed_at' => now(),
        ]);

        ActivityLog::log('borrow_renewed', "Borrow of '{$borrow->book->title}' was renewed", $borrow);

        return back()->with('success', 'Book renewed successfully. New due date: '.$borrow->due_date->format('M d, Y'));
    }

    public function markLost(Request $request, Borrow $borrow)
    {
        $borrow->update(['status' => 'lost']);

        $bookCost = 5000; // Default cost for lost book
        Fine::create([
            'borrow_id' => $borrow->id,
            'user_id' => $borrow->user_id,
            'amount' => $bookCost,
            'status' => 'pending',
            'notes' => 'Lost book replacement fee',
        ]);

        $borrow->book->decrement('quantity');
        $borrow->book->decrement('available_quantity');

        ActivityLog::log('book_marked_lost', "Book '{$borrow->book->title}' was marked as lost", $borrow);

        return redirect()->route('borrows.index')->with('success', 'Book marked as lost. Replacement fee applied.');
    }
}
