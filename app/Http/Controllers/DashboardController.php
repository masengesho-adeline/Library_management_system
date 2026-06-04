<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Fine;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('admin') || $user->hasRole('librarian')) {
            return $this->adminDashboard();
        }

        if ($user->hasRole('parent')) {
            return $this->parentDashboard();
        }

        return $this->clientDashboard();
    }

    private function adminDashboard()
    {
        $stats = [
            'total_books' => Book::count(),
            'available_books' => Book::where('available_quantity', '>', 0)->count(),
            'total_members' => User::count(),
            'active_borrows' => Borrow::whereIn('status', ['active', 'overdue'])->count(),
            'overdue_borrows' => Borrow::where('status', 'overdue')->orWhere(function ($q) {
                $q->where('status', 'active')->where('due_date', '<', now());
            })->count(),
            'pending_fines' => Fine::where('status', 'pending')->sum(DB::raw('amount - paid_amount')),
            'today_borrows' => Borrow::whereDate('borrow_date', today())->count(),
            'today_returns' => Borrow::whereDate('return_date', today())->count(),
        ];

        $recentBorrows = Borrow::with(['user', 'book'])
            ->latest()
            ->take(10)
            ->get();

        $popularBooks = Book::withCount('borrows')
            ->orderBy('borrows_count', 'desc')
            ->take(5)
            ->get();

        $overdueBorrows = Borrow::with(['user', 'book'])
            ->whereIn('status', ['active', 'overdue'])
            ->where('due_date', '<', now())
            ->orderBy('due_date')
            ->take(10)
            ->get();

        return view('dashboard.admin', compact(
            'stats', 'recentBorrows', 'popularBooks', 'overdueBorrows'
        ));
    }

    private function parentDashboard()
    {
        $children = auth()->user()->children;
        $childIds = $children->pluck('id');

        $childrenBorrows = Borrow::with(['user', 'book'])
            ->whereIn('user_id', $childIds)
            ->whereIn('status', ['active', 'overdue'])
            ->latest()
            ->get();

        $childrenFines = Fine::with(['user', 'borrow.book'])
            ->whereIn('user_id', $childIds)
            ->where('status', 'pending')
            ->get();

        return view('dashboard.parent', compact('children', 'childrenBorrows', 'childrenFines'));
    }

    private function clientDashboard()
    {
        $user = auth()->user();

        $activeBorrows = Borrow::with('book')
            ->where('user_id', $user->id)
            ->whereIn('status', ['active', 'overdue'])
            ->latest()
            ->get();

        $borrowHistory = Borrow::with('book')
            ->where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        $pendingFines = Fine::with('borrow.book')
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->get();

        $badges = $user->badges;

        $availableBooks = Book::with('category')
            ->where('available_quantity', '>', 0)
            ->inRandomOrder()
            ->take(8)
            ->get();

        return view('dashboard.client', compact(
            'activeBorrows', 'borrowHistory', 'pendingFines', 'badges', 'availableBooks'
        ));
    }
}
