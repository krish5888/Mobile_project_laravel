
<?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\BrandController;
// use App\Http\Controllers\MobileController;
// use App\Http\Controllers\CartController;
// use App\Http\Controllers\OrderController;
// use App\Http\Controllers\AuthController;

// Route::get('/', [MobileController::class, 'index']);

// Route::get('/mobiles', [MobileController::class, 'index']);
// Route::get('/mobiles/create', [MobileController::class, 'create']);
// Route::post('/mobiles', [MobileController::class, 'store']);
// Route::get('/mobiles/{id}/edit', [MobileController::class, 'edit']);
// Route::put('/mobiles/{id}', [MobileController::class, 'update']);
// Route::delete('/mobiles/{id}', [MobileController::class, 'destroy']);

// Route::get('/brands', [BrandController::class, 'index']);
// // Route::post('/brands', [BrandController::class, 'store']);
// // Route::delete('/brands/{id}', [BrandController::class, 'destroy']);

// Route::get('/cart', [CartController::class, 'index']);
// Route::post('/cart/add/{id}', [CartController::class, 'add']);
// Route::put('/cart/update/{id}', [CartController::class, 'update']);
// Route::delete('/cart/remove/{id}', [CartController::class, 'remove']);

// Route::get('/checkout', [OrderController::class, 'checkout']);
// Route::post('/checkout', [OrderController::class, 'placeOrder']);
// Route::get('/orders', [OrderController::class, 'index']);
// Route::get('/bill/{id}', [OrderController::class, 'bill']);

// Route::middleware('guest')->group(function () {

//     Route::get('/register', [AuthController::class, 'register'])
//         ->name('register');

//     Route::post('/register', [AuthController::class, 'storeRegister'])
//         ->name('register.store');

//     Route::get('/login', [AuthController::class, 'login'])
//         ->name('login');

//     Route::post('/login', [AuthController::class, 'storeLogin'])
//         ->name('login.store');
// });

// Route::post('/logout', [AuthController::class, 'logout'])
//     ->middleware('auth')
//     ->name('logout');

// Route::middleware('auth')->group(function () {
//     Route::post('/brands', [BrandController::class, 'store']);
//     Route::delete('/brands/{id}', [BrandController::class, 'destroy']);
//     // Cart Routes
//     Route::get('/cart', [CartController::class, 'index']);
//     Route::post('/cart/add/{id}', [CartController::class, 'add']);
//     Route::put('/cart/update/{id}', [CartController::class, 'update']);
//     Route::delete('/cart/remove/{id}', [CartController::class, 'remove']);

//     // Checkout Routes
//     Route::get('/checkout', [OrderController::class, 'checkout']);
//     Route::post('/checkout', [OrderController::class, 'store']);

//     // Order Routes
//     Route::get('/orders', [OrderController::class, 'index']);

//});

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\MobileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;


Route::get('/', [MobileController::class, 'index']);

Route::get('/mobiles', [MobileController::class, 'index']);

Route::get('/brands', [BrandController::class, 'index']);

Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'storeRegister'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'storeLogin'])
        ->name('login.store');

});


Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


Route::middleware('auth')->group(function () {

    Route::post('/brands', [BrandController::class, 'store']);
    Route::delete('/brands/{id}', [BrandController::class, 'destroy']);
    Route::get('/mobiles/create', [MobileController::class, 'create']);
    Route::post('/mobiles', [MobileController::class, 'store']);
    Route::get('/mobiles/{id}/edit', [MobileController::class, 'edit']);
    Route::put('/mobiles/{id}', [MobileController::class, 'update']);
    Route::delete('/mobiles/{id}', [MobileController::class, 'destroy']);
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add/{id}', [CartController::class, 'add']);
    Route::put('/cart/update/{id}', [CartController::class, 'update']);
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove']);
    Route::get('/checkout', [OrderController::class, 'checkout']);
    Route::post('/checkout', [OrderController::class, 'placeOrder']);
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/bill/{id}', [OrderController::class, 'bill']);
});
