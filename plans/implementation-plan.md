# Plano de Implementação - Stock Manager

## Fase 1: Correções e Melhorias nas Entidades Existentes

### 1.1 Corrigir Product.php
- Corrigir typo no fillable: `unit_cost,` (remover vírgula do final)
- Adicionar relacionamentos
- Adicionar scopes

### 1.2 Atualizar Migration de Products
- Adicionar campos: `sale_price`, `min_stock_level`, `category_id`

### 1.3 Atualizar Migration de Raw Materials
- Adicionar campos: `min_stock_level`, `category_id`, `supplier_id`

---

## Fase 2: Criar Models e Migrations (Base)

### 2.1 Categories
**Model:** [`app/Models/Category.php`](app/Models/Category.php)
**Migration:** `2026_03_03_000001_create_categories_table.php`
```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->timestamps();
    $table->string('name');
    $table->text('description')->nullable();
    $table->foreignId('parent_id')->nullable()->constrained('categories');
    $table->enum('type', ['product', 'raw_material', 'both'])->default('both');
    $table->boolean('is_active')->default(true);
});
```

### 2.2 Suppliers
**Model:** [`app/Models/Supplier.php`](app/Models/Supplier.php)
**Migration:** `2026_03_03_000002_create_suppliers_table.php`
```php
Schema::create('suppliers', function (Blueprint $table) {
    $table->id();
    $table->timestamps();
    $table->string('name');
    $table->string('contact_name')->nullable();
    $table->string('email')->nullable();
    $table->string('phone')->nullable();
    $table->text('address')->nullable();
    $table->string('document')->nullable(); // CNPJ/CPF
    $table->boolean('is_active')->default(true);
});
```

### 2.3 Customers
**Model:** [`app/Models/Customer.php`](app/Models/Customer.php)
**Migration:** `2026_03_03_000003_create_customers_table.php`
```php
Schema::create('customers', function (Blueprint $table) {
    $table->id();
    $table->timestamps();
    $table->string('name');
    $table->string('contact_name')->nullable();
    $table->string('email')->nullable();
    $table->string('phone')->nullable();
    $table->text('address')->nullable();
    $table->string('document')->nullable(); // CPF/CNPJ
    $table->boolean('is_active')->default(true);
});
```

### 2.4 ProductRawMaterial (Tabela Pivot)
**Model:** [`app/Models/ProductRawMaterial.php`](app/Models/ProductRawMaterial.php)
**Migration:** `2026_03_03_000004_create_product_raw_material_table.php`
```php
Schema::create('product_raw_material', function (Blueprint $table) {
    $table->id();
    $table->timestamps();
    $table->foreignId('product_id')->constrained()->onDelete('cascade');
    $table->foreignId('raw_material_id')->constrained()->onDelete('cascade');
    $table->decimal('quantity_required', 15, 4);
    $table->decimal('waste_percentage', 5, 2)->default(0);
    $table->unique(['product_id', 'raw_material_id']);
});
```

### 2.5 PurchaseOrders
**Model:** [`app/Models/PurchaseOrder.php`](app/Models/PurchaseOrder.php)
**Migration:** `2026_03_03_000005_create_purchase_orders_table.php`
```php
Schema::create('purchase_orders', function (Blueprint $table) {
    $table->id();
    $table->timestamps();
    $table->string('order_number')->unique();
    $table->foreignId('supplier_id')->constrained();
    $table->foreignId('user_id')->constrained();
    $table->enum('status', ['draft', 'pending', 'approved', 'partially_received', 'received', 'cancelled'])->default('draft');
    $table->date('expected_date')->nullable();
    $table->date('received_date')->nullable();
    $table->decimal('total_amount', 15, 2)->default(0);
    $table->text('notes')->nullable();
});
```

