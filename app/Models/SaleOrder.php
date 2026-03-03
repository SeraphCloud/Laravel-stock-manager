<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SaleOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'user_id',
        'status',
        'order_date',
        'shipped_date',
        'delivery_date',
        'total_amount',
        'notes',
    ];

    protected $casts = [
        'order_date' => 'date',
        'shipped_date' => 'date',
        'delivery_date' => 'date',
        'total_amount' => 'float',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleOrderItem::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function canApprove(): bool
    {
        return in_array($this->status, ['draft', 'pending']);
    }

    public function canShip(): bool
    {
        return $this->status === 'approved';
    }

    public function canDeliver(): bool
    {
        return $this->status === 'shipped';
    }

    public function canCancel(): bool
    {
        return !in_array($this->status, ['delivered', 'cancelled']);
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
