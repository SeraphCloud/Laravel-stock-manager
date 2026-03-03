# Exemplos de Código - Stock Manager

## Models com Relacionamentos

### Product.php (Atualizado)
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'sku',
        'unit',
        'stock_quantity',
        'unit_cost',
        'sale_price',
        'min_stock_level',
        'category_id',
    ];

    protected $casts = [
        'stock_quantity' => 'float',
        'unit_cost' => 'float',
        'sale_price' => 'float',
        'min_stock_level' => 'float',
    ];

    // Relacionamentos
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function rawMaterials(): BelongsToMany
    {
        return $this->belongsToMany(RawMaterial::class, 'product_raw_material')
            ->withPivot(['quantity_required', 'waste_percentage'])
            ->withTimestamps();
    }

    public function saleOrderItems(): HasMany
    {
        return $this->hasMany(SaleOrderItem::class);
    }

    public function productionOrders(): HasMany
    {
        return $this->hasMany(ProductionOrder::class);
    }

    public function stockMovements(): MorphMany
    {
        return $this->morphMany(StockMovement::class, 'item');
    }

    public function inventoryCountItems(): MorphMany
    {
        return $this->morphMany(InventoryCountItem::class, 'item');
    }

    // Scopes
    public function scopeLowStock($query)
    {
        return $query->whereRaw('stock_quantity <= min_stock_level');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Acessores
    public function getIsLowStockAttribute(): bool
    {
        return $this->stock_quantity <= $this->min_stock_level;
    }

    public function getTotalCostAttribute(): float
    {
        return $this->stock_quantity * $this->unit_cost;
    }

    // Métodos
    public function calculateProductionCost(float $quantity): float
    {
        $totalCost = 0;
        foreach ($this->rawMaterials as $rawMaterial) {
            $requiredQty = $rawMaterial->pivot->quantity_required * $quantity;
            $wastePercentage = $rawMaterial->pivot->waste_percentage / 100;
            $totalQty = $requiredQty * (1 + $wastePercentage);
            $totalCost += $totalQty * $rawMaterial->unit_cost;
        }
        return $totalCost;
    }
}
```

### PurchaseOrder.php
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'supplier_id',
        'user_id',
        'status',
        'expected_date',
        'received_date',
        'total_amount',
        'notes',
    ];

    protected $casts = [
        'expected_date' => 'date',
        'received_date' => 'date',
        'total_amount' => 'float',
    ];

    // Relacionamentos
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // Métodos de Status
    public function canApprove(): bool
    {
        return in_array($this->status, ['draft', 'pending']);
    }

    public function canReceive(): bool
    {
        return $this->status === 'approved' || $this->status === 'partially_received';
    }

    public function canCancel(): bool
    {
        return !in_array($this->status, ['received', 'cancelled']);
    }

    public function approve(): void
    {
        if ($this->canApprove()) {
            $this->update(['status' => 'approved']);
        }
    }

    public function calculateTotal(): void
    {
        $total = $this->items->sum('total_price');
        $this->update(['total_amount' => $total]);
    }
}
```

### StockMovement.php
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'item_type',
        'item_id',
        'quantity',
        'balance_after',
        'reason',
        'reference_type',
        'reference_id',
        'user_id',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'float',
        'balance_after' => 'float',
    ];

    // Relacionamentos
    public function item(): MorphTo
    {
        return $this->morphTo();
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeIn($query)
    {
        return $query->where('type', 'in');
    }

    public function scopeOut($query)
    {
        return $query->where('type', 'out');
    }

    public function scopeForItem($query, $item)
    {
        return $query->where('item_type', get_class($item))
                     ->where('item_id', $item->id);
    }
}
```

---

## Services

### StockService.php
```php
<?php

namespace App\Services;

