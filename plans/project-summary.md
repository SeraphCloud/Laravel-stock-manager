# Resumo do Projeto Stock Manager

## Visão Geral do Sistema

Sistema completo de gerenciamento de estoque desenvolvido em Laravel, com controle de:
- Matérias-primas (insumos)
- Produtos acabados
- Pedidos de compra e venda
- Produção/fabricação
- Movimentações de estoque
- Inventário físico

## Estrutura Atual vs Proposta

### Estrutura Existente (✅)
```
├── Product (Model + Controller + Migration)
├── RawMaterial (Model + Controller + Migration)
└── User (Model padrão Laravel)
```

### Estrutura Completa Proposta (📋)
```
├── Core
│   ├── User (autenticação e autorização)
│   ├── Category (categorização)
│   └── StockMovement (rastreamento)
│
├── Cadastros
│   ├── Supplier (fornecedores)
│   ├── Customer (clientes)
│   ├── RawMaterial (matérias-primas)
│   └── Product (produtos acabados)
│
├── Relacionamentos
│   └── ProductRawMaterial (receitas/fichas técnicas)
│
├── Pedidos
│   ├── PurchaseOrder + Items (compras)
│   └── SaleOrder + Items (vendas)
│
├── Produção
│   ├── ProductionOrder (ordens)
│   └── ProductionOrderMaterials (consumo)
│
└── Inventário
    ├── InventoryCount (contagens)
    └── InventoryCountItems (itens contados)
```

## Módulos do Sistema

### 1. Módulo de Cadastros
**Entidades:**
- Suppliers (Fornecedores)
- Customers (Clientes)
- Categories (Categorias)
- RawMaterials (Matérias-primas)
- Products (Produtos)

**Funcionalidades:**
- CRUD completo
- Categorização hierárquica
- Controle de ativação/inativação
- Validações de documentos (CPF/CNPJ)

### 2. Módulo de Receitas/Fichas Técnicas
**Entidade:** ProductRawMaterial

**Funcionalidades:**
- Definir composição de produtos
- Quantidade necessária por unidade
- Percentual de perda/waste
- Cálculo automático de custo

### 3. Módulo de Compras
**Entidades:** PurchaseOrder, PurchaseOrderItem

**Fluxo:**
```
Draft → Pending → Approved → Partially_Received → Received
          ↓
       Cancelled
```

**Funcionalidades:**
- Criação de pedidos de compra
- Aprovação de pedidos
- Recebimento parcial/total
- Atualização automática de estoque
- Cálculo de custo médio

### 4. Módulo de Vendas
**Entidades:** SaleOrder, SaleOrderItem

**Fluxo:**
```
Draft → Pending → Approved → Shipped → Delivered
          ↓
       Cancelled
```

**Funcionalidades:**
- Criação de pedidos de venda
- Reserva de estoque
- Baixa automática no envio
- Controle de entrega

### 5. Módulo de Produção
**Entidades:** ProductionOrder, ProductionOrderMaterial

**Fluxo:**
```
Draft → In_Progress → Completed
          ↓
       Cancelled
```

**Funcionalidades:**
- Validação de disponibilidade de materiais
- Consumo automático de matérias-primas
- Entrada automática de produtos acabados
- Cálculo de custo de produção
- Registro de perdas/waste

### 6. Módulo de Estoque
**Entidade:** StockMovement

**Funcionalidades:**
- Movimentações de entrada/saída
- Ajustes de inventário
- Histórico completo
- Rastreabilidade (polimórfica)
- Alertas de estoque baixo

### 7. Módulo de Inventário
**Entidades:** InventoryCount, InventoryCountItem

**Funcionalidades:**
- Contagem física de estoque
- Comparação com estoque sistema
- Ajustes automáticos
- Diferenças reportadas

### 8. Módulo de Dashboard e Relatórios
**Funcionalidades:**
- Visão geral do estoque
- Alertas e notificações
- Relatórios de:
  - Valoração de estoque
  - Movimentações
  - Produção
  - Vendas
  - Compras

## Arquitetura de Código

### Camadas
```
┌─────────────────────────────────────────┐
│  Controllers (API)                      │
│  - Recebem requests                     │
│  - Validam dados                        │
│  - Retornam responses                   │
├─────────────────────────────────────────┤
│  Services                               │
│  - Lógica de negócio                    │
│  - Transações                           │
│  - Cálculos complexos                   │
├─────────────────────────────────────────┤
│  Models                                 │
│  - Dados e relacionamentos              │
│  - Scopes e acessores                   │
│  - Regras simples                       │
├─────────────────────────────────────────┤
│  Observers                              │
│  - Eventos do modelo                    │
│  - Ações automáticas                    │
├─────────────────────────────────────────┤
│  Events/Listeners                       │
│  - Notificações                         │
│  - Ações assíncronas                    │
└─────────────────────────────────────────┘
```

