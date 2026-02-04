<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

Route::post('/register', [UserController::class, 'register']);
Route::get('/email/verify-pending/{token}', [UserController::class, 'verifyEmail']);
Route::post('/resend-verification', [UserController::class, 'resendVerification']);
Route::post('/login', [UserController::class, 'login']);

Route::middleware(['auth:sanctum', 'verified'])->group(function () {

    Route::get('/user', [UserController::class, 'getUserDetails']);
    Route::post('/logout', [UserController::class, 'logout']);

    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::get('/user', [CartController::class, 'show']);
        Route::post('/add-item', [CartController::class, 'store']);
        Route::delete('/remove-item/{product_id}', [CartController::class, 'destroy']);
        Route::delete('/clear', [CartController::class, 'clear']);
    });

    Route::prefix('orders')->group(function () {
        Route::post('/checkout', [OrderController::class, 'checkout']);
        Route::get('/my-orders', [OrderController::class, 'myOrders']);
        Route::post('/{id}/cancel', [OrderController::class, 'cancel']);
    });

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/category/{id}/sub-categories', [CategoryController::class, 'show']);
    Route::get('/sub-categories', [SubCategoryController::class, 'index']);
    Route::get('/sub-categories/{id}/products', [SubCategoryController::class, 'show']);

    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/product/{id}', [ProductController::class, 'show']);
    Route::get('/companies', [CompanyController::class, 'index']);
    Route::get('/company/{id}', [CompanyController::class, 'show']);
});


Route::middleware(['auth:sanctum', 'check.user.role'])->group(function () {

    Route::get('/users', [UserController::class, 'getAllUsers']);

    Route::post('/categories/new', [CategoryController::class, 'store']);
    Route::put('/categories/update/{id}', [CategoryController::class, 'update']);
    Route::post('/sub-categories/new', [SubCategoryController::class, 'store']);
    Route::put('/sub-categories/update/{id}', [SubCategoryController::class, 'update']);

    Route::post('/products/new', [ProductController::class, 'store']);
    Route::put('/products/update/{id}', [ProductController::class, 'update']);
    Route::post('/companies/new', [CompanyController::class, 'store']);
    Route::put('/companies/update/{id}', [CompanyController::class, 'update']);

    Route::prefix('admin/orders')->group(function () {
        Route::get('/', [OrderController::class, 'allOrders']);
        Route::get('/{id}', [OrderController::class, 'showOrder']);
        Route::post('/{id}/accept', [OrderController::class, 'acceptOrder']);
    });
});