### 2.6 PurchaseOrderItems
**Model:** [`app/Models/PurchaseOrderItem.php`](app/Models/PurchaseOrderItem.php)
**Migration:** `2026_03_03_000006_create_purchase_order_items_table.php`
```php
Schema::create('purchase_order_items', function (Blueprint $table) {
    $table->id();
    $table->timestamps();
    $table->foreignId('purchase_order_id')->constrained()->onDelete('cascade');
    $table->foreignId('raw_material_id')->constrained();
    $table->decimal('quantity', 15, 4);
    $table->decimal('quantity_received', 15, 4)->default(0);
    $table->decimal('unit_price', 15, 4);
    $table->decimal('total_price', 15, 2);
});
```

### 2.7 SaleOrders
**Model:** [`app/Models/SaleOrder.php`](app/Models/SaleOrder.php)
**Migration:** `2026_03_03_000007_create_sale_orders_table.php`
```php
Schema::create('sale_orders', function (Blueprint $table) {
    $table->id();
    $table->timestamps();
    $table->string('order_number')->unique();
    $table->foreignId('customer_id')->constrained();
    $table->foreignId('user_id')->constrained();
    $table->enum('status', ['draft', 'pending', 'approved', 'shipped', 'delivered', 'cancelled'])->default('draft');
    $table->date('order_date');
    $table->date('shipped_date')->nullable();
    $table->date('delivery_date')->nullable();
    $table->decimal('total_amount', 15, 2)->default(0);
    $table->text('notes')->nullable();
});
```

### 2.8 SaleOrderItems
**Model:** [`app/Models/SaleOrderItem.php`](app/Models/SaleOrderItem.php)
**Migration:** `2026_03_03_000008_create_sale_order_items_table.php`
```php
Schema::create('sale_order_items', function (Blueprint $table) {
    $table->id();
    $table->timestamps();
    $table->foreignId('sale_order_id')->constrained()->onDelete('cascade');
    $table->foreignId('product_id')->constrained();
    $table->decimal('quantity', 15, 4);
    $table->decimal('quantity_shipped', 15, 4)->default(0);
    $table->decimal('unit_price', 15, 4);
    $table->decimal('total_price', 15, 2);
});
```

### 2.9 ProductionOrders
**Model:** [`app/Models/ProductionOrder.php`](app/Models/ProductionOrder.php)
**Migration:** `2026_03_03_000009_create_production_orders_table.php`
```php
Schema::create('production_orders', function (Blueprint $table) {
    $table->id();
    $table->timestamps();
    $table->string('order_number')->unique();
    $table->foreignId('product_id')->constrained();
    $table->foreignId('user_id')->constrained();
    $table->enum('status', ['draft', 'in_progress', 'completed', 'cancelled'])->default('draft');
    $table->decimal('quantity_planned', 15, 4);
    $table->decimal('quantity_produced', 15, 4)->default(0);
    $table->dateTime('start_date')->nullable();
    $table->dateTime('end_date')->nullable();
    $table->text('notes')->nullable();
});
```

### 2.10 ProductionOrderMaterials
**Model:** [`app/Models/ProductionOrderMaterial.php`](app/Models/ProductionOrderMaterial.php)
**Migration:** `2026_03_03_000010_create_production_order_materials_table.php`
```php
Schema::create('production_order_materials', function (Blueprint $table) {
    $table->id();
    $table->timestamps();
    $table->foreignId('production_order_id')->constrained()->onDelete('cascade');
    $table->foreignId('raw_material_id')->constrained();
    $table->decimal('quantity_required', 15, 4);
    $table->decimal('quantity_used', 15, 4)->default(0);
    $table->decimal('quantity_wasted', 15, 4)->default(0);
});
```

### 2.11 StockMovements
**Model:** [`app/Models/StockMovement.php`](app/Models/StockMovement.php)
**Migration:** `2026_03_03_000011_create_stock_movements_table.php`
```php
Schema::create('stock_movements', function (Blueprint $table) {
    $table->id();
    $table->timestamps();
    $table->enum('type', ['in', 'out', 'adjustment']);
    $table->morphs('item'); // product ou raw_material
    $table->decimal('quantity', 15, 4);
    $table->decimal('balance_after', 15, 4);
    $table->string('reason');
    $table->nullableMorphs('reference'); // purchase_order, sale_order, production_order
    $table->foreignId('user_id')->constrained();
    $table->text('notes')->nullable();
});
```

