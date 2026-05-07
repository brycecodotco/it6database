<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\StockTransferController;
use App\Http\Controllers\TransactionController;

// Routes accessible by everyone logged in
Route::middleware(['auth'])->group(function () {
    Route::get('/pos', [TransactionController::class, 'index'])->name('pos');
});

// Routes accessible ONLY by Admins
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('employees', EmployeeController::class);
    Route::get('/employees', [EmployeeController::class, 'index']); 
});


// Home Redirect
Route::redirect('/', '/dashboard');

// Dashboard Route
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// POS System Routes
Route::get('/pos', [TransactionController::class, 'create'])->name('pos.index'); 
Route::post('/pos/checkout', [TransactionController::class, 'store'])->name('pos.store'); 

// Products Routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

// Categories Routes
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

// Branches Routes
Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
Route::put('/branches/{branch}', [BranchController::class, 'update'])->name('branches.update');
Route::delete('/branches/{branch}', [BranchController::class, 'destroy'])->name('branches.destroy');

// Inventory Overview Route
Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
Route::put('/inventory/bulk-update', [InventoryController::class, 'bulkUpdate'])->name('inventory.bulkUpdate');
Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

// Inventory: Stock In Routes
Route::get('/stock-in', [InventoryController::class, 'stockInIndex'])->name('stock-in.index');
Route::post('/stock-in', [InventoryController::class, 'stockInStore'])->name('stock-in.store');

// Inventory: Stock Out / Transfer Routes
Route::get('/stock-out', [StockTransferController::class, 'index'])->name('stock-out.index');
Route::post('/stock-out', [StockTransferController::class, 'store'])->name('stock-out.store');

// Audit Logs
Route::get('/audit', [\App\Http\Controllers\AuditLogController::class, 'index'])->name('audit.index');