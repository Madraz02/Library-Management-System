<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

// Public routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showlogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showregister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/users', [UserController::class, 'showusers'])->name('admin.users');
    Route::get('/books', [AdminController::class, 'showbooks'])->name('admin.books');
    Route::get('/borrows', [AdminController::class, 'showborrowlist'])->name('admin.borrows');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/create', [UserController::class,'create'])->name('admin.create');
    Route::post('/store', [UserController::class,'store'])->name('admin.store'); // Corrected route definition
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
    Route::get('/books', [AdminController::class, 'showbooks'])->name('admin.books');  // Show books
    Route::post('/store_book', [AdminController::class, 'store_book'])->name('admin.store_book');  // Store book
    Route::get('/admin/borrowlist', [AdminController::class, 'showborrowlist'])->name('admin.borrowlist');//show borrow list
    Route::get('/edit_book/{id}', [AdminController::class, 'edit_book'])->name('admin.books.edit'); // Show the update form
    Route::post('/update_book/{id}', [AdminController::class, 'update_book'])->name('admin.books.update');// Update the book
    Route::delete('/books/{id}', [AdminController::class, 'deleteBook'])->name('admin.books.delete');//delete the book
    // Define the route to update borrow request status (approve or reject)
    Route::put('admin/borrows/update/{id}/{status}', [AdminController::class, 'updateBorrowRequest'])->name('admin.borrows.update');
    Route::put('/admin/borrows/return/{id}', [AdminController::class, 'returnBook'])->name('admin.borrows.return');
    // In routes/web.php

    Route::post('/admin/borrows/create', [AdminController::class, 'createBorrowRequest'])->name('admin.borrows.create');
    Route::get('/admin/generateReport/{id}', [AdminController::class, 'generateReport'])->name('admin.generateReport');
    Route::get('admin/borrows/overdue/{id}', [AdminController::class, 'overdueDetail'])->name('admin.borrow.overdueDetail');
    
});

// User routes
Route::middleware(['auth'])->prefix('user')->group(function () {
    Route::get('/home', [PageController::class, 'showuserhome'])->name('home');
    Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
});

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'profile'])->name('user.profile');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('user.update');
});

// Public static pages
Route::get('/', fn() => redirect()->route('login'));
Route::get('/about-us', [PageController::class, 'showaboutus'])->name('about_us');
// Route::get('/books', [PageController::class, 'showbookhome'])->name('books');
Route::get('/books', [PageController::class, 'showbookhome'])->name('books');
Route::get('/book/details', [PageController::class, 'showdetailBookhome'])->name('detailBook');
Route::get('/add_book', [AdminController::class,'add_book']);
Route::get('/book/details/{id}', [PageController::class, 'showDetailBookhome'])->name('book.detail');
Route::get('/borrow-history', [PageController::class, 'showBorrowHistory'])->name('borrow.history');
// Route for submitting borrow request
Route::post('/book/borrow/{id}', [PageController::class, 'submitBorrowRequest'])->name('book.borrow');