### 2.12 InventoryCounts
**Model:** [`app/Models/InventoryCount.php`](app/Models/InventoryCount.php)
**Migration:** `2026_03_03_000012_create_inventory_counts_table.php`
```php
Schema::create('inventory_counts', function (Blueprint $table) {
    $table->id();
    $table->timestamps();
    $table->string('count_number')->unique();
    $table->enum('status', ['draft', 'in_progress', 'completed', 'adjusted'])->default('draft');
    $table->date('count_date');
    $table->foreignId('user_id')->constrained();
    $table->enum('type', ['full', 'partial', 'product', 'raw_material'])->default('full');
    $table->text('notes')->nullable();
});
```

### 2.13 InventoryCountItems
**Model:** [`app/Models/InventoryCountItem.php`](app/Models/InventoryCountItem.php)
**Migration:** `2026_03_03_000013_create_inventory_count_items_table.php`
```php
Schema::create('inventory_count_items', function (Blueprint $table) {
    $table->id();
    $table->timestamps();
    $table->foreignId('inventory_count_id')->constrained()->onDelete('cascade');
    $table->morphs('item'); // product ou raw_material
    $table->decimal('expected_quantity', 15, 4);
    $table->decimal('actual_quantity', 15, 4)->nullable();
    $table->decimal('difference', 15, 4)->nullable();
    $table->boolean('is_counted')->default(false);
});
```

---

## Fase 3: Criar Controllers e APIs

### 3.1 Controllers a Criar
1. [`AuthController.php`](app/Http/Controllers/Api/AuthController.php) - Autenticação
2. [`CategoryController.php`](app/Http/Controllers/Api/CategoryController.php) - Categorias
3. [`CustomerController.php`](app/Http/Controllers/Api/CustomerController.php) - Clientes
4. [`SupplierController.php`](app/Http/Controllers/Api/SupplierController.php) - Fornecedores
5. [`PurchaseOrderController.php`](app/Http/Controllers/Api/PurchaseOrderController.php) - Pedidos de compra
6. [`SaleOrderController.php`](app/Http/Controllers/Api/SaleOrderController.php) - Pedidos de venda
7. [`ProductionOrderController.php`](app/Http/Controllers/Api/ProductionOrderController.php) - Ordens de produção
8. [`StockMovementController.php`](app/Http/Controllers/Api/StockMovementController.php) - Movimentações
9. [`InventoryCountController.php`](app/Http/Controllers/Api/InventoryCountController.php) - Inventário
10. [`DashboardController.php`](app/Http/Controllers/Api/DashboardController.php) - Dashboard
11. [`ReportController.php`](app/Http/Controllers/Api/ReportController.php) - Relatórios

### 3.2 Atualizar Controllers Existentes
1. [`ProductController.php`](app/Http/Controllers/Api/ProductController.php) - Adicionar métodos de receita
2. [`RawMaterialController.php`](app/Http/Controllers/Api/RawMaterialController.php) - Adicionar métodos extras

---

## Fase 4: Services e Lógica de Negócio

### 4.1 StockService
**Arquivo:** [`app/Services/StockService.php`](app/Services/StockService.php)

Métodos:
- `addStock($item, $quantity, $reason, $reference)` - Adicionar estoque
- `removeStock($item, $quantity, $reason, $reference)` - Remover estoque
- `adjustStock($item, $quantity, $reason)` - Ajustar estoque
- `getStockLevel($item)` - Obter nível de estoque
- `checkLowStock()` - Verificar estoque baixo
- `calculateAverageCost($item, $newQuantity, $newCost)` - Calcular custo médio

### 4.2 ProductionService
**Arquivo:** [`app/Services/ProductionService.php`](app/Services/ProductionService.php)

Métodos:
- `validateMaterials($productionOrder)` - Validar disponibilidade
- `startProduction($productionOrder)` - Iniciar produção
- `completeProduction($productionOrder, $quantity, $wasteData)` - Completar
- `calculateProductCost($product)` - Calcular custo baseado na receita
- `getRequiredMaterials($product, $quantity)` - Calcular materiais necessários