use App\Models\StockMovement;
use App\Events\StockLowEvent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockService
{
    /**
     * Adiciona estoque a um item
     */
    public function addStock($item, float $quantity, string $reason, $reference = null): StockMovement
    {
        return DB::transaction(function () use ($item, $quantity, $reason, $reference) {
            $item->increment('stock_quantity', $quantity);
            
            $movement = $this->createMovement($item, 'in', $quantity, $reason, $reference);
            
            return $movement;
        });
    }

    /**
     * Remove estoque de um item
     */
    public function removeStock($item, float $quantity, string $reason, $reference = null): StockMovement
    {
        return DB::transaction(function () use ($item, $quantity, $reason, $reference) {
            if (!config('stock.allow_negative_stock') && $item->stock_quantity < $quantity) {
                throw new \Exception('Estoque insuficiente');
            }

            $item->decrement('stock_quantity', $quantity);
            
            $movement = $this->createMovement($item, 'out', $quantity, $reason, $reference);
            
            $this->checkLowStock($item);
            
            return $movement;
        });
    }

    /**
     * Ajusta o estoque para um valor específico
     */
    public function adjustStock($item, float $newQuantity, string $reason): StockMovement
    {
        return DB::transaction(function () use ($item, $newQuantity, $reason) {
            $difference = $newQuantity - $item->stock_quantity;
            $type = $difference >= 0 ? 'in' : 'out';
            
            $item->update(['stock_quantity' => $newQuantity]);
            
            $movement = $this->createMovement($item, $type, abs($difference), $reason);
            
            $this->checkLowStock($item);
            
            return $movement;
        });
    }

    /**
     * Cria um registro de movimentação
     */
    private function createMovement($item, string $type, float $quantity, string $reason, $reference = null): StockMovement
    {
        $data = [
            'type' => $type,
            'item_type' => get_class($item),
            'item_id' => $item->id,
            'quantity' => $quantity,
            'balance_after' => $item->fresh()->stock_quantity,
            'reason' => $reason,
            'user_id' => Auth::id(),
        ];

        if ($reference) {
            $data['reference_type'] = get_class($reference);
            $data['reference_id'] = $reference->id;
        }

        return StockMovement::create($data);
    }

    /**
     * Verifica se o estoque está baixo e dispara evento
     */
    private function checkLowStock($item): void
    {
        if ($item->is_low_stock) {
            event(new StockLowEvent($item));
        }
    }

    /**
     * Calcula o custo médio ponderado
     */
    public function calculateAverageCost($item, float $newQuantity, float $newCost): float
    {
        $currentQty = $item->stock_quantity;
        $currentCost = $item->unit_cost;
        
        $totalQty = $currentQty + $newQuantity;
        
        if ($totalQty <= 0) {
            return $newCost;
        }
        
        $totalValue = ($currentQty * $currentCost) + ($newQuantity * $newCost);
        return $totalValue / $totalQty;
    }

    /**
     * Obtém itens com estoque baixo
     */
    public function getLowStockItems(): array
    {
        $products = \App\Models\Product::lowStock()->get();
        $rawMaterials = \App\Models\RawMaterial::lowStock()->get();
        
        return [
            'products' => $products,
            'raw_materials' => $rawMaterials,
        ];
    }
}
```

### ProductionService.php
```php
<?php

namespace App\Services;

use App\Models\ProductionOrder;
use App\Models\ProductionOrderMaterial;
use Illuminate\Support\Facades\DB;

class ProductionService
{
    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Valida se há materiais suficientes para a produção
     */
    public function validateMaterials(ProductionOrder $order): array
    {
        $missing = [];
        $product = $order->product;
        
        foreach ($product->rawMaterials as $rawMaterial) {
            $requiredQty = $rawMaterial->pivot->quantity_required * $order->quantity_planned;
            $wastePercentage = $rawMaterial->pivot->waste_percentage / 100;
            $totalRequired = $requiredQty * (1 + $wastePercentage);
            
            if ($rawMaterial->stock_quantity < $totalRequired) {
                $missing[] = [
                    'raw_material' => $rawMaterial->name,
                    'required' => $totalRequired,
                    'available' => $rawMaterial->stock_quantity,
                    'missing' => $totalRequired - $rawMaterial->stock_quantity,
                ];
            }
        }
        
        return $missing;
    }

