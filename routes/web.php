<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Library routes
Route::middleware('auth')->group(function () {
    // Books
    Route::resource('books', BookController::class)->only(['index', 'show']);
    Route::middleware('role:admin|librarian')->group(function () {
        Route::resource('books', BookController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    });

    // Categories - index/show for all authenticated, rest for admin/librarian
    Route::resource('categories', CategoryController::class)->only(['index', 'show']);
    Route::middleware('role:admin|librarian')->group(function () {
        Route::resource('categories', CategoryController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    });

    // Borrows
    Route::get('borrows', [BorrowController::class, 'index'])->name('borrows.index');
    Route::get('borrows/create', [BorrowController::class, 'create'])->middleware('role:admin|librarian')->name('borrows.create');
    Route::post('borrows', [BorrowController::class, 'store'])->middleware('role:admin|librarian')->name('borrows.store');
    Route::get('borrows/{borrow}', [BorrowController::class, 'show'])->name('borrows.show');
    Route::post('borrows/{borrow}/return', [BorrowController::class, 'returnBook'])->middleware('role:admin|librarian')->name('borrows.return');
    Route::post('borrows/{borrow}/renew', [BorrowController::class, 'renew'])->name('borrows.renew');
    Route::post('borrows/{borrow}/lost', [BorrowController::class, 'markLost'])->middleware('role:admin|librarian')->name('borrows.lost');

    // Users (admin only)
    Route::resource('users', UserController::class)->middleware('role:admin');

    // Reviews
    Route::post('books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

require __DIR__.'/auth.php';
