<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use App\Models\Brand;
use App\Models\TractorModel;

class TractorType extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'brand_id',
        'name',
        'slug',
        'description',
        'sort_order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    // علاقة النوع بالبراند
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    // علاقة النوع بالموديلات
    public function models()
    {
        return $this->hasMany(TractorModel::class);
    }
}
