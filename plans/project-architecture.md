# Stock Manager - Arquitetura Completa do Projeto

## Visão Geral

Sistema de Gerenciamento de Estoque Laravel para controle de matérias-primas, produtos acabados, movimentações, fornecedores, clientes e ordens de produção.

## Entidades do Sistema

### 1. **Users** (Já existe)
- Usuários do sistema
- Autenticação e autorização

### 2. **RawMaterials** (Existente)
- Matérias-primas/insumos
- Estoque atual, custo unitário

### 3. **Products** (Existente)
- Produtos acabados
- SKU, estoque, custo

### 4. **ProductRawMaterial** (Nova)
- Relacionamento N:M entre Produtos e Matérias-primas
- Define a "receita" de cada produto
- Campos: `product_id`, `raw_material_id`, `quantity_required`, `waste_percentage`

### 5. **Suppliers** (Nova)
- Fornecedores de matérias-primas
- Dados: nome, contato, endereço, CNPJ, etc.

### 6. **Customers** (Nova)
- Clientes que compram produtos
- Dados: nome, contato, endereço, CPF/CNPJ

### 7. **StockMovements** (Nova)
- Movimentações de estoque (entrada/saída)
- Campos: `type` [in/out], `quantity`, `reason`, `reference_type`, `reference_id`
- Polimórfica: pode referenciar PurchaseOrder, SaleOrder, ProductionOrder

### 8. **PurchaseOrders** (Nova)
- Pedidos de compra de matérias-primas
- Status: draft, pending, approved, received, cancelled
- Relacionamento com Supplier

### 9. **PurchaseOrderItems** (Nova)
- Itens de um pedido de compra
- Campos: `purchase_order_id`, `raw_material_id`, `quantity`, `unit_price`

### 10. **SaleOrders** (Nova)
- Pedidos de venda de produtos
- Status: draft, pending, approved, shipped, delivered, cancelled
- Relacionamento com Customer

### 11. **SaleOrderItems** (Nova)
- Itens de um pedido de venda
- Campos: `sale_order_id`, `product_id`, `quantity`, `unit_price`

### 12. **ProductionOrders** (Nova)
- Ordens de fabricação/produção
- Transforma matérias-primas em produtos
- Status: draft, in_progress, completed, cancelled

### 13. **ProductionOrderMaterials** (Nova)
- Matérias-primas consumidas na produção
- Campos: `production_order_id`, `raw_material_id`, `quantity_used`, `quantity_wasted`

### 14. **Categories** (Nova)
- Categorias para produtos e matérias-primas
- Hierarquia possível (parent_id)

### 15. **InventoryCounts** (Nova)
- Contagens de inventário físico
- Status: pending, completed, adjusted

### 16. **InventoryCountItems** (Nova)
- Itens contados no inventário
- Campos: `inventory_count_id`, `product_id`/`raw_material_id`, `expected_quantity`, `actual_quantity`

---

## Diagrama ER (Entidade-Relacionamento)

