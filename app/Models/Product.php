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
        'is_active',
    ];

    protected $casts = [
        'stock_quantity' => 'float',
        'unit_cost' => 'float',
        'sale_price' => 'float',
        'min_stock_level' => 'float',
        'is_active' => 'boolean',
    ];

    protected $appends = ['is_low_stock', 'total_cost'];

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
        return $query->whereColumn('stock_quantity', '<=', 'min_stock_level')
            ->orWhere(function ($q) {
                $q->whereNotNull('min_stock_level')
                  ->whereColumn('stock_quantity', '<=', 'min_stock_level');
            });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Acessores
    public function getIsLowStockAttribute(): bool
    {
        if (!$this->min_stock_level) {
            return false;
        }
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
