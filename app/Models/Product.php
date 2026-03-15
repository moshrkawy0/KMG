<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_en',
        'name_ar',
        'slug',
        'description_en',
        'description_ar',
        'main_image',
        'gallery',
        'is_active',
        'sort_order',
        'specifications'
    ];

    protected $casts = [
        'gallery' => 'array',
        'specifications' => 'array',
        'is_active' => 'boolean'
    ];

    // Relationship with items
    public function items(): HasMany
    {
        return $this->hasMany(ProductItem::class);
    }

    public function activeItems(): HasMany
    {
        return $this->items()->where('is_active', true);
    }

    public function inStockItems(): HasMany
    {
        return $this->items()->where('in_stock', true)->where('is_active', true);
    }

    // Helper methods
    public function getMinPriceAttribute()
    {
        return $this->activeItems()->min('price') ?? 0;
    }

    public function getMaxPriceAttribute()
    {
        return $this->activeItems()->max('price') ?? 0;
    }

    public function getTotalStockAttribute()
    {
        return $this->activeItems()->sum('stock_quantity');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}