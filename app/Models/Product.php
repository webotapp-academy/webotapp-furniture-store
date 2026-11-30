<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'barcode',
        'category_id',
        'brand',
        'description',
        'image',
        'model_3d',
        'purchase_price',
        'selling_price',
        'mrp',
        'stock',
        'alert_quantity',
        'status',
        'has_variations',
        'material',
        'colour',
        'length',
        'width',
        'height',
        'weight',
        'finish',
        'upholstery_type',
        'warranty_period',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'mrp' => 'decimal:2',
        'stock' => 'integer',
        'alert_quantity' => 'integer',
        'has_variations' => 'boolean',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'weight' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variations(): HasMany
    {
        return $this->hasMany(ProductVariation::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function getModel3dUrlAttribute(): ?string
    {
        if (!$this->model_3d) {
            return null;
        }

        if (str_starts_with($this->model_3d, 'http://') || str_starts_with($this->model_3d, 'https://')) {
            return $this->model_3d;
        }

        return asset('storage/' . ltrim($this->model_3d, '/'));
    }

    public function isLowStock(): bool
    {
        if ($this->has_variations && $this->variations->isNotEmpty()) {
            return $this->variations->sum('stock') <= $this->alert_quantity;
        }
        return $this->stock <= $this->alert_quantity;
    }

    public function getTotalStockAttribute(): int
    {
        if ($this->has_variations && $this->variations->isNotEmpty()) {
            return (int) $this->variations->sum('stock');
        }
        return (int) $this->stock;
    }
}