### Design Patterns Utilizados
- **Repository Pattern** (via Eloquent)
- **Service Layer** (StockService, ProductionService)
- **Observer Pattern** (Model Observers)
- **Event-Driven** (Events/Listeners)
- **Polymorphic Relations** (StockMovement, InventoryCountItem)

## Fluxo de Dados

### Compra de Matéria-prima
```
1. Criar PurchaseOrder (draft)
2. Aprovar PurchaseOrder (approved)
3. Receber itens
   └── 3.1 Atualiza PurchaseOrderItem.quantity_received
   └── 3.2 StockService.addStock() em RawMaterial
   └── 3.3 Cria StockMovement (type: in)
   └── 3.4 Recalcula custo médio
4. Finalizar PurchaseOrder (received)
```

### Venda de Produto
```
1. Criar SaleOrder (draft)
2. Aprovar SaleOrder (approved)
   └── 2.1 Reserva estoque (opcional)
3. Enviar (shipped)
   └── 3.1 StockService.removeStock() de Product
   └── 3.2 Cria StockMovement (type: out)
4. Entregar (delivered)
```

### Produção
```
1. Criar ProductionOrder (draft)
   └── 1.1 Valida disponibilidade de materiais
2. Iniciar produção (in_progress)
   └── 2.1 ProductionOrderMaterial::create() para cada material
   └── 2.2 StockService.removeStock() de RawMaterials
3. Completar produção (completed)
   └── 3.1 Atualiza ProductionOrderMaterial com quantidades reais
   └── 3.2 StockService.addStock() de Product
   └── 3.3 Recalcula custo do produto
```

## Segurança

### Autenticação
- Sanctum para API tokens
- Login/Logout/Refresh

### Autorização (Roles)
- **Admin**: Acesso total
- **Manager**: Gerencia pedidos e produção
- **Operator**: Operações diárias
- **Viewer**: Apenas visualização

### Validações
- Form Requests para todas as entradas
- Policies para autorização granular

## API Endpoints Summary

| Recurso | Endpoints |
|---------|-----------|
| Auth | POST /auth/login, /auth/logout, /auth/refresh, GET /auth/me |
| Categories | GET, POST, GET /{id}, PUT, DELETE /categories |
| Suppliers | GET, POST, GET /{id}, PUT, DELETE /suppliers |
| Customers | GET, POST, GET /{id}, PUT, DELETE /customers |
| Raw Materials | GET, POST, GET /{id}, PUT, DELETE /raw-materials |
| Products | GET, POST, GET /{id}, PUT, DELETE /products |
| Purchase Orders | GET, POST, GET /{id}, PUT, DELETE /purchase-orders + ações |
| Sale Orders | GET, POST, GET /{id}, PUT, DELETE /sale-orders + ações |
| Production | GET, POST, GET /{id}, PUT, DELETE /production-orders + ações |
| Stock | GET /stock-movements, POST /stock-movements/adjust |
| Inventory | GET, POST, GET /{id}, PUT /inventory-counts + ações |
| Dashboard | GET /dashboard, /dashboard/stats, /dashboard/alerts |
| Reports | GET /reports/* |

## Próximos Passos Sugeridos

1. **Correções imediatas**
   - Corrigir typo em Product.php fillable
   - Adicionar relacionamentos faltantes

2. **Migrations** (por ordem de dependência)
   - Categories
   - Suppliers
   - Customers
   - ProductRawMaterial
   - PurchaseOrders
   - PurchaseOrderItems
   - SaleOrders
   - SaleOrderItems
   - ProductionOrders
   - ProductionOrderMaterials
   - StockMovements
   - InventoryCounts
   - InventoryCountItems

3. **Models** (com relacionamentos)
   - Criar todos os models
   - Definir fillable, casts, relations

4. **Services**
   - StockService
   - ProductionService
   - ReportService

5. **Controllers**
   - CRUD básicos
   - Ações específicas (approve, receive, etc.)

6. **API**
   - Rotas
   - Resources
   - Requests

7. **Seeders e Factories**
   - Dados de teste
   - Dados iniciais

8. **Testes**
   - Feature tests para APIs
   - Unit tests para Services
