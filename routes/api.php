<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use App\Http\Controllers\Api\{
    CategoryController,
    CustomerController,
    DashboardController,
    ProductController,
    ProductionOrderController,
    PurchaseOrderController,
    RawMaterialController,
    ReportController,
    SaleOrderController,
    StockMovementController,
    SupplierController
};

// Rate limiting configuration
RateLimiter::for('api', function (Request $request) {
    return $request->user()
        ? Limit::perMinute(100)->by($request->user()->id)
        : Limit::perMinute(20)->by($request->ip());
});

Route::middleware(['throttle:api'])->group(function () {

// Categories
Route::apiResource('categories', CategoryController::class);

// Suppliers
Route::apiResource('suppliers', SupplierController::class);

// Customers
Route::apiResource('customers', CustomerController::class);

// Raw Materials
Route::apiResource('raw-materials', RawMaterialController::class);
Route::get('/raw-materials/low-stock/list', [RawMaterialController::class, 'lowStock']);

// Products
Route::apiResource('products', ProductController::class);
Route::get('/products/low-stock/list', [ProductController::class, 'lowStock']);
Route::get('/products/{product}/recipe', [ProductController::class, 'getRecipe']);
Route::post('/products/{product}/recipe', [ProductController::class, 'addRecipeItem']);
Route::delete('/products/{product}/recipe/{rawMaterial}', [ProductController::class, 'removeRecipeItem']);

// Purchase Orders
Route::apiResource('purchase-orders', PurchaseOrderController::class);
Route::post('/purchase-orders/{purchaseOrder}/approve', [PurchaseOrderController::class, 'approve']);
Route::post('/purchase-orders/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive']);
Route::post('/purchase-orders/{purchaseOrder}/cancel', [PurchaseOrderController::class, 'cancel']);

// Sale Orders
Route::apiResource('sale-orders', SaleOrderController::class);
Route::post('/sale-orders/{saleOrder}/approve', [SaleOrderController::class, 'approve']);
Route::post('/sale-orders/{saleOrder}/ship', [SaleOrderController::class, 'ship']);
Route::post('/sale-orders/{saleOrder}/deliver', [SaleOrderController::class, 'deliver']);
Route::post('/sale-orders/{saleOrder}/cancel', [SaleOrderController::class, 'cancel']);

// Production Orders
Route::apiResource('production-orders', ProductionOrderController::class);
Route::post('/production-orders/{productionOrder}/start', [ProductionOrderController::class, 'start']);
Route::post('/production-orders/{productionOrder}/complete', [ProductionOrderController::class, 'complete']);
Route::post('/production-orders/{productionOrder}/cancel', [ProductionOrderController::class, 'cancel']);

// Stock Movements
Route::get('/stock-movements', [StockMovementController::class, 'index']);
Route::post('/stock-movements/adjust', [StockMovementController::class, 'adjust']);
Route::get('/stock-movements/{type}/{id}', [StockMovementController::class, 'getByItem']);

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
Route::get('/dashboard/alerts', [DashboardController::class, 'alerts']);

// Reports
Route::get('/reports/inventory', [ReportController::class, 'inventory']);
Route::get('/reports/movements', [ReportController::class, 'movements']);
Route::get('/reports/low-stock', [ReportController::class, 'lowStock']);
Route::get('/reports/production', [ReportController::class, 'production']);
Route::get('/reports/sales', [ReportController::class, 'sales']);
Route::get('/reports/purchases', [ReportController::class, 'purchases']);

}); // End of Route::middleware group
