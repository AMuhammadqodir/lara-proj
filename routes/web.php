<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
// Admin`s route
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\ProfileController;
// Users route
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\ProductController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\OrdersController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\WishlistController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
//Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
Route::put('/admin/profile/update', [AdminController::class, 'updateProfile'])->name('admin.profile.update');


// User dashboard
Route::middleware(['auth'])->group(function () {
    // Bosh sahifa
    Route::get('/', [HomeController::class, 'index'])->name('user.dashboard');

    // Mahsulot tafsiloti
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('user.products.show');

    // Savatcha
    Route::get('/cart', [CartController::class, 'index'])->name('user.cart');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('user.cart.add');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('user.cart.remove');

    // Profil
    Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/profile/update', [UserController::class, 'update'])->name('user.profile.update');

    // Sevimlilar
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('user.wishlist');
    Route::post('/wishlist/add/{product}', [WishlistController::class, 'add'])->name('user.wishlist.add');
    Route::delete('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('user.wishlist.remove');
    // Buyurtma berish
    Route::post('/cart/checkout', [OrdersController::class, 'store'])->name('user.cart.checkout');
    Route::post('/cart/checkout/{id}', [CartController::class, 'checkoutSingle'])->name('user.cart.checkout.single');

    // Orders
    Route::get('/orders', [OrdersController::class, 'index'])->name('user.orders');
    Route::get('/orders/{date}', [OrdersController::class, 'show'])->name('user.orders.show');

});

// Admin dashboard
Route::middleware(['auth','admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class,'index'])->name('admin.dashboard');
    Route::get('/users', [AdminController::class,'users'])->name('admin.users');
    Route::get('/users/create', [AdminController::class,'createUser'])->name('admin.users.create');
    Route::post('/users/store', [AdminController::class,'storeUser'])->name('admin.users.store');
    Route::get('/users/{id}/edit', [AdminController::class,'editUser'])->name('admin.users.edit');
    Route::put('/users/{id}', [AdminController::class,'updateUser'])->name('admin.users.update');
    Route::delete('/users/{id}', [AdminController::class,'destroyUser'])->name('admin.users.destroy');

    Route::get('/products', [AdminController::class,'products'])->name('admin.products');
    Route::get('/products/create', [AdminController::class,'createProduct'])->name('admin.products.create');
    Route::post('/products', [AdminController::class,'storeProduct'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [AdminController::class,'editProduct'])->name('admin.products.edit');
    Route::put('/products/{id}', [AdminController::class,'updateProduct'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminController::class,'destroyProduct'])->name('admin.products.destroy');
    // Categories
    Route::get('/categories', [CategoryController::class,'index'])->name('admin.categories');
    Route::get('/categories/create', [CategoryController::class,'store'])->name('admin.categories.create');
    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('admin.orders.show');
    Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');

    // Reports
    Route::get('/reports', [ReportController::class,'index'])->name('admin.reports');

    // Settings
    Route::get('/settings', [SettingsController::class,'index'])->name('admin.settings');
    Route::post('/settings', [SettingsController::class,'update'])->name('admin.settings.update');

    // Profile
    Route::get('/profile', [AdminController::class,'profile'])->name('admin.profile');
});