<?php

namespace App\Models;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Category extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        // قديم
        'name',
        'slug',
        'icon',
        'description',
        'sort_order',
        'is_active',
        'image',

        // جديد: متعدد اللغات
        'name_en',
        'name_ar',
        'description_en',
        'description_ar',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'image'     => 'array',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            // slug من الاسم الإنجليزي لو موجود، وإلا من name
            ->generateSlugsFrom(function (self $model) {
                return $model->name_en ?? $model->name ?? '';
            })
            ->saveSlugsTo('slug');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function brands()
    {
        return $this->belongsToMany(Brand::class, 'brand_category');
    }
}
