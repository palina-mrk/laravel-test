<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Products/Index'))->name('home');

Route::get('/product/{id}', fn (string $id) => Inertia::render('Products/Show', [
    'id' => (int) $id,
]))->whereNumber('id')->name('product.show');

Route::get('/login', fn () => Inertia::render('Auth/Login'))->name('login');

Route::get('/admin/products', fn () => Inertia::render('Admin/Products/Index'))->name('admin.products.index');

Route::get('/admin/products/create', fn () => Inertia::render('Admin/Products/Form', [
    'productId' => null,
]))->name('admin.products.create');

Route::get('/admin/products/{id}/edit', fn (string $id) => Inertia::render('Admin/Products/Form', [
    'productId' => (int) $id,
]))->whereNumber('id')->name('admin.products.edit');