```mermaid
erDiagram
    USERS ||--o{ PURCHASE_ORDERS : creates
    USERS ||--o{ SALE_ORDERS : creates
    USERS ||--o{ PRODUCTION_ORDERS : creates
    
    SUPPLIERS ||--o{ PURCHASE_ORDERS : supplies
    CUSTOMERS ||--o{ SALE_ORDERS : buys
    
    CATEGORIES ||--o{ PRODUCTS : categorizes
    CATEGORIES ||--o{ RAW_MATERIALS : categorizes
    
    PRODUCTS ||--o{ PRODUCT_RAW_MATERIALS : composed_of
    RAW_MATERIALS ||--o{ PRODUCT_RAW_MATERIALS : used_in
    
    PRODUCTS ||--o{ SALE_ORDER_ITEMS : sold_in
    SALE_ORDERS ||--o{ SALE_ORDER_ITEMS : contains
    
    RAW_MATERIALS ||--o{ PURCHASE_ORDER_ITEMS : purchased_in
    PURCHASE_ORDERS ||--o{ PURCHASE_ORDER_ITEMS : contains
    
    PRODUCTS ||--o{ PRODUCTION_ORDERS : produces
    PRODUCTION_ORDERS ||--o{ PRODUCTION_ORDER_MATERIALS : consumes
    RAW_MATERIALS ||--o{ PRODUCTION_ORDER_MATERIALS : consumed_in
    
    PRODUCTS ||--o{ STOCK_MOVEMENTS : tracks
    RAW_MATERIALS ||--o{ STOCK_MOVEMENTS : tracks
    
    PRODUCTS ||--o{ INVENTORY_COUNT_ITEMS : counted_in
    RAW_MATERIALS ||--o{ INVENTORY_COUNT_ITEMS : counted_in
    INVENTORY_COUNTS ||--o{ INVENTORY_COUNT_ITEMS : contains
    
    USERS {
        int id PK
        string name
        string email
        string password
        enum role
    }
    
    SUPPLIERS {
        int id PK
        string name
        string contact_name
        string email
        string phone
        string address
        string document
        boolean is_active
    }
    
    CUSTOMERS {
        int id PK
        string name
        string contact_name
        string email
        string phone
        string address
        string document
        boolean is_active
    }
    
    CATEGORIES {
        int id PK
        string name
        string description
        int parent_id FK
        enum type
    }
    
    RAW_MATERIALS {
        int id PK
        string name
        text description
        string unit
        decimal stock_quantity
        decimal unit_cost
        decimal min_stock_level
        int category_id FK
        int supplier_id FK
    }
    
    PRODUCTS {
        int id PK
        string name
        text description
        string sku
        string unit
        decimal stock_quantity
        decimal unit_cost
        decimal sale_price
        decimal min_stock_level
        int category_id FK
    }
    
    PRODUCT_RAW_MATERIALS {
        int id PK
        int product_id FK
        int raw_material_id FK
        decimal quantity_required
        decimal waste_percentage
    }
    
    PURCHASE_ORDERS {
        int id PK
        string order_number
        int supplier_id FK
        int user_id FK
        enum status
        date expected_date
        date received_date
        decimal total_amount
        text notes
    }
    
    PURCHASE_ORDER_ITEMS {
        int id PK
        int purchase_order_id FK
        int raw_material_id FK
        decimal quantity
        decimal unit_price
        decimal total_price
    }
    
    SALE_ORDERS {
        int id PK
        string order_number
        int customer_id FK
        int user_id FK
        enum status
        date order_date
        date shipped_date
        date delivery_date
        decimal total_amount
        text notes
    }
    
    SALE_ORDER_ITEMS {
        int id PK
        int sale_order_id FK
        int product_id FK
        decimal quantity
        decimal unit_price
        decimal total_price
    }
    
    PRODUCTION_ORDERS {
        int id PK
        string order_number
        int product_id FK
        int user_id FK
        enum status
        decimal quantity_planned
        decimal quantity_produced
        date start_date
        date end_date
        text notes
    }
    
    PRODUCTION_ORDER_MATERIALS {
        int id PK
        int production_order_id FK
        int raw_material_id FK
        decimal quantity_required
        decimal quantity_used
        decimal quantity_wasted
    }
    
    STOCK_MOVEMENTS {
        int id PK
        enum type
        enum item_type
        int item_id
        decimal quantity
        decimal balance_after
        string reason
        string reference_type
        int reference_id
        int user_id FK
        timestamp created_at
    }
    
    INVENTORY_COUNTS {
        int id PK
        string count_number
        enum status
        date count_date
        int user_id FK
        text notes
    }
    
    INVENTORY_COUNT_ITEMS {
        int id PK
        int inventory_count_id FK
        enum item_type
        int item_id
        decimal expected_quantity
        decimal actual_quantity
        decimal difference
    }
```

---

