<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\CategoryController;


Route::view('/', 'home')->name('home');


Route::resource('products', ProductController::class);


Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit.index');

Route::resource('inventory', InventoryController::class);

Route::resource('branches', BranchController::class);
Route::resource('categories', CategoryController::class);