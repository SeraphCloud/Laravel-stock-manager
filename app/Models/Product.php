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
        'current_quantity',
        'unit_cost',
        'selling_price',
        'minimum_stock',
        'category_id',
        'is_active',
    ];

    protected $casts = [
        'current_quantity' => 'float',
        'unit_cost' => 'float',
        'selling_price' => 'float',
        'minimum_stock' => 'float',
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
        return $query->whereNotNull('minimum_stock')
            ->whereColumn('current_quantity', '<=', 'minimum_stock');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Acessores
    public function getIsLowStockAttribute(): bool
    {
        if (!$this->minimum_stock) {
            return false;
        }
        return $this->current_quantity <= $this->minimum_stock;
    }

    public function getTotalCostAttribute(): float
    {
        return $this->current_quantity * $this->unit_cost;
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