## Estrutura de Diretórios Proposta

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   │   ├── AuthController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── CustomerController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── InventoryCountController.php
│   │   │   ├── ProductController.php         [EXISTENTE]
│   │   │   ├── ProductionOrderController.php
│   │   │   ├── PurchaseOrderController.php
│   │   │   ├── RawMaterialController.php     [EXISTENTE]
│   │   │   ├── ReportController.php
│   │   │   ├── SaleOrderController.php
│   │   │   ├── StockMovementController.php
│   │   │   └── SupplierController.php
│   │   └── Controller.php                    [EXISTENTE]
│   ├── Middleware/
│   │   ├── RoleMiddleware.php
│   │   └── CheckPermission.php
│   ├── Requests/
│   │   ├── StoreCategoryRequest.php
│   │   ├── StoreCustomerRequest.php
│   │   ├── StoreInventoryCountRequest.php
│   │   ├── StoreProductRequest.php
│   │   ├── StoreProductionOrderRequest.php
│   │   ├── StorePurchaseOrderRequest.php
│   │   ├── StoreRawMaterialRequest.php
│   │   ├── StoreSaleOrderRequest.php
│   │   ├── StoreSupplierRequest.php
│   │   └── UpdateStockRequest.php
│   └── Resources/
│       ├── CategoryResource.php
│       ├── CustomerResource.php
│       ├── InventoryCountResource.php
│       ├── ProductResource.php
│       ├── ProductionOrderResource.php
│       ├── PurchaseOrderResource.php
│       ├── RawMaterialResource.php
│       ├── SaleOrderResource.php
│       ├── StockMovementResource.php
│       └── SupplierResource.php
├── Models/
│   ├── Category.php
│   ├── Customer.php
│   ├── InventoryCount.php
│   ├── InventoryCountItem.php
│   ├── Product.php                    [EXISTENTE - expandir]
│   ├── ProductRawMaterial.php
│   ├── ProductionOrder.php
│   ├── ProductionOrderMaterial.php
│   ├── PurchaseOrder.php
│   ├── PurchaseOrderItem.php
│   ├── RawMaterial.php                [EXISTENTE - expandir]
│   ├── SaleOrder.php
│   ├── SaleOrderItem.php
│   ├── StockMovement.php
│   ├── Supplier.php
│   └── User.php                       [EXISTENTE - expandir]
├── Services/
│   ├── StockService.php
│   ├── ProductionService.php
│   └── ReportService.php
├── Observers/
│   ├── ProductObserver.php
│   ├── RawMaterialObserver.php
│   ├── PurchaseOrderObserver.php
│   ├── SaleOrderObserver.php
│   └── ProductionOrderObserver.php
├── Events/
│   ├── StockLowEvent.php
│   ├── OrderStatusChangedEvent.php
│   └── ProductionCompletedEvent.php
├── Listeners/
│   ├── SendStockLowNotification.php
│   └── UpdateStockOnOrderStatusChange.php
├── Notifications/
│   ├── StockLowNotification.php
│   └── OrderStatusNotification.php
└── Policies/
    ├── ProductPolicy.php
    ├── RawMaterialPolicy.php
    ├── PurchaseOrderPolicy.php
    └── SaleOrderPolicy.php

database/
├── factories/
│   ├── CategoryFactory.php
│   ├── CustomerFactory.php
│   ├── InventoryCountFactory.php
│   ├── ProductFactory.php
│   ├── ProductionOrderFactory.php
│   ├── PurchaseOrderFactory.php
│   ├── RawMaterialFactory.php
│   ├── SaleOrderFactory.php
│   ├── StockMovementFactory.php
│   ├── SupplierFactory.php
│   └── UserFactory.php               [EXISTENTE]
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php           [EXISTENTE]
│   ├── 0001_01_01_000001_create_cache_table.php           [EXISTENTE]
│   ├── 0001_01_01_000002_create_jobs_table.php            [EXISTENTE]
│   ├── 2026_02_24_210945_create_raw_materials_table.php   [EXISTENTE]
│   ├── 2026_02_26_195235_create_products_table.php        [EXISTENTE]
│   ├── 2026_03_03_000001_create_categories_table.php      [NOVA]
│   ├── 2026_03_03_000002_create_suppliers_table.php       [NOVA]
│   ├── 2026_03_03_000003_create_customers_table.php       [NOVA]
│   ├── 2026_03_03_000004_create_product_raw_material_table.php    [NOVA]
│   ├── 2026_03_03_000005_create_purchase_orders_table.php [NOVA]
│   ├── 2026_03_03_000006_create_purchase_order_items_table.php    [NOVA]
│   ├── 2026_03_03_000007_create_sale_orders_table.php     [NOVA]
│   ├── 2026_03_03_000008_create_sale_order_items_table.php        [NOVA]
│   ├── 2026_03_03_000009_create_production_orders_table.php       [NOVA]
│   ├── 2026_03_03_000010_create_production_order_materials_table.php  [NOVA]
│   ├── 2026_03_03_000011_create_stock_movements_table.php [NOVA]
│   └── 2026_03_03_000012_create_inventory_counts_table.php        [NOVA]
└── seeders/
    ├── CategorySeeder.php
    ├── CustomerSeeder.php
    ├── DatabaseSeeder.php           [EXISTENTE]
    ├── ProductSeeder.php
    ├── RawMaterialSeeder.php
    ├── SupplierSeeder.php
    └── UserSeeder.php

