<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class InventoryCountItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_count_id',
        'item_type',
        'item_id',
        'expected_quantity',
        'actual_quantity',
        'difference',
        'is_counted',
    ];

    protected $casts = [
        'expected_quantity' => 'float',
        'actual_quantity' => 'float',
        'difference' => 'float',
        'is_counted' => 'boolean',
    ];

    public function inventoryCount(): BelongsTo
    {
        return $this->belongsTo(InventoryCount::class);
    }

    public function item(): MorphTo
    {
        return $this->morphTo();
    }

    protected static function booted()
    {
        static::saving(function ($item) {
            if ($item->actual_quantity !== null) {
                $item->difference = $item->actual_quantity - $item->expected_quantity;
            }
        });
    }
}
