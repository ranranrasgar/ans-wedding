<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/inspirasi', function () {
    return view('inspirasi.index');
});

Route::get('/paket', [CatalogController::class, 'packages']);

Route::get('/paket/custom', function () {
    return view('paket.custom');
});

Route::get('/paket/custom/dekorasi', function () {
    return view('paket.custom-dekorasi');
});

Route::get('/paket/custom/makeup', function () {
    return view('paket.custom-makeup');
});

Route::get('/paket/custom/dokumentasi', function () {
    return view('paket.custom-dokumentasi');
});

Route::get('/paket/custom/hiburan', function () {
    return view('paket.custom-hiburan');
});

Route::get('/paket/custom/review', function () {
    return view('paket.custom-review');
});

// Place detail route after custom routes to avoid conflict with "custom"
Route::get('/paket/{slug}', [CatalogController::class, 'packageDetail']);

Route::get('/checkout', function () {
    return view('checkout.index');
});

Route::get(
    '/dashboard',
    function () {
        
        return view('dashboard.index');
    }
)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/portofolio', function () {
    return view('portofolio.index');
});

Route::get('/portofolio/detail', function () {
    return view('portofolio.detail');
});

Route::get('/vendor', function () {
    $firstVendor = \App\Models\Vendor::first();
    if ($firstVendor) {
        return redirect('/vendor/' . $firstVendor->slug);
    }
    abort(404);
});

Route::get('/vendor/{slug}', [CatalogController::class, 'vendorDetail']);

Route::get('/checklist', function () {
    return view('checklist.index');
});

Route::get('/checkout/payment', function () {
    return view('checkout.payment');
});

Route::get('/checkout/success', function () {
    return view('checkout.success');
});

Route::middleware('guest')->group(function () {
    Route::get('/login-admin', function () {
        return view('auth.login-admin');
    })->name('login.admin');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::redirect('/admin', '/admin/dashboard');

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/clients', function () {
        return view('admin.client.index');
    })->name('admin.clients');

    Route::get('/admin/clients/create', function () {
        return view('admin.client.edit');
    })->name('admin.clients.create');

    Route::get('/admin/clients/{id}', function ($id) {
        return view('admin.client.show');
    })->name('admin.clients.show');

    Route::get('/admin/clients/{id}/edit', function ($id) {
        return view('admin.client.edit');
    })->name('admin.clients.edit');

    Route::get('/admin/vendors', function () {
        return view('admin.vendor.index');
    })->name('admin.vendors');

    Route::get('/admin/finance', function () {
        return view('admin.finance.index');
    })->name('admin.finance');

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
