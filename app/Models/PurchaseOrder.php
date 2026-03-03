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

    public function canReceive(): bool
    {
        return in_array($this->status, ['approved', 'partially_received']);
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
