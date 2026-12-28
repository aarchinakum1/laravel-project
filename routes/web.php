<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\TravelPackageController;

// Admin Controllers
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\TravelPackageController as AdminPackageController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\ReportController;

// Customer Controllers
use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\ReceiptController;
use App\Http\Controllers\Customer\ProfileController;

// ==============================
// Public Routes
// ==============================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/packages', [TravelPackageController::class, 'index'])
    ->name('packages.index');

Route::get('/packages/{travelPackage}', [TravelPackageController::class, 'show'])
    ->name('packages.show');


// ==============================
// Customer Authentication
// ==============================

Route::get('/register', [CustomerAuthController::class, 'showRegister'])
    ->name('customer.register');

Route::post('/register', [CustomerAuthController::class, 'register'])
    ->name('customer.register.store');

Route::get('/login', [CustomerAuthController::class, 'showLogin'])
    ->name('customer.login');

Route::post('/login', [CustomerAuthController::class, 'login'])
    ->name('customer.login.store');


// ==============================
// Customer Protected Routes
// ==============================

Route::middleware('customer')->group(function () {

    Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])
        ->name('customer.dashboard');

    // Customer Profile
    Route::get('/customer/profile', [ProfileController::class, 'edit'])
        ->name('customer.profile.edit');

    Route::put('/customer/profile', [ProfileController::class, 'update'])
        ->name('customer.profile.update');

    // Booking
    Route::get('/packages/{travelPackage}/book', [BookingController::class, 'create'])
        ->name('customer.bookings.create');

    Route::post('/packages/{travelPackage}/book', [BookingController::class, 'store'])
        ->name('customer.bookings.store');

    Route::post('/customer/bookings/{booking}/cancel', [BookingController::class, 'cancel'])
        ->name('customer.bookings.cancel');

    // Receipt
    Route::get('/customer/bookings/{booking}/receipt', [ReceiptController::class, 'show'])
        ->name('customer.bookings.receipt');

    Route::get('/customer/bookings/{booking}/download-pdf', [ReceiptController::class, 'downloadPdf'])
        ->name('customer.bookings.download-pdf');

    // Customer Logout
    Route::get('/logout', [CustomerAuthController::class, 'logout'])
        ->name('customer.logout');
});


// ==============================
// Admin Authentication
// ==============================

Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login.store');

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->name('admin.logout');


// ==============================
// Admin Protected Routes
// ==============================

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // Admin Profile
    Route::get('/profile', [AdminProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [AdminProfileController::class, 'update'])
        ->name('profile.update');


    // Travel Packages
    Route::get('/packages', [AdminPackageController::class, 'index'])
        ->name('packages.index');

    Route::get('/packages/create', [AdminPackageController::class, 'create'])
        ->name('packages.create');

    Route::post('/packages', [AdminPackageController::class, 'store'])
        ->name('packages.store');

    Route::get('/packages/{travelPackage}/edit', [AdminPackageController::class, 'edit'])
        ->name('packages.edit');

    Route::put('/packages/{travelPackage}', [AdminPackageController::class, 'update'])
        ->name('packages.update');

    Route::delete('/packages/{travelPackage}', [AdminPackageController::class, 'destroy'])
        ->name('packages.destroy');


    // Bookings
    Route::get('/bookings', [AdminBookingController::class, 'index'])
        ->name('bookings.index');

    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])
        ->name('bookings.show');

    Route::put('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])
        ->name('bookings.updateStatus');


    // Customers
    Route::get('/customers', [AdminCustomerController::class, 'index'])
        ->name('customers.index');

    Route::get('/customers/{customer}', [AdminCustomerController::class, 'show'])
        ->name('customers.show');

    Route::delete('/customers/{customer}', [AdminCustomerController::class, 'destroy'])
        ->name('customers.destroy');


    // Reports
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])
        ->name('reports.pdf');

});
