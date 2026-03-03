<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class RawMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'unit',
        'stock_quantity',
        'unit_cost',
        'min_stock_level',
        'category_id',
        'supplier_id',
        'is_active',
    ];

    protected $casts = [
        'stock_quantity' => 'float',
        'unit_cost' => 'float',
        'min_stock_level' => 'float',
        'is_active' => 'boolean',
    ];

    protected $appends = ['is_low_stock', 'total_cost'];

    // Relacionamentos
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_raw_material')
            ->withPivot(['quantity_required', 'waste_percentage'])
            ->withTimestamps();
    }

    public function purchaseOrderItems(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function productionOrderMaterials(): HasMany
    {
        return $this->hasMany(ProductionOrderMaterial::class);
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
}