### 4.3 ReportService
**Arquivo:** [`app/Services/ReportService.php`](app/Services/ReportService.php)

Métodos:
- `getInventoryValuation()` - Valorização do estoque
- `getStockMovements($startDate, $endDate)` - Movimentações
- `getLowStockReport()` - Relatório de estoque baixo
- `getProductionReport($startDate, $endDate)` - Relatório de produção
- `getSalesReport($startDate, $endDate)` - Relatório de vendas
- `getPurchaseReport($startDate, $endDate)` - Relatório de compras

---

## Fase 5: Eventos e Listeners

### 5.1 Eventos
1. `StockLowEvent` - Disparado quando estoque fica abaixo do mínimo
2. `OrderStatusChangedEvent` - Status de pedido alterado
3. `ProductionCompletedEvent` - Produção finalizada
4. `StockMovementEvent` - Movimentação de estoque

### 5.2 Listeners
1. `SendStockLowNotification` - Enviar notificação de estoque baixo
2. `UpdateStockOnOrderStatusChange` - Atualizar estoque em mudança de status
3. `LogStockMovement` - Registrar movimentação

---

## Fase 6: Requests e Resources

### 6.1 Form Requests
Criar em [`app/Http/Requests/`](app/Http/Requests/):
- `StoreCategoryRequest.php`
- `UpdateCategoryRequest.php`
- `StoreSupplierRequest.php`
- `UpdateSupplierRequest.php`
- `StoreCustomerRequest.php`
- `UpdateCustomerRequest.php`
- `StorePurchaseOrderRequest.php`
- `UpdatePurchaseOrderRequest.php`
- `StoreSaleOrderRequest.php`
- `UpdateSaleOrderRequest.php`
- `StoreProductionOrderRequest.php`
- `UpdateProductionOrderRequest.php`
- `StockAdjustmentRequest.php`

### 6.2 API Resources
Criar em [`app/Http/Resources/`](app/Http/Resources/):
- `CategoryResource.php`
- `SupplierResource.php`
- `CustomerResource.php`
- `PurchaseOrderResource.php`
- `PurchaseOrderItemResource.php`
- `SaleOrderResource.php`
- `SaleOrderItemResource.php`
- `ProductionOrderResource.php`
- `ProductionOrderMaterialResource.php`
- `StockMovementResource.php`
- `InventoryCountResource.php`

---

## Fase 7: Rotas API

Atualizar [`routes/api.php`](routes/api.php):

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    AuthController,
    CategoryController,
    CustomerController,
    DashboardController,
    InventoryCountController,
    ProductController,
    ProductionOrderController,
    PurchaseOrderController,
    RawMaterialController,
    ReportController,
    SaleOrderController,
    StockMovementController,
    SupplierController
};

