<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class ProductionOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'product_id',
        'user_id',
        'quantity_planned',
        'quantity_produced',
        'status',
        'order_date',
        'start_date',
        'end_date',
        'notes',
    ];

    protected $casts = [
        'quantity_planned' => 'float',
        'quantity_produced' => 'float',
        'order_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    protected $appends = ['total_cost'];

    // Relacionamentos
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(ProductionOrderMaterial::class);
    }

    public function stockMovements(): MorphMany
    {
        return $this->morphMany(StockMovement::class, 'item');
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

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function canApprove(): bool
    {
        return in_array($this->status, ['draft', 'pending']);
    }

    public function canStart(): bool
    {
        return in_array($this->status, ['draft', 'pending']);
    }

    public function canComplete(): bool
    {
        return $this->status === 'in_progress';
    }

    public function canCancel(): bool
    {
        return !in_array($this->status, ['completed', 'cancelled']);
    }

    public function approve(): void
    {
        if ($this->canApprove()) {
            $this->update(['status' => 'approved']);
        }
    }

    public function calculateTotal(): void
    {
        $total = $this->materials->sum('total_cost');
        $this->update(['total_amount' => $total]);
    }

    // Acessores
    public function getTotalCostAttribute(): float
    {
        return $this->quantity_produced * $this->product->unit_cost;
    }
}
