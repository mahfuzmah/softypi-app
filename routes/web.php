<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SoftypiController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\ProductController;

Route::get('/', [SoftypiController::class, 'index'])->name('home');
Route::get('/product-category', [SoftypiController::class, 'category'])->name('category');
Route::get('/product-detail', [SoftypiController::class, 'product'])->name('product');
Route::get('/about-us', [SoftypiController::class, 'about'])->name('about');
Route::get('/contact', [SoftypiController::class, 'contact'])->name('contact');


Route::get('/checkout/index', [CheckoutController::class, 'index'])->name('checkout.index');
Route::get('/cart/index', [CartController::class, 'index'])->name('cart.index');


Route::get('/customer/login', [AuthController::class, 'login'])->name('customer.login');
Route::get('/customer/register', [AuthController::class, 'register'])->name('customer.register');


Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified',])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/category/index', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/category/create', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
    Route::post('/category/edit', [CategoryController::class, 'update'])->name('category.update');
    Route::get('/category/index/{id}', [CategoryController::class, 'delete'])->name('category.delete');

    Route::get('/user/index', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');

    Route::get('/sub-category/index', [SubCategoryController::class, 'index'])->name('subCategory.index');
    Route::get('/sub-category/create', [SubCategoryController::class, 'create'])->name('subCategory.create');
    Route::post('/sub-category/create', [SubCategoryController::class, 'store'])->name('subCategory.store');
    Route::get('/sub-category/edit/{id}', [SubCategoryController::class, 'edit'])->name('subCategory.edit');
    Route::post('/sub-category/edit', [SubCategoryController::class, 'update'])->name('subCategory.update');
    Route::get('/sub-category/index/{id}', [SubCategoryController::class, 'delete'])->name('subCategory.delete');

    Route::get('/brand/index', [BrandController::class, 'index'])->name('brand.index');
    Route::get('/brand/create', [BrandController::class, 'create'])->name('brand.create');
    Route::post('/brand/create', [BrandController::class, 'store'])->name('brand.store');
    Route::get('/brand/edit/{id}', [BrandController::class, 'edit'])->name('brand.edit');
    Route::post('/brand/edit', [BrandController::class, 'update'])->name('brand.update');
    Route::get('/brand/index/{id}', [BrandController::class, 'delete'])->name('brand.delete');

    //Route::resource('brand', BrandController::class);

    Route::get('/unit/index', [UnitController::class, 'index'])->name('unit.index');
    Route::get('/unit/create', [UnitController::class, 'create'])->name('unit.create');
    Route::post('/unit/create', [UnitController::class, 'store'])->name('unit.store');
    Route::get('/unit/edit/{id}', [UnitController::class, 'edit'])->name('unit.edit');
    Route::post('/unit/edit', [UnitController::class, 'update'])->name('unit.update');
    Route::get('/unit/index/{id}', [UnitController::class, 'delete'])->name('unit.delete');

    Route::resource('product', ProductController::class);

});