// Auth
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::put('/auth/me', [AuthController::class, 'updateProfile']);
    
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
    
    // Inventory Counts
    Route::apiResource('inventory-counts', InventoryCountController::class);
    Route::post('/inventory-counts/{inventoryCount}/start', [InventoryCountController::class, 'start']);
    Route::post('/inventory-counts/{inventoryCount}/complete', [InventoryCountController::class, 'complete']);
    Route::post('/inventory-counts/{inventoryCount}/adjust', [InventoryCountController::class, 'adjust']);
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    Route::get('/dashboard/alerts', [DashboardController::class, 'alerts']);
    
    // Reports
    Route::get('/reports/inventory', [ReportController::class, 'inventory']);
    Route::get('/reports/movements', [ReportController::class, 'movements']);
    Route::get('/reports/valuation', [ReportController::class, 'valuation']);
    Route::get('/reports/production', [ReportController::class, 'production']);
    Route::get('/reports/sales', [ReportController::class, 'sales']);
    Route::get('/reports/purchases', [ReportController::class, 'purchases']);
});
```

---

## Fase 8: Seeders e Factories

### 8.1 Factories
Criar factories para:
- Category
- Supplier
- Customer
- Product (atualizar)
- RawMaterial (atualizar)
- PurchaseOrder
- PurchaseOrderItem
- SaleOrder
- SaleOrderItem
- ProductionOrder
- ProductionOrderMaterial
- StockMovement
- InventoryCount
- InventoryCountItem

### 8.2 Seeders
Criar em [`database/seeders/`](database/seeders/):
- `CategorySeeder.php` - Categorias padrão
- `SupplierSeeder.php` - Fornecedores de exemplo
- `CustomerSeeder.php` - Clientes de exemplo
- `ProductSeeder.php` - Produtos de exemplo
- `RawMaterialSeeder.php` - Matérias-primas de exemplo
- `UserSeeder.php` - Usuários padrão (admin, manager, operator)
- `DatabaseSeeder.php` (atualizar)

---

## Fase 9: Testes

### 9.1 Feature Tests
Criar em [`tests/Feature/Api/`](tests/Feature/Api/):
- `AuthTest.php`
- `CategoryTest.php`
- `CustomerTest.php`
- `ProductTest.php`
- `RawMaterialTest.php`
- `SupplierTest.php`
- `PurchaseOrderTest.php`
- `SaleOrderTest.php`
- `ProductionOrderTest.php`
- `StockMovementTest.php`
- `InventoryCountTest.php`
- `DashboardTest.php`
- `ReportTest.php`

### 9.2 Unit Tests
Criar em [`tests/Unit/`](tests/Unit/):
- `Services/StockServiceTest.php`
- `Services/ProductionServiceTest.php`
- `Services/ReportServiceTest.php`
- `Models/ProductTest.php`
- `Models/StockMovementTest.php`

---

## Fase 10: Configurações Adicionais

### 10.1 Configurações
- [`config/stock.php`](config/stock.php) - Configurações do sistema
  - Estoque mínimo padrão
  - Permite estoque negativo
  - Método de custo (FIFO, LIFO, médio)
  - Notificações

### 10.2 Middleware
- [`app/Http/Middleware/RoleMiddleware.php`](app/Http/Middleware/RoleMiddleware.php) - Controle por papel

### 10.3 Policies
- [`app/Policies/ProductPolicy.php`](app/Policies/ProductPolicy.php)
- [`app/Policies/PurchaseOrderPolicy.php`](app/Policies/PurchaseOrderPolicy.php)
- [`app/Policies/SaleOrderPolicy.php`](app/Policies/SaleOrderPolicy.php)
- [`app/Policies/ProductionOrderPolicy.php`](app/Policies/ProductionOrderPolicy.php)

### 10.4 Observers
- [`app/Observers/ProductObserver.php`](app/Observers/ProductObserver.php)
- [`app/Observers/RawMaterialObserver.php`](app/Observers/RawMaterialObserver.php)
- [`app/Observers/PurchaseOrderObserver.php`](app/Observers/PurchaseOrderObserver.php)
- [`app/Observers/SaleOrderObserver.php`](app/Observers/SaleOrderObserver.php)
- [`app/Observers/ProductionOrderObserver.php`](app/Observers/ProductionOrderObserver.php)

---

## Checklist de Implementação

### Semana 1: Base
- [ ] Corrigir models existentes
- [ ] Criar migrations de base
- [ ] Criar models com relacionamentos
- [ ] Criar seeders básicos

### Semana 2: APIs CRUD
- [ ] Controllers básicos (CRUD)
- [ ] Form Requests
- [ ] API Resources
- [ ] Rotas

### Semana 3: Lógica de Negócio
- [ ] Services
- [ ] Eventos e Listeners
- [ ] Observers
- [ ] Movimentações de estoque

### Semana 4: Fluxos Avançados
- [ ] Pedidos de compra (fluxo completo)
- [ ] Pedidos de venda (fluxo completo)
- [ ] Produção (fluxo completo)
- [ ] Inventário

### Semana 5: Finalização
- [ ] Dashboard
- [ ] Relatórios
- [ ] Testes
- [ ] Documentação
