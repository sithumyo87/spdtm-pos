<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\ProductCatController;
use App\Http\Controllers\Admin\IngredientUnitController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Frontend\UserProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', [FrontendController::class, 'index'])->name('/');
// Route::get('/home', [FrontendController::class, 'index'])->name('home');
// Route::get('/shop', [FrontendController::class, 'shop'])->name('shop');
// Route::get('/shop_detail/{id}', [FrontendController::class, 'shop_detail'])->name('shop_detail');
// Route::get('/shopByCat/{id}', [FrontendController::class, 'shop_by_cat'])->name('shop_by_cat');
// Route::get('/shopByBrand/{id}', [FrontendController::class, 'shop_by_brand'])->name('shop_by_brand');
// Route::get('/priceHightoLow', [FrontendController::class, 'price_high_to_low'])->name('price_high_to_low');
// Route::get('/priceLowtoHigh', [FrontendController::class, 'price_low_to_high'])->name('price_low_to_high');
// Route::get('/searchProduct', [FrontendController::class, 'search_product'])->name('search_product');
// Route::get('/cartDelete', [FrontendController::class, 'cart_delete'])->name('cart_delete');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [UserProfileController::class, 'showProfile'])->name('userprofile.show');
    Route::post('/profile', [UserProfileController::class, 'updateProfile'])->name('userprofile.update');
});

Auth::routes();
// Cart Routes
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update'); // For updating quantities
Route::post('/cart/remove', [CartController::class, 'removeCartItem'])->name('cart.remove'); // For removing items

//Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/complete', [CheckoutController::class, 'complete'])->name('checkout.complete');

 Route::get('/', [LoginController::class, 'showLoginForm'])->name('admin.login');
// Admin Routes
Route::prefix('admin')->group(function() {
    // Login Routes
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [LoginController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('admin.logout');

    // Dashboard Route
    Route::get('/dashboard', function() {
        return view('admin.dashboard');
    })->name('admin.dashboard')->middleware('auth:admin');

    // Add other admin routes here
    Route::middleware(['auth:admin'])->group(function() {
         Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
        // Admin-only routes
        Route::resource('dashboard', DashboardController::class);
        Route::resource('product', ProductController::class);
        Route::resource('brand', BrandController::class);
        Route::get('/productDetail/{id}', [ProductController::class, 'product_detail'])->name('product.product_detail');
        Route::get('/searchProduct', [ProductController::class, 'search_product'])->name('product.search_product');

        // Admin Profile Routes
        Route::get('/profile', [AdminProfileController::class, 'showProfile'])->name('profile.show');
        Route::post('/profile', [AdminProfileController::class, 'updateProfile'])->name('profile.update');

        Route::resource('category', ProductCatController::class);
        Route::resource('ingredient-units', IngredientUnitController::class);
        Route::resource('order', OrderController::class);
        Route::post('orderDelivered/{id}', [OrderController::class, 'order_deliver'])->name('order.order_deliver');
    
        Route::get('/order_detail/{orderId}', [OrderController::class, 'order_detail'])->name('order.detail');
        Route::get('/searchOrder', [OrderController::class, 'search_order'])->name('order.search_order');
    });
});
