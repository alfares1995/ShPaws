<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\BrandsController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\CouponsController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ShippingMethodController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ProductsController as CustomerProductsController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ContactTicketsController;
use App\Models\Product;
use App\Models\Review;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/items', [CartController::class, 'items'])->name('cart.items');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/products', [CustomerProductsController::class, 'index'])->name('products.index');

Route::get('/about', function () {
    return Inertia::render('customer/About');
})->name('about');

// Contact (public)
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/contact/sent', [ContactController::class, 'sent'])->name('contact.sent');
Route::get('/contact/track', [ContactController::class, 'track'])->name('contact.track');
Route::post('/contact/messages/{ticket}/reply', [ContactController::class, 'replyTicket'])->name('contact.ticket.reply');

// Contact – authenticated customers (track replies)
Route::middleware('auth')->group(function () {
    Route::get('/contact/messages', [ContactController::class, 'myMessages'])->name('contact.messages');
    Route::get('/contact/messages/{ticket}', [ContactController::class, 'showTicket'])->name('contact.ticket');
});

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::post('/checkout/confirm', [CheckoutController::class, 'confirmStripePayment']);

Route::get('/order/success', function() {
    return inertia('customer/order/success');
})->name('order.success');

Route::get('dashboard', function () {
    if (auth()->user()?->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');
/////////////////////////////////////////
Route::middleware(['auth', 'admin'])
                ->prefix('admin')
                ->name('admin.')
                ->middleware(AdminMiddleware::class)
                ->group(function () {
    
    Route::resource('/category',CategoriesController::class);
    Route::resource('/brands', BrandsController::class);
    Route::resource('/users', UsersController::class);
    Route::resource('/product', ProductsController::class);
    Route::delete('/product/{product}/image/{image}', [ProductsController::class, 'deleteImage'])->name('product.image.destroy');
    Route::resource('/orders', OrdersController::class);
    Route::post('orders/{order}/refund', [OrdersController::class, 'refund'])->name('orders.refund');
    Route::resource('/coupons', CouponsController::class);
    Route::resource('/reviews', ReviewController::class);
    Route::resource('/payments', PaymentController::class);
    Route::resource('/shipping-methods', ShippingMethodController::class);

    // Contact tickets
    Route::get('/contacts', [ContactTicketsController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{ticket}', [ContactTicketsController::class, 'show'])->name('contacts.show');
    Route::post('/contacts/{ticket}/reply', [ContactTicketsController::class, 'reply'])->name('contacts.reply');
    Route::patch('/contacts/{ticket}/status', [ContactTicketsController::class, 'updateStatus'])->name('contacts.status');
    Route::delete('/contacts/{ticket}', [ContactTicketsController::class, 'destroy'])->name('contacts.destroy');
    

    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
});

Route::middleware(['auth'])->group(function () {
    Route::get('/chat', [MessageController::class, 'index'])->name('chat');
    Route::post('/messages', [MessageController::class, 'store']);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
