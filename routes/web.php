<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusinessAuthController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\BusinessOrderController;
use App\Http\Controllers\BusinessQuotationController;
use App\Http\Controllers\BusinessUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\QuotationResponseController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/admin/login', [AuthController::class, 'adminLoginPage'])->name('admin.login.page');

Route::get('/business/registration/pending', [BusinessController::class, 'registrationPending'])->name('business.registration.pending');

Route::get('/checkout/receipt/{order}', [CheckoutController::class, 'receipt'])->name('checkout.receipt');

Route::get('/login', [AuthController::class, 'userLogin'])->name('user.login');

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login');

Route::post('/business/login', [AuthController::class, 'businessLogin'])->name('business.login');

Route::post('/register', [UserController::class, 'store'])->name('user.store');

Route::get('/store', [ProductController::class, 'shop'])->name('store');

Route::get('/store/product/{product}', [ProductController::class, 'showProduct'])->name('show.product');

Route::get('/business/register', [BusinessAuthController::class, 'showRegistrationForm'])->name('business.register');

Route::post('/business/register', [BusinessAuthController::class, 'register'])->name('business.register.store');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{key}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{key}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/admin/businesses/create', [AdminController::class, 'create'])->name('admin.business.create');

Route::middleware('auth')->group(function () {

    Route::get('/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');

    Route::get('/products', [AdminProductController::class, 'index'])->name('admin.products.index');

    Route::post('/products', [AdminProductController::class, 'store'])->name('admin.products.store');

    //Route::get('/business/dashboard', [BusinessController::class, 'index'])->name('business.dashboard');

    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/businesses', [AdminController::class, 'businesses'])->name('admin.businesses.index');

    Route::get('/admin/businesses/{business}', [BusinessController::class, 'show'])->name('admin.businesses.show');

    Route::post('/admin/businesses/{business}/approve', [BusinessController::class, 'approve'])->name('admin.businesses.approve');

    Route::post('/admin/businesses/{business}/reject', [BusinessController::class, 'reject'])->name('admin.businesses.reject');

    Route::get('businesses/{business}/edit', [BusinessController::class, 'edit'])->name('admin.businesses.edit');

    Route::put('businesses/{business}', [BusinessController::class, 'update'])->name('admin.businesses.update');

    Route::post('/admin/businesses', [AdminController::class, 'storeBusiness'])->name('admin.businesses.store');

    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users.index');

    Route::get('/admin/users/{user}/edit', [AdminController::class, 'edit'])->name('admin.users.edit');

    Route::post('/admin/users/{user}', [AdminController::class, 'update'])->name('admin.users.update');

    Route::get('/admin/system-users/create', [AdminController::class, 'createAdmin'])->name('admin.create');

    Route::get('/admin/system-users', [AdminController::class, 'admins'])->name('admin.index');

    Route::post('/admin/system-users', [AdminController::class, 'storeAdmin'])->name('admin.admins.store');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
});

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('categories', CategoryController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
});

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show'); // for detailed view
});

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
});

// Customer routes (authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('user/quotations/create', [QuotationController::class, 'create'])->name('quotations.create');
    Route::post('user/quotations', [QuotationController::class, 'store'])->name('quotations.store');
    Route::get('business/quotations/create', [BusinessQuotationController::class, 'create'])->name('business.quotations.create');
    Route::get('business/orders/create', [BusinessOrderController::class, 'create'])->name('business.orders.create');
    Route::get('business/users/create', [BusinessUserController::class, 'create'])->name('business.users.create');
    Route::post('business/users/create', [BusinessUserController::class, 'store'])->name('business.users.store');
    Route::get('business/users', [BusinessUserController::class, 'index'])->name('business.users.index');
    Route::get('/contact', [SupportController::class, 'supportPage'])->name('contact');
    Route::post('/contact', [SupportController::class, 'send'])->name('business.contact.send');
});

// Admin/business routes
Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::get('/quotations/pending', [QuotationController::class, 'pending'])->name('quotations.pending');
    Route::get('/quotations/{quotation}', [QuotationController::class, 'show'])->name('quotations.show');
    Route::post('/quotations/{quotation}/response', [QuotationResponseController::class, 'store'])->name('quotation-responses.store');
});

Route::prefix('business')->middleware(['auth'])->name('business.')->group(function () {
    Route::get('/dashboard', [BusinessController::class, 'index'])->name('dashboard');
    Route::get('/quotations', [BusinessQuotationController::class, 'index'])->name('quotations.index');
    Route::get('/quotations/{id}', [BusinessQuotationController::class, 'show'])->name('quotations.show');
    Route::get('/quotations/{id}/respond', [BusinessQuotationController::class, 'respondForm'])->name('quotations.respond');
    Route::post('/quotations/{id}/respond', [BusinessQuotationController::class, 'submitResponse'])->name('quotations.respond.submit');
    Route::patch('/quotations/{id}/reject', [BusinessQuotationController::class, 'reject'])->name('quotations.reject');
    Route::post('/quotations', [BusinessQuotationController::class, 'store'])->name('quotations.store');
    Route::get('/orders', [BusinessOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [BusinessOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [BusinessOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/update-status', [BusinessOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::get('/product/{product}', [ProductController::class, 'show'])->name('products.show');
});
