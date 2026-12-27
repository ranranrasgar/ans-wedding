<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\BuildWeddingController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Mitra;
use App\Http\Controllers\Admin;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicInvitationController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

// Subdomain custom per klien/pasangan (mis. my.answedding.com, wa-bu.answedding.com)
Route::domain('{subdomain}.' . config('app.base_domain'))
    ->where(['subdomain' => '^(?!www$)[a-z0-9](?:[a-z0-9-]{0,48}[a-z0-9])?$'])
    ->group(function () {
        Route::get('/', [PublicInvitationController::class, 'showBySubdomain'])->name('subdomain.invitation');
        Route::get('/galeri', [PublicInvitationController::class, 'galleryBySubdomain'])->name('subdomain.gallery');
        Route::post('/rsvp', [PublicInvitationController::class, 'storeRsvp'])->name('subdomain.rsvp');
    });

Route::get('/', [HomeController::class, 'index']);
Route::get('/manifest.webmanifest', App\Http\Controllers\ManifestController::class);
Route::get('/undangan', [App\Http\Controllers\InvitationShowcaseController::class, 'index'])->name('invitation.showcase');
Route::get('/undangan/demo/{template}', [App\Http\Controllers\InvitationShowcaseController::class, 'demo'])->name('invitation.demo');
// Alamat lama tetap berfungsi
Route::permanentRedirect('/undangan-digital', '/undangan');
Route::get('/undangan-digital/demo/{template}', fn (string $template) => redirect('/undangan/demo/' . $template, 301));

Route::get('/inspirasi', [PortfolioController::class, 'inspiration']);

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
    Route::post('/checkout/promo', [CheckoutController::class, 'previewPromo'])->name('checkout.promo');
    Route::get('/checkout/selesai', [CheckoutController::class, 'success']);
    Route::get('/booking/{number}', [BookingController::class, 'show']);
    Route::post('/booking/{number}/bayar', [BookingController::class, 'pay']);
    Route::post('/booking/{number}/ulasan', [BookingController::class, 'review']);
    Route::post('/pembayaran/kolektif', [BookingController::class, 'payCollective'])->name('payments.collective.pay');
    Route::get('/invoice/{number}', [BookingController::class, 'invoice'])->name('invoices.show');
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
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['layanan' => 'id']);

        Route::resource('paket', Mitra\PackageController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['paket' => 'id'])
            ->names('mitra.packages');

        Route::get('/transaksi', [Mitra\TransactionController::class, 'index'])->name('mitra.transactions');

        Route::get('/pesan', [App\Http\Controllers\ChatController::class, 'index'])->defaults('scope', 'vendor')->name('mitra.chat.index');
        Route::get('/pesan/{id}', [App\Http\Controllers\ChatController::class, 'show'])->defaults('scope', 'vendor')->name('mitra.chat.show');
        Route::post('/pesan/{id}', [App\Http\Controllers\ChatController::class, 'send'])->defaults('scope', 'vendor')->name('mitra.chat.send');
        Route::get('/pesan/{id}/baru', [App\Http\Controllers\ChatController::class, 'poll'])->defaults('scope', 'vendor')->name('mitra.chat.poll');
        Route::get('/pencairan', [Mitra\PayoutController::class, 'index'])->name('mitra.payouts');
        Route::post('/pencairan', [Mitra\PayoutController::class, 'requestPayout'])->name('mitra.payouts.store');
        Route::post('/rekening', [Mitra\PayoutController::class, 'storeBankAccount'])->name('mitra.banks.store');
        Route::patch('/rekening/{id}/utama', [Mitra\PayoutController::class, 'setPrimaryBankAccount'])->name('mitra.banks.primary');
        Route::delete('/rekening/{id}', [Mitra\PayoutController::class, 'destroyBankAccount'])->name('mitra.banks.destroy');

        Route::get('/ketersediaan', [Mitra\AvailabilityController::class, 'index']);
        Route::post('/ketersediaan', [Mitra\AvailabilityController::class, 'store']);
        Route::delete('/ketersediaan/{id}', [Mitra\AvailabilityController::class, 'destroy']);

        Route::get('/profil', [Mitra\ProfileController::class, 'edit'])->name('mitra.profile');
        Route::put('/profil/usaha', [Mitra\ProfileController::class, 'updateVendor'])->name('mitra.profile.vendor');
        Route::put('/profil/akun', [Mitra\ProfileController::class, 'updateAccount'])->name('mitra.profile.account');
        Route::put('/profil/sandi', [Mitra\ProfileController::class, 'updatePassword'])->name('mitra.profile.password');
    });
});

// Dipanggil server Midtrans langsung atau diteruskan dari central gateway (rhantech.com).
Route::post('/payments/midtrans/notification', [BookingController::class, 'notification']);
Route::post('/api/webhooks/midtrans/callback', [BookingController::class, 'notification']);
Route::match(['get', 'head'], '/api/webhooks/midtrans/callback', fn () => response()->json(['ok' => true, 'app' => 'ans-wedding']));

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/portofolio', [PortfolioController::class, 'index']);
Route::get('/portofolio/{slug}', [PortfolioController::class, 'show']);

Route::get('/vendor', [CatalogController::class, 'vendors']);

Route::get('/vendor/{slug}', [CatalogController::class, 'vendorDetail']);
Route::get('/vendor/{slug}/ketersediaan', [CatalogController::class, 'vendorAvailability']);

Route::get('/kategori/{slug}', [CatalogController::class, 'category']);
Route::get('/layanan/{slug}', [CatalogController::class, 'serviceDetail']);

Route::view('/syarat-ketentuan', 'legal.terms')->name('terms');
Route::view('/kebijakan-privasi', 'legal.privacy')->name('privacy');

Route::middleware('auth')->group(function () {
    Route::get('/pesan', [App\Http\Controllers\ChatController::class, 'index'])->name('chat.index');
    Route::post('/pesan/mulai', [App\Http\Controllers\ChatController::class, 'start'])->name('chat.start');
    Route::get('/pesan/{id}', [App\Http\Controllers\ChatController::class, 'show'])->name('chat.show');
    Route::post('/pesan/{id}', [App\Http\Controllers\ChatController::class, 'send'])->name('chat.send');
    Route::get('/pesan/{id}/baru', [App\Http\Controllers\ChatController::class, 'poll'])->name('chat.poll');
    Route::get('/album', [App\Http\Controllers\AlbumController::class, 'index'])->name('album.index');
    Route::put('/album', [App\Http\Controllers\AlbumController::class, 'update'])->name('album.update');
    Route::get('/mulai', [App\Http\Controllers\OnboardingController::class, 'show'])->name('onboarding');
    Route::post('/mulai', [App\Http\Controllers\OnboardingController::class, 'store'])->name('onboarding.store');
    Route::get('/mulai/rencana', [App\Http\Controllers\OnboardingController::class, 'result'])->name('onboarding.result');
    Route::get('/favorit', [App\Http\Controllers\FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorit', [App\Http\Controllers\FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/notifikasi', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/baca-semua', [App\Http\Controllers\NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/notifikasi/{id}/baca', [App\Http\Controllers\NotificationController::class, 'read'])->name('notifications.read');

    Route::get('/checklist', [ChecklistController::class, 'index']);
    Route::post('/checklist', [ChecklistController::class, 'store']);
    Route::patch('/checklist/tanggal', [ChecklistController::class, 'updateDate']);
    Route::patch('/checklist/{id}', [ChecklistController::class, 'toggle']);
    Route::delete('/checklist/{id}', [ChecklistController::class, 'destroy']);

    Route::get('/undangan-saya', [InvitationController::class, 'index'])->name('invitation.edit');
    Route::put('/undangan-saya', [InvitationController::class, 'update'])->name('invitation.update');
    Route::get('/undangan-saya/preview', [InvitationController::class, 'preview'])->name('invitation.preview');
    Route::post('/undangan-saya/bayar', [InvitationController::class, 'pay'])->name('invitation.pay');
    Route::post('/undangan-saya/galeri', [InvitationController::class, 'uploadGallery'])->name('invitation.gallery.store');
    Route::delete('/undangan-saya/galeri/{id}', [InvitationController::class, 'destroyGalleryPhoto'])->name('invitation.gallery.destroy');
    Route::get('/undangan-saya/kehadiran', [App\Http\Controllers\InvitationCheckinController::class, 'index'])->name('invitation.checkin');
    Route::post('/undangan-saya/kehadiran/scan', [App\Http\Controllers\InvitationCheckinController::class, 'scan'])->name('invitation.checkin.scan');
});

// Fallback tautan undangan digital & galeri di domain utama (bila DNS wildcard belum aktif / preview cepat)
Route::get('/u/{subdomain}', [PublicInvitationController::class, 'showByPath'])->name('invitation.public');
Route::get('/album/bagikan/{token}', [App\Http\Controllers\AlbumController::class, 'shared'])->name('album.shared');
Route::get('/u/{subdomain}/galeri', [PublicInvitationController::class, 'galleryByPath'])->name('invitation.public.gallery');
Route::post('/u/{subdomain}/rsvp', [PublicInvitationController::class, 'storeRsvp'])->name('invitation.public.rsvp');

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
    Route::get('/admin/clients/{id}/edit', [Admin\ClientController::class, 'edit'])->name('admin.clients.edit');
    Route::put('/admin/clients/{id}', [Admin\ClientController::class, 'update'])->name('admin.clients.update');
    Route::post('/admin/clients/{id}/status', [Admin\ClientController::class, 'updateStatus'])->name('admin.clients.status');
    Route::delete('/admin/clients/{id}', [Admin\ClientController::class, 'destroy'])->name('admin.clients.destroy');
    Route::patch('/admin/clients/{id}/invitation-access', [Admin\ClientController::class, 'toggleInvitationAccess'])->name('admin.clients.invitation-access');

    Route::get('/admin/vendors', [Admin\VendorController::class, 'index'])->name('admin.vendors');
    Route::get('/admin/vendors/{id}', [Admin\VendorController::class, 'show'])->name('admin.vendors.show');
    Route::get('/admin/vendors/{vendor}/services/{service}', [Admin\VendorController::class, 'showService'])->name('admin.vendors.services.show');
    Route::get('/admin/vendors/{id}/edit', [Admin\VendorController::class, 'edit'])->name('admin.vendors.edit');
    Route::put('/admin/vendors/{id}', [Admin\VendorController::class, 'update'])->name('admin.vendors.update');
    Route::delete('/admin/vendors/{id}', [Admin\VendorController::class, 'destroy'])->name('admin.vendors.destroy');
    Route::get('/admin/vendors/{id}/pdf', [Admin\VendorController::class, 'pdf'])->name('admin.vendors.pdf');
    Route::post('/admin/vendors/{id}/verification', [Admin\VendorController::class, 'updateVerification'])->name('admin.vendors.verification');
    Route::post('/admin/vendors/{id}/status', [Admin\VendorController::class, 'updateStatus'])->name('admin.vendors.status');

    Route::get('/admin/finance', [Admin\FinanceController::class, 'index'])->name('admin.finance');
    Route::get('/admin/bookings/{number}', [Admin\FinanceController::class, 'show'])->name('admin.bookings.show');
    Route::get('/admin/payouts', [Admin\PayoutController::class, 'index'])->name('admin.payouts');
    Route::patch('/admin/payouts/{id}', [Admin\PayoutController::class, 'update'])->name('admin.payouts.update');
    Route::get('/admin/pesan', [App\Http\Controllers\ChatController::class, 'index'])->defaults('scope', 'admin')->name('admin.chat.index');
    Route::get('/admin/pesan/{id}', [App\Http\Controllers\ChatController::class, 'show'])->defaults('scope', 'admin')->name('admin.chat.show');
    Route::post('/admin/pesan/{id}', [App\Http\Controllers\ChatController::class, 'send'])->defaults('scope', 'admin')->name('admin.chat.send');
    Route::get('/admin/pesan/{id}/baru', [App\Http\Controllers\ChatController::class, 'poll'])->defaults('scope', 'admin')->name('admin.chat.poll');
    Route::get('/admin/promos', [Admin\PromoController::class, 'index'])->name('admin.promos');
    Route::post('/admin/promos', [Admin\PromoController::class, 'store'])->name('admin.promos.store');
    Route::get('/admin/promos/{id}/edit', [Admin\PromoController::class, 'edit'])->name('admin.promos.edit');
    Route::put('/admin/promos/{id}', [Admin\PromoController::class, 'update'])->name('admin.promos.update');
    Route::patch('/admin/promos/{id}/status', [Admin\PromoController::class, 'toggle'])->name('admin.promos.toggle');
    Route::delete('/admin/promos/{id}', [Admin\PromoController::class, 'destroy'])->name('admin.promos.destroy');
    Route::patch('/admin/bank-accounts/{id}', [Admin\PayoutController::class, 'verifyBankAccount'])->name('admin.banks.verify');
    Route::post('/admin/bookings/{number}/batal', [Admin\FinanceController::class, 'cancel'])->name('admin.bookings.cancel');

    Route::get('/admin/categories', [Admin\CategoryController::class, 'index'])->name('admin.categories');
    Route::get('/admin/categories/create', [Admin\CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/admin/categories', [Admin\CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/admin/categories/{id}/edit', [Admin\CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/admin/categories/{id}', [Admin\CategoryController::class, 'update'])->name('admin.categories.update');

    Route::get('/admin/packages', [Admin\PackageController::class, 'index'])->name('admin.packages');
    Route::patch('/admin/packages/{id}', [Admin\PackageController::class, 'update'])->name('admin.packages.update');

    Route::prefix('admin/settings')->name('admin.settings.')->group(function () {
        Route::get('/general', [Admin\SettingController::class, 'edit'])->name('general');
        Route::put('/general', [Admin\SettingController::class, 'update'])->name('general.update');
        Route::get('/content', [Admin\SettingController::class, 'editContent'])->name('content');
        Route::put('/content', [Admin\SettingController::class, 'updateContent'])->name('content.update');
        Route::get('/users', [Admin\UserController::class, 'index'])->name('users');
        Route::patch('/users/{id}', [Admin\UserController::class, 'update'])->name('users.update');
        Route::get('/notifications', [Admin\NotificationLogController::class, 'index'])->name('notifications');
        Route::post('/notifications/test', [Admin\NotificationLogController::class, 'test'])->name('notifications.test');
        Route::post('/notifications/{id}/retry', [Admin\NotificationLogController::class, 'retry'])->name('notifications.retry');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
