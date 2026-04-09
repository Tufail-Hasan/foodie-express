<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\RestaurantController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\OrderItemController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        Route::resource('products', ProductController::class);
    });
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');

    Route::get('/products/edit/{id}', [ProductController::class, 'edit'])->name('products.edit');
    Route::post('/products/update/{id}', [ProductController::class, 'update'])->name('products.update');

    Route::get('/products/delete/{id}', [ProductController::class, 'delete'])->name('products.delete');

    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    Route::get('/orders/show/{id}', [OrderController::class, 'show'])->name('orders.show');

    Route::get('/orders/edit/{id}', [OrderController::class, 'edit'])->name('orders.edit');
    Route::post('/orders/update/{id}', [OrderController::class, 'update'])->name('orders.update');

    Route::get('/orders/delete/{id}', [OrderController::class, 'delete'])->name('orders.delete');
    Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        Route::resource('orders', OrderController::class);
    });
    Route::get('/order-items', [OrderItemController::class, 'index'])->name('order_items.index');
    Route::get('/order-items/create', [OrderItemController::class, 'create'])->name('order_items.create');
    Route::post('/order-items/store', [OrderItemController::class, 'store'])->name('order_items.store');

    Route::get('/order-items/edit/{id}', [OrderItemController::class, 'edit'])->name('order_items.edit');
    Route::post('/order-items/update/{id}', [OrderItemController::class, 'update'])->name('order_items.update');
    Route::delete('/order-items/{id}', [OrderItemController::class, 'destroy'])->name('order_items.destroy');

    //Route::get('/order-items/delete/{id}', [OrderItemController::class, 'delete'])->name('order_items.delete');
    Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        Route::resource('order_items', OrderItemController::class);
    });


    Route::get('/products', [ProductController::class, 'index'])->name('admin.products');
    Route::get('/restaurants', [RestaurantController::class, 'index'])->name('admin.restaurants');

    Route::get('/restaurants', [RestaurantController::class, 'index'])->name('restaurants.index');
    Route::get('/restaurants', [RestaurantController::class, 'index'])
    ->name('admin.restaurants');

    Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {
        Route::resource('restaurants', RestaurantController::class);
    });

    //Route::resource('restaurants', RestaurantController::class);
    Route::get('/restaurants/create', [RestaurantController::class, 'create'])->name('restaurants.create');
    Route::post('/restaurants/store', [RestaurantController::class, 'store'])->name('restaurants.store');

    Route::get('/restaurants/edit/{id}', [RestaurantController::class, 'edit'])->name('restaurants.edit');
    Route::post('/restaurants/update/{id}', [RestaurantController::class, 'update'])->name('restaurants.update');

    Route::get('/restaurants/delete/{id}', [RestaurantController::class, 'delete'])->name('restaurants.delete');


    Route::get('/users', [UserController::class, 'index'])->name('admin.users');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users/store', [UserController::class, 'store'])->name('users.store');

    Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::post('/users/update/{id}', [UserController::class, 'update'])->name('users.update');

    Route::get('/users/delete/{id}', [UserController::class, 'delete'])->name('users.delete');
    Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        Route::resource('users', UserController::class);
    });

    Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings');
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/update', [SettingController::class, 'update'])->name('settings.update');
    Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        Route::get('/settings', function () {
            return view('admin.settings');
        })->name('settings');
    });

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
