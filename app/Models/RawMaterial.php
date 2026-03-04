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
        'unit_price',
        'minimum_stock',
        'category_id',
        'supplier_id',
        'active',
    ];

    protected $casts = [
        'stock_quantity' => 'float',
        'unit_price' => 'float',
        'minimum_stock' => 'float',
        'active' => 'boolean',
    ];

    protected $appends = ['is_low_stock', 'total_cost'];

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

    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock_quantity', '<=', 'minimum_stock')
            ->orWhere(function ($q) {
                $q->whereNotNull('minimum_stock')
                    ->whereColumn('stock_quantity', '<=', 'minimum_stock');
            });
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function getIsLowStockAttribute(): bool
    {
        if (!$this->minimum_stock) {
            return false;
        }
        return $this->stock_quantity <= $this->minimum_stock;
    }

    public function getTotalCostAttribute(): float
    {
        return $this->stock_quantity * $this->unit_price;
    }
}