    /**
     * Inicia a produção
     */
    public function startProduction(ProductionOrder $order): bool
    {
        $missing = $this->validateMaterials($order);
        
        if (!empty($missing)) {
            throw new \Exception('Materiais insuficientes: ' . json_encode($missing));
        }

        return DB::transaction(function () use ($order) {
            $product = $order->product;
            
            // Cria os registros de materiais consumidos
            foreach ($product->rawMaterials as $rawMaterial) {
                $requiredQty = $rawMaterial->pivot->quantity_required * $order->quantity_planned;
                $wastePercentage = $rawMaterial->pivot->waste_percentage / 100;
                $totalRequired = $requiredQty * (1 + $wastePercentage);
                
                ProductionOrderMaterial::create([
                    'production_order_id' => $order->id,
                    'raw_material_id' => $rawMaterial->id,
                    'quantity_required' => $totalRequired,
                ]);
                
                // Consome do estoque
                $this->stockService->removeStock(
                    $rawMaterial,
                    $totalRequired,
                    'Consumo para produção',
                    $order
                );
            }
            
            $order->update([
                'status' => 'in_progress',
                'start_date' => now(),
            ]);
            
            return true;
        });
    }

    /**
     * Completa a produção
     */
    public function completeProduction(ProductionOrder $order, float $quantityProduced, array $wasteData = []): bool
    {
        return DB::transaction(function () use ($order, $quantityProduced, $wasteData) {
            $product = $order->product;
            
            // Atualiza materiais com quantidades reais usadas
            foreach ($order->materials as $material) {
                $wasted = $wasteData[$material->raw_material_id] ?? 0;
                $used = $material->quantity_required - $wasted;
                
                $material->update([
                    'quantity_used' => $used,
                    'quantity_wasted' => $wasted,
                ]);
            }
            
            // Calcula custo de produção
            $productionCost = $product->calculateProductionCost($quantityProduced);
            $unitCost = $productionCost / $quantityProduced;
            
            // Adiciona produtos ao estoque
            $this->stockService->addStock(
                $product,
                $quantityProduced,
                'Produção completada',
                $order
            );
            
            // Atualiza custo médio
            $newAvgCost = $this->stockService->calculateAverageCost($product, $quantityProduced, $unitCost);
            $product->update(['unit_cost' => $newAvgCost]);
            
            $order->update([
                'status' => 'completed',
                'quantity_produced' => $quantityProduced,
                'end_date' => now(),
            ]);
            
            return true;
        });
    }

