<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\SupplierController;
use App\Http\Controllers\Web\CustomerController;
// TODO: Create these controllers when implementing the features
// use App\Http\Controllers\Web\PurchaseOrderController;
// use App\Http\Controllers\Web\SaleOrderController;
// use App\Http\Controllers\Web\ProductionOrderController;
use App\Http\Controllers\Web\StockMovementController;

// Public routes
Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    }
    return redirect('/auth/login');
});

// Authentication routes would go here (Laravel Breeze/Fortify)

// Protected routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', ProductController::class);

    // Categories
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Suppliers
    Route::resource('suppliers', SupplierController::class);

    // Customers
    Route::resource('customers', CustomerController::class);

    // TODO: Uncomment when controllers are created
    // Purchase Orders
    // Route::resource('purchase-orders', PurchaseOrderController::class);
    // Route::post('/purchase-orders/{order}/receive', [PurchaseOrderController::class, 'receive'])
    //     ->name('purchase-orders.receive');

    // Sale Orders
    // Route::resource('sale-orders', SaleOrderController::class);
    // Route::post('/sale-orders/{order}/ship', [SaleOrderController::class, 'ship'])
    //     ->name('sale-orders.ship');

    // Production Orders
    // Route::resource('production-orders', ProductionOrderController::class);
    // Route::post('/production-orders/{order}/start', [ProductionOrderController::class, 'start'])
    //     ->name('production-orders.start');
    // Route::post('/production-orders/{order}/complete', [ProductionOrderController::class, 'complete'])
    //     ->name('production-orders.complete');

    // Stock Movements
    Route::resource('stock-movements', StockMovementController::class)->except(['edit', 'update', 'destroy']);
});

require __DIR__.'/auth.php';
