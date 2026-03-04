<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryCount extends Model
{
    use HasFactory;

    protected $fillable = [
        'count_number',
        'status',
        'count_date',
        'user_id',
        'type',
        'notes',
    ];

    protected $casts = [
        'count_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InventoryCountItem::class);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeAdjusted($query)
    {
        return $query->where('status', 'adjusted');
    }

    public function scopeFull($query)
    {
        return $query->where('type', 'full');
    }

    public function scopePartial($query)
    {
        return $query->where('type', 'partial');
    }

    public function scopeProduct($query)
    {
        return $query->where('type', 'product');
    }

    public function scopeRawMaterial($query)
    {
        return $query->where('type', 'raw_material');
    }
}
