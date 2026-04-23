<?php

use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products');
Route::get('/admin/products/create', [AdminController::class, 'create'])->name('admin.products.create');
Route::get('/admin/products/{id}/edit', [AdminController::class, 'edit'])->name('admin.products.edit');