<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductRawMaterial extends Model
{
    use HasFactory;

    protected $table = 'product_raw_material';

    protected $fillable = [
        'product_id',
        'raw_material_id',
        'quantity_required',
        'waste_percentage',
    ];

    protected $casts = [
        'quantity_required' => 'float',
        'waste_percentage' => 'float',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }
}
