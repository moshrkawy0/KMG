<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class SparePart extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'spare_part_category_id', 'name', 'slug', 'part_number',
        'price', 'stock', 'image', 'is_featured',
        'sort_order', 'meta_title', 'meta_description', 'is_active'
    ];

    protected $casts = [
        'price'      => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active'  => 'boolean',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    public function category()
    {
        return $this->belongsTo(SparePartCategory::class, 'spare_part_category_id');
    }

    public function tractorModels()
    {
        return $this->belongsToMany(TractorModel::class, 'spare_part_tractor_model');
    }
}