routes/
├── api.php                          [EXISTENTE - expandir]
└── web.php                          [EXISTENTE]

tests/
├── Feature/
│   ├── Api/
│   │   ├── AuthTest.php
│   │   ├── CategoryTest.php
│   │   ├── CustomerTest.php
│   │   ├── ProductTest.php
│   │   ├── ProductionOrderTest.php
│   │   ├── PurchaseOrderTest.php
│   │   ├── RawMaterialTest.php
│   │   ├── SaleOrderTest.php
│   │   ├── StockMovementTest.php
│   │   └── SupplierTest.php
│   └── ExampleTest.php              [EXISTENTE]
└── Unit/
    ├── Services/
    │   ├── StockServiceTest.php
    │   └── ProductionServiceTest.php
    └── ExampleTest.php              [EXISTENTE]
```

---

## APIs REST Endpoints

### Autenticação
- `POST   /api/auth/login` - Login
- `POST   /api/auth/logout` - Logout
- `POST   /api/auth/refresh` - Refresh token
- `GET    /api/auth/me` - Perfil do usuário
- `PUT    /api/auth/me` - Atualizar perfil

### Categorias
- `GET    /api/categories` - Listar categorias
- `POST   /api/categories` - Criar categoria
- `GET    /api/categories/{id}` - Mostrar categoria
- `PUT    /api/categories/{id}` - Atualizar categoria
- `DELETE /api/categories/{id}` - Deletar categoria

### Fornecedores
- `GET    /api/suppliers` - Listar fornecedores
- `POST   /api/suppliers` - Criar fornecedor
- `GET    /api/suppliers/{id}` - Mostrar fornecedor
- `PUT    /api/suppliers/{id}` - Atualizar fornecedor
- `DELETE /api/suppliers/{id}` - Deletar fornecedor

### Clientes
- `GET    /api/customers` - Listar clientes
- `POST   /api/customers` - Criar cliente
- `GET    /api/customers/{id}` - Mostrar cliente
- `PUT    /api/customers/{id}` - Atualizar cliente
- `DELETE /api/customers/{id}` - Deletar cliente

### Matérias-Primas
- `GET    /api/raw-materials` - Listar matérias-primas
- `POST   /api/raw-materials` - Criar matéria-prima
- `GET    /api/raw-materials/{id}` - Mostrar matéria-prima
- `PUT    /api/raw-materials/{id}` - Atualizar matéria-prima
- `DELETE /api/raw-materials/{id}` - Deletar matéria-prima
- `GET    /api/raw-materials/low-stock` - Listar com estoque baixo

### Produtos
- `GET    /api/products` - Listar produtos
- `POST   /api/products` - Criar produto
- `GET    /api/products/{id}` - Mostrar produto
- `PUT    /api/products/{id}` - Atualizar produto
- `DELETE /api/products/{id}` - Deletar produto
- `GET    /api/products/{id}/recipe` - Ver receita do produto
- `POST   /api/products/{id}/recipe` - Adicionar item à receita
- `GET    /api/products/low-stock` - Listar com estoque baixo

### Pedidos de Compra
- `GET    /api/purchase-orders` - Listar pedidos
- `POST   /api/purchase-orders` - Criar pedido
- `GET    /api/purchase-orders/{id}` - Mostrar pedido
- `PUT    /api/purchase-orders/{id}` - Atualizar pedido
- `DELETE /api/purchase-orders/{id}` - Deletar pedido
- `POST   /api/purchase-orders/{id}/approve` - Aprovar pedido
- `POST   /api/purchase-orders/{id}/receive` - Receber pedido
- `POST   /api/purchase-orders/{id}/cancel` - Cancelar pedido

### Pedidos de Venda
- `GET    /api/sale-orders` - Listar pedidos
- `POST   /api/sale-orders` - Criar pedido
- `GET    /api/sale-orders/{id}` - Mostrar pedido
- `PUT    /api/sale-orders/{id}` - Atualizar pedido
- `DELETE /api/sale-orders/{id}` - Deletar pedido
- `POST   /api/sale-orders/{id}/approve` - Aprovar pedido
- `POST   /api/sale-orders/{id}/ship` - Enviar pedido
- `POST   /api/sale-orders/{id}/deliver` - Entregar pedido
- `POST   /api/sale-orders/{id}/cancel` - Cancelar pedido

### Ordens de Produção
- `GET    /api/production-orders` - Listar ordens
- `POST   /api/production-orders` - Criar ordem
- `GET    /api/production-orders/{id}` - Mostrar ordem
- `PUT    /api/production-orders/{id}` - Atualizar ordem
- `DELETE /api/production-orders/{id}` - Deletar ordem
- `POST   /api/production-orders/{id}/start` - Iniciar produção
- `POST   /api/production-orders/{id}/complete` - Completar produção
- `POST   /api/production-orders/{id}/cancel` - Cancelar ordem

### Movimentações de Estoque
- `GET    /api/stock-movements` - Listar movimentações
- `POST   /api/stock-movements/adjust` - Ajustar estoque
- `GET    /api/stock-movements/{type}/{id}` - Movimentações por item

### Inventário
- `GET    /api/inventory-counts` - Listar contagens
- `POST   /api/inventory-counts` - Criar contagem
- `GET    /api/inventory-counts/{id}` - Mostrar contagem
- `PUT    /api/inventory-counts/{id}` - Atualizar contagem
- `POST   /api/inventory-counts/{id}/complete` - Finalizar contagem
- `POST   /api/inventory-counts/{id}/adjust` - Aplicar ajustes

### Dashboard e Relatórios
- `GET    /api/dashboard` - Dados do dashboard
- `GET    /api/reports/inventory` - Relatório de inventário
- `GET    /api/reports/movements` - Relatório de movimentações
- `GET    /api/reports/valuation` - Avaliação de estoque

---

## Fluxos de Processo

### 1. Pedido de Compra
```
Draft -> Pending -> Approved -> Received
   |        |         |          |
   |        |         |          v
   |        |         |      [Atualiza estoque]
   |        |         v
   |        |     [Notifica fornecedor]
   |        v
   |    [Aguarda aprovação]
   v