    /**
     * Cancela a ordem de produção
     */
    public function cancelProduction(ProductionOrder $order): bool
    {
        if ($order->status === 'completed') {
            throw new \Exception('Não é possível cancelar uma produção já completada');
        }

        return DB::transaction(function () use ($order) {
            // Se já estava em andamento, devolve os materiais ao estoque
            if ($order->status === 'in_progress') {
                foreach ($order->materials as $material) {
                    $this->stockService->addStock(
                        $material->rawMaterial,
                        $material->quantity_required,
                        'Devolução por cancelamento',
                        $order
                    );
                }
            }
            
            $order->update(['status' => 'cancelled']);
            
            return true;
        });
    }
}
```

---

## Controllers

### PurchaseOrderController.php (Métodos de Ação)
```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrder;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    protected $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Aprovar pedido de compra
     */
    public function approve(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canApprove()) {
            return response()->json([
                'message' => 'Pedido não pode ser aprovado'
            ], 422);
        }

        $purchaseOrder->approve();

        return response()->json([
            'message' => 'Pedido aprovado com sucesso',
            'data' => $purchaseOrder->fresh()
        ]);
    }

    /**
     * Receber pedido de compra
     */
    public function receive(Request $request, PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canReceive()) {
            return response()->json([
                'message' => 'Pedido não pode ser recebido'
            ], 422);
        }

        $request->validate([
            'items' => 'required|array',
            'items.*.item_id' => 'required|exists:purchase_order_items,id',
            'items.*.quantity_received' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($request, $purchaseOrder) {
            $allReceived = true;

            foreach ($request->items as $itemData) {
                $item = $purchaseOrder->items()->find($itemData['item_id']);
                
                if ($item) {
                    $newReceived = $item->quantity_received + $itemData['quantity_received'];
                    $item->update(['quantity_received' => $newReceived]);
                    
                    // Adiciona ao estoque
                    $this->stockService->addStock(
                        $item->rawMaterial,
                        $itemData['quantity_received'],
                        'Recebimento de compra',
                        $purchaseOrder
                    );
                    
                    // Atualiza custo médio
                    $newAvgCost = $this->stockService->calculateAverageCost(
                        $item->rawMaterial,
                        $itemData['quantity_received'],
                        $item->unit_price
                    );
                    $item->rawMaterial->update(['unit_cost' => $newAvgCost]);
                    
                    if ($newReceived < $item->quantity) {
                        $allReceived = false;
                    }
                }
            }

            $purchaseOrder->update([
                'status' => $allReceived ? 'received' : 'partially_received',
                'received_date' => now(),
            ]);

            return response()->json([
                'message' => 'Recebimento processado com sucesso',
                'data' => $purchaseOrder->fresh()->load('items')
            ]);
        });
    }

    /**
     * Cancelar pedido de compra
     */
    public function cancel(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canCancel()) {
            return response()->json([
                'message' => 'Pedido não pode ser cancelado'
            ], 422);
        }

        $purchaseOrder->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Pedido cancelado com sucesso',
            'data' => $purchaseOrder->fresh()
        ]);
    }
}
```

---

## Observers

### PurchaseOrderObserver.php
```php
<?php

namespace App\Observers;

use App\Models\PurchaseOrder;

class PurchaseOrderObserver
{
    public function creating(PurchaseOrder $purchaseOrder)
    {
        // Gera número de pedido único
        if (empty($purchaseOrder->order_number)) {
            $purchaseOrder->order_number = 'PO-' . date('Y') . '-' . str_pad(
                PurchaseOrder::whereYear('created_at', date('Y'))->count() + 1,
                6,
                '0',
                STR_PAD_LEFT
            );
        }
    }

    public function updating(PurchaseOrder $purchaseOrder)
    {
        // Log de mudança de status
        if ($purchaseOrder->isDirty('status')) {
            // Disparar evento de mudança de status
        }
    }

    public function deleted(PurchaseOrder $purchaseOrder)
    {
        // Soft delete em cascata nos itens
        $purchaseOrder->items()->delete();
    }
}
```

---

## Middleware

### RoleMiddleware.php
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'Não autenticado'], 401);
        }

        $user = auth()->user();
        
        if (!in_array($user->role, $roles)) {
            return response()->json(['message' => 'Acesso negado'], 403);
        }

        return $next($request);
    }
}
```

Uso em rotas:
```php
Route::middleware(['auth:sanctum', 'role:admin,manager'])->group(function () {
    // Rotas restritas
});
```

---

## Configuração

### config/stock.php
```php
<?php

return [
    // Permite estoque negativo
    'allow_negative_stock' => env('STOCK_ALLOW_NEGATIVE', false),
    
    // Método de custo: average, fifo, lifo
    'costing_method' => env('STOCK_COSTING_METHOD', 'average'),
    
    // Dias para alerta de estoque baixo
    'low_stock_alert_days' => 7,
    
    // Notificações
    'notifications' => [
        'low_stock' => [
            'enabled' => true,
            'channels' => ['mail', 'database'],
        ],
        'order_status' => [
            'enabled' => true,
            'channels' => ['database'],
        ],
    ],
    
    // Prefixos para números de pedido
    'order_prefixes' => [
        'purchase' => 'PO',
        'sale' => 'SO',
        'production' => 'PRD',
        'inventory' => 'INV',
    ],
];
```
