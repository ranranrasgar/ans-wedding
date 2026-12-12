<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\BuildWeddingController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Mitra;
use App\Http\Controllers\Admin;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/inspirasi', function () {
    return view('inspirasi.index');
});

Route::get('/paket', [CatalogController::class, 'packages']);

Route::get('/paket/custom', [BuildWeddingController::class, 'start']);
Route::delete('/paket/custom', [BuildWeddingController::class, 'reset']);
Route::get('/paket/custom/review', [BuildWeddingController::class, 'review']);
Route::get('/paket/custom/{slug}', [BuildWeddingController::class, 'step']);
Route::post('/paket/custom/{slug}', [BuildWeddingController::class, 'select']);
Route::delete('/paket/custom/{slug}', [BuildWeddingController::class, 'remove']);

// Place detail route after custom routes to avoid conflict with "custom"
Route::get('/paket/{slug}', [CatalogController::class, 'packageDetail']);
Route::get('/paket/{slug}/ketersediaan', [CatalogController::class, 'packageAvailability']);

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show']);
    Route::post('/checkout', [CheckoutController::class, 'store']);
    Route::get('/checkout/selesai', [CheckoutController::class, 'success']);
    Route::get('/booking/{number}', [BookingController::class, 'show']);
    Route::post('/booking/{number}/bayar', [BookingController::class, 'pay']);
    Route::post('/booking/{number}/ulasan', [BookingController::class, 'review']);
});

// Portal vendor (mitra)
Route::middleware('auth')->prefix('mitra')->group(function () {
    Route::get('/daftar', [Mitra\RegistrationController::class, 'create']);
    Route::post('/daftar', [Mitra\RegistrationController::class, 'store']);

    Route::middleware('vendor')->group(function () {
        Route::get('/', [Mitra\DashboardController::class, 'index'])->name('mitra.dashboard');
        Route::get('/booking/{number}', [Mitra\BookingController::class, 'show']);
        Route::post('/booking/{number}/status', [Mitra\BookingController::class, 'updateStatus']);
        Route::resource('layanan', Mitra\ServiceController::class)
            ->only(['index', 'create', 'store', 'edit', 'update'])
            ->parameters(['layanan' => 'id']);
        Route::get('/ketersediaan', [Mitra\AvailabilityController::class, 'index']);
        Route::post('/ketersediaan', [Mitra\AvailabilityController::class, 'store']);
        Route::delete('/ketersediaan/{id}', [Mitra\AvailabilityController::class, 'destroy']);
    });
});

// Dipanggil server Midtrans (tanpa CSRF, diverifikasi lewat signature_key).
Route::post('/payments/midtrans/notification', [BookingController::class, 'notification']);

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/portofolio', function () {
    return view('portofolio.index');
});

Route::get('/portofolio/detail', function () {
    return view('portofolio.detail');
});

Route::get('/vendor', [CatalogController::class, 'vendors']);

Route::get('/vendor/{slug}', [CatalogController::class, 'vendorDetail']);

Route::get('/kategori/{slug}', [CatalogController::class, 'category']);

Route::get('/checklist', function () {
    return view('checklist.index');
});

Route::middleware('guest')->group(function () {
    Route::get('/login-admin', function () {
        return view('auth.login-admin');
    })->name('login.admin');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::redirect('/admin', '/admin/dashboard');

    Route::get('/admin/dashboard', [Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/clients', [Admin\ClientController::class, 'index'])->name('admin.clients');
    Route::get('/admin/clients/{id}', [Admin\ClientController::class, 'show'])->name('admin.clients.show');

    Route::get('/admin/vendors', [Admin\VendorController::class, 'index'])->name('admin.vendors');
    Route::get('/admin/vendors/{id}', [Admin\VendorController::class, 'show'])->name('admin.vendors.show');
    Route::post('/admin/vendors/{id}/verification', [Admin\VendorController::class, 'updateVerification'])->name('admin.vendors.verification');
    Route::post('/admin/vendors/{id}/status', [Admin\VendorController::class, 'updateStatus'])->name('admin.vendors.status');

    Route::get('/admin/finance', [Admin\FinanceController::class, 'index'])->name('admin.finance');
    Route::get('/admin/bookings/{number}', [Admin\FinanceController::class, 'show'])->name('admin.bookings.show');

    Route::get('/admin/categories', [Admin\CategoryController::class, 'index'])->name('admin.categories');
    Route::get('/admin/categories/create', [Admin\CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/admin/categories', [Admin\CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/admin/categories/{id}/edit', [Admin\CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/admin/categories/{id}', [Admin\CategoryController::class, 'update'])->name('admin.categories.update');

    Route::get('/admin/packages', function () {
        return view('admin.package.index');
    })->name('admin.packages');

    Route::prefix('admin/settings')->name('admin.settings.')->group(function () {
        Route::get('/general', function () {
            return view('admin.settings.general');
        })->name('general');

        Route::get('/database', function () {
            return view('admin.settings.database');
        })->name('database');

        Route::get('/users', function () {
            return view('admin.settings.users');
        })->name('users');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
