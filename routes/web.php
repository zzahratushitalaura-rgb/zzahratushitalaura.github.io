<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserHomeController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return match (auth()->user()?->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'petugas' => redirect()->route('petugas.dashboard'),
        'user' => redirect()->route('user.home'),
        default => view('welcome'),
    };
})->name('landing');
Route::get('/admin/login', [AuthController::class, 'switchLogin'])->defaults('role', 'admin')->name('admin.login');
Route::get('/petugas/login', [AuthController::class, 'switchLogin'])->defaults('role', 'petugas')->name('petugas.login');
Route::get('/user/login', [AuthController::class, 'switchLogin'])->defaults('role', 'user')->name('user.login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login/{role}', [AuthController::class, 'showLogin'])->name('login.role');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth');
Route::get('/borrowings/{borrowing}/proof', [BorrowingController::class, 'proof'])
    ->middleware('auth')
    ->name('borrowings.proof');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::resource('users', UserManagementController::class)->except(['show']);
});

Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'petugas'])->name('petugas.dashboard');
    Route::resource('books', BookController::class)->names('petugas.books');
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('petugas.borrowings.index');
    Route::patch('/borrowings/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('petugas.borrowings.approve');
    Route::patch('/borrowings/{borrowing}/reject', [BorrowingController::class, 'reject'])->name('petugas.borrowings.reject');
    Route::get('/returns', [ReturnController::class, 'index'])->name('petugas.returns.index');
    Route::post('/returns/{borrowing}', [ReturnController::class, 'store'])->name('petugas.returns.store');
    Route::patch('/returns/{borrowing}/approve', [ReturnController::class, 'approveRequest'])->name('petugas.returns.approve');
    Route::get('/reports', [ReportController::class, 'index'])->name('petugas.reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('petugas.reports.export');
});

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::resource('books', BookController::class);
    Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::patch('/borrowings/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('borrowings.approve');
    Route::patch('/borrowings/{borrowing}/reject', [BorrowingController::class, 'reject'])->name('borrowings.reject');
    Route::get('/returns', [ReturnController::class, 'index'])->name('returns.index');
    Route::post('/returns/{borrowing}', [ReturnController::class, 'store'])->name('returns.store');
    Route::patch('/returns/{borrowing}/approve', [ReturnController::class, 'approveRequest'])->name('returns.approve');
    Route::get('/account/profile', [UserManagementController::class, 'profile'])->name('profile');
    Route::patch('/account/profile', [UserManagementController::class, 'updateProfile'])->name('profile.update');
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/home', [UserHomeController::class, 'index'])->name('user.home');
    Route::get('/katalog', [UserHomeController::class, 'catalog'])->name('user.catalog');
    Route::get('/katalog/books/{book}', [UserHomeController::class, 'showBook'])->name('user.books.show');
    Route::get('/katalog/books/{book}/borrow', [UserHomeController::class, 'borrowForm'])->name('user.books.borrow');
    Route::get('/profile', [UserHomeController::class, 'profile'])->name('user.profile');
    Route::patch('/profile', [UserHomeController::class, 'updateProfile'])->name('user.profile.update');
    Route::post('/books/{book}/borrow', [BorrowingController::class, 'store'])->name('borrowings.store');
    Route::post('/borrowings/{borrowing}/return', [ReturnController::class, 'userStore'])->name('user.returns.store');
    Route::get('/borrowings/{borrowing}/return-proof', [ReturnController::class, 'proof'])->name('user.returns.proof');
    Route::delete('/borrowings/{borrowing}/cancel', [BorrowingController::class, 'cancel'])->name('borrowings.cancel');
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

Route::get('/dashboard', function () {
    return match (auth()->user()?->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'petugas' => redirect()->route('petugas.dashboard'),
        'user' => redirect()->route('user.home'),
        default => redirect()->route('login'),
    };
})->name('dashboard.beranda');