[Rascunho editável]
```

### 2. Pedido de Venda
```
Draft -> Pending -> Approved -> Shipped -> Delivered
   |        |         |          |          |
   |        |         |          |          v
   |        |         |          |      [Confirma venda]
   |        |         |          v
   |        |         |      [Baixa no estoque]
   |        |         v
   |        |     [Reserva estoque]
   |        v
   |    [Aguarda aprovação]
   v
[Rascunho editável]
```

### 3. Ordem de Produção
```
Draft -> In Progress -> Completed
   |          |            |
   |          |            v
   |          |        [Atualiza estoques:
   |          |         - Baixa matérias-primas
   |          |         + Entrada produtos]
   |          v
   |      [Consumo matérias-primas]
   v
[Valida disponibilidade]
```

---

## Regras de Negócio Importantes

### Controle de Estoque
1. **Estoque não pode ficar negativo** (configurável)
2. **Movimentações sempre registram histórico**
3. **Custo médio ponderado** para valorização de estoque
4. **Alertas de estoque mínimo** para produtos e matérias-primas

### Pedidos
1. **Somente rascunhos podem ser editados**
2. **Cancelamento gera estorno de estoque** (se aplicável)
3. **Números de pedido únicos e sequenciais**

### Produção
1. **Validação de disponibilidade** de matérias-primas antes de iniciar
2. **Cálculo automático** do custo do produto baseado nas matérias-primas
3. **Registro de perdas/waste** na produção

---

## Permissões de Acesso (Roles)

- **Admin**: Acesso total
- **Manager**: Gerencia pedidos, produção, relatórios
- **Operator**: Operações diárias (movimentações, produção)
- **Viewer**: Apenas visualização
