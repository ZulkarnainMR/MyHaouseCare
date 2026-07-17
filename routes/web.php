<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\MyController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\DashboardController;

// Gunakan alias (as) yang jelas untuk mengelakkan pertembungan
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\User\ServiceController as UserServiceController;
use App\Http\Controllers\User\BookingController as UserBookingController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Artisan;

// 1. CLEAR CACHE ROUTE
Route::get('/clear-cache', function() {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    return "Cache sudah dibuang! Sila cuba akses semula.";
});

// ========================================
// 2. PUBLIC ROUTES (Tidak Perlu Login)
// ========================================

Route::get('/', function () {
    if (Session::has('username')) {
        return redirect()->route('dashboard');
    }
    return view('auth.login'); 
})->name('login');

Route::get('/home', function () {
    return view('auth.login');
})->name('home');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/login', [MyController::class, 'Login'])->name('login.post');
Route::post('/register', [MyController::class, 'Register'])->name('register.post');
Route::post('/logout', [MyController::class, 'Logout'])->name('logout');

// ========================================
// 3. PROTECTED ROUTES (Perlu Login)
// ========================================

Route::middleware(['App\Http\Middleware\LoginOnly'])->group(function() {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // User Profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('user.profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('user.profile.update');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('user.profile.change-password');

    // USER - VIEW SERVICES & BOOK
    // Route ini sekarang menggunakan UserServiceController dengan betul
    Route::get('/services', [UserServiceController::class, 'index'])->name('user.services.index');
    Route::get('/services/{service}', [UserServiceController::class, 'show'])->name('user.services.show');
    Route::get('/services/{service}/book/{package}', [UserServiceController::class, 'book'])->name('user.services.book');
    Route::get('/services/{service}/packages', [UserServiceController::class, 'getPackages'])->name('user.services.packages');

    // USER - MANAGE BOOKINGS
    Route::get('/my-bookings', [UserBookingController::class, 'index'])->name('user.bookings.index');
    Route::post('/bookings', [UserBookingController::class, 'store'])->name('user.bookings.store');
    Route::get('/my-bookings/{booking}', [UserBookingController::class, 'show'])->name('user.bookings.show');
    Route::get('/my-bookings/{booking}/edit', [UserBookingController::class, 'edit'])->name('user.bookings.edit');
    Route::put('/my-bookings/{booking}', [UserBookingController::class, 'update'])->name('user.bookings.update');
    Route::post('/my-bookings/{booking}/cancel', [UserBookingController::class, 'cancel'])->name('user.bookings.cancel');

    // Other routes
    Route::get('/input-data', [TaskController::class, 'create'])->name('input.create');
    Route::get('/input', [TaskController::class, 'create'])->name('input');
    Route::view("/modul2", "modul2.page2");
    Route::view("/modul3", "modul3.page3");
});

// ========================================
// 4. ADMIN ONLY ROUTES
// ========================================

Route::middleware(['App\Http\Middleware\AdminOnly'])->group(function() {
    
    // ADMIN - MANAGE SERVICES
    // Menggunakan AdminServiceController untuk mengelakkan ralat $stats
    Route::resource('admin/services', AdminServiceController::class)->names([
        'index' => 'admin.services.index',
        'create' => 'admin.services.create',
        'store' => 'admin.services.store',
        'show' => 'admin.services.show',
        'edit' => 'admin.services.edit',
        'update' => 'admin.services.update',
        'destroy' => 'admin.services.destroy',
    ]);
    
    Route::post('admin/services/{service}/toggle-status', [AdminServiceController::class, 'toggleStatus'])
        ->name('admin.services.toggle-status');

    // ADMIN - MANAGE PACKAGES
    Route::resource('admin/packages', PackageController::class)->names([
        'index' => 'admin.packages.index',
        'create' => 'admin.packages.create',
        'store' => 'admin.packages.store',
        'show' => 'admin.packages.show',
        'edit' => 'admin.packages.edit',
        'update' => 'admin.packages.update',
        'destroy' => 'admin.packages.destroy',
    ]);
    
    Route::post('admin/packages/{package}/toggle-status', [PackageController::class, 'toggleStatus'])
        ->name('admin.packages.toggle-status');

    Route::get('admin/packages/service/{service}', [PackageController::class, 'getByService'])
        ->name('admin.packages.by-service');

    // ADMIN - MANAGE BOOKINGS
    Route::get('admin/bookings', [AdminBookingController::class, 'index'])->name('admin.bookings.index');
    Route::get('admin/bookings/{booking}', [AdminBookingController::class, 'show'])->name('admin.bookings.show');
    Route::post('admin/bookings/{booking}/update-status', [AdminBookingController::class, 'updateStatus'])->name('admin.bookings.update-status');
    Route::delete('admin/bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('admin.bookings.destroy');
    Route::get('admin/dashboard-bookings', [AdminBookingController::class, 'dashboard'])->name('admin.bookings.dashboard');
    
    Route::view("/modul1", "modul1.page1");
});