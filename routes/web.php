<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InputArticlesController;
use App\Http\Controllers\Admin\InputCatalogController;
use App\Http\Controllers\Admin\InputExchangeController;
use App\Http\Controllers\Admin\InputFaqController;
use App\Http\Controllers\Admin\RecapController;
use App\Http\Controllers\Admin\VerifikasiPembelianController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DemoPaymentController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\User\ArticlesController;
use App\Http\Controllers\User\CatalogController;
use App\Http\Controllers\User\ExchangeController;
use App\Http\Controllers\User\FaqController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\UserAddressController;
use Illuminate\Support\Facades\Route;
use App\Models\Catalog;

Route::get('/', function () {
    $catalogs = Catalog::query()->latest()->limit(3)->get();

    return view('welcome', compact('catalogs'));
})->name('home');
Route::view('/about', 'about')->name('about');
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// A QR demo opens this short-lived signed URL on a phone, not a real QRIS payment.
Route::get('/demo-payment/{order}', [DemoPaymentController::class, 'show'])
    ->middleware(['signed:relative', 'throttle:30,1'])->name('demo.payment.show');
Route::post('/demo-payment/{order}/confirm', [DemoPaymentController::class, 'complete'])
    ->middleware(['signed:relative', 'throttle:10,1'])->name('demo.payment.complete');

// Signed payment gateway callback. Public endpoint; signature is validated in the controller.
Route::post('/midtrans/notification', MidtransNotificationController::class)->name('midtrans.notification');

require __DIR__.'/auth.php';

// One canonical dashboard URL for both account types.
Route::get('/dashboard', function () {
    return redirect()->route(
        auth()->user()->usertype === 'admin' ? 'admin.dashboard' : 'user.dashboard'
    );
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/address', [UserAddressController::class, 'update'])->name('profile.address.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'userMiddleware'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'index'])->name('user.dashboard');
    Route::get('/catalog', [CatalogController::class, 'index'])->name('user.catalog');
    Route::get('/exchange', [ExchangeController::class, 'index'])->name('user.exchange');
    Route::post('/exchange', [ExchangeController::class, 'store'])->name('exchange.store');
    Route::get('/exchange/list', [ExchangeController::class, 'list'])->name('exchange.list');
    Route::get('/faq', [FaqController::class, 'index'])->name('user.faq');
    Route::get('/articles', [ArticlesController::class, 'index'])->name('user.articles');
    Route::get('/articles/{article}', [ArticlesController::class, 'show'])->name('articles.show');

    Route::get('/order/create/{catalog}', [OrderController::class, 'create'])->name('order.create');
    Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('order.index');
    Route::get('/order/{id}/location', [OrderController::class, 'detail'])->name('order.location');
    Route::get('/order/{id}', [OrderController::class, 'detail'])->name('order.detail');
    Route::get('/order/{order}/demo-status', [DemoPaymentController::class, 'status'])->name('demo.order.status');
    Route::post('/order/{orderId}/rating', [RatingController::class, 'submitRating'])->name('order.rating');

    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/fav', [FavoriteController::class, 'index'])->name('fav');
    Route::post('/fav', [FavoriteController::class, 'store'])->name('fav.store');
    Route::delete('/fav/{id}', [FavoriteController::class, 'destroy'])->name('fav.destroy');
});

Route::middleware(['auth', 'adminMiddleware'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::delete('/admin/contact/{id}', [DashboardController::class, 'destroy'])->name('contact.destroy');

    Route::get('/admin/inputcatalog', [InputCatalogController::class, 'index'])->name('admin.inputcatalog');
    Route::get('/admin/inputcatalog/create', [InputCatalogController::class, 'create'])->name('admin.inputcatalog.create');
    Route::post('/admin/inputcatalog', [InputCatalogController::class, 'store'])->name('admin.inputcatalog.store');
    Route::get('/admin/inputcatalog/{catalog}/edit', [InputCatalogController::class, 'edit'])->name('admin.inputcatalog.edit');
    Route::put('/admin/inputcatalog/{catalog}', [InputCatalogController::class, 'update'])->name('admin.inputcatalog.update');
    Route::delete('/admin/inputcatalog/{catalog}', [InputCatalogController::class, 'destroy'])->name('admin.inputcatalog.destroy');

    Route::get('/admin/inputarticles', [InputArticlesController::class, 'index'])->name('admin.inputarticles');
    Route::get('/admin/articles/create', [InputArticlesController::class, 'create'])->name('admin.articles.create');
    Route::post('/admin/articles', [InputArticlesController::class, 'store'])->name('admin.articles.store');
    Route::get('/admin/articles/{article}/edit', [InputArticlesController::class, 'edit'])->name('admin.articles.edit');
    Route::put('/admin/articles/{article}', [InputArticlesController::class, 'update'])->name('admin.articles.update');
    Route::delete('/admin/articles/{article}', [InputArticlesController::class, 'destroy'])->name('admin.articles.destroy');

    Route::get('/admin/inputexchange', [InputExchangeController::class, 'index'])->name('admin.inputexchange');
    Route::put('/exchanges/{id}/status', [ExchangeController::class, 'updateStatus'])->name('exchanges.updateStatus');

    Route::get('/admin/inputfaq', [InputFaqController::class, 'index'])->name('admin.inputfaq');
    Route::get('/admin/faq/create', [InputFaqController::class, 'create'])->name('admin.faqs.create');
    Route::post('/admin/faq', [InputFaqController::class, 'store'])->name('admin.faqs.store');
    Route::get('/admin/faq/{faq}/edit', [InputFaqController::class, 'edit'])->name('admin.faqs.edit');
    Route::put('/admin/faq/{faq}', [InputFaqController::class, 'update'])->name('admin.faqs.update');
    Route::delete('/admin/faq/{faq}', [InputFaqController::class, 'destroy'])->name('admin.faqs.destroy');

    Route::get('/admin/orders', [RecapController::class, 'recapAdminOrders'])->name('admin.orders.index');
    Route::get('/admin/orders/recap', [RecapController::class, 'recapAdminOrders'])->name('admin.orders.recap');
    Route::put('/admin/orders/{order}/shipping', [RecapController::class, 'updateShipping'])->name('admin.orders.updateShipping');
    Route::put('/admin/orders/{order}/update-location', [RecapController::class, 'updateLocation'])->name('admin.orders.updateLocation');

    Route::get('/admin/verifikasi-pembelian', [VerifikasiPembelianController::class, 'index'])->name('admin.verifikasi-pembelian.index');
    Route::post('/admin/verifikasi-pembelian', [VerifikasiPembelianController::class, 'store'])->name('admin.verifikasi-pembelian.store');
});
