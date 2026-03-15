<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use App\Models\TractorType;
use App\Models\TractorModel;
use Illuminate\Support\Facades\Storage;

class Brand extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'name_en',
        'name_ar',
        'description_en',
        'description_ar',
        'slug',
        'logo',
        'sort_order',
        'is_active',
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
            ->generateSlugsFrom(fn(self $model) => $model->name_en ?? '')
            ->saveSlugsTo('slug');
    }

    // ====================
    // Relationships
    // ====================
    public function types()
    {
        return $this->hasMany(TractorType::class);
    }

    public function tractorModels()
    {
        return $this->belongsToMany(TractorModel::class, 'brand_tractor_model');
    }

    // ====================
    // Accessors
    // ====================
    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? Storage::url($this->logo) : null;
    }

    public function getNameAttribute(): string
    {
        $locale = app()->getLocale();
        return $locale === 'ar'
            ? ($this->name_ar ?? $this->name_en ?? '')
            : ($this->name_en ?? $this->name_ar ?? '');
    }

    public function getDescriptionAttribute(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'ar'
            ? ($this->description_ar ?? $this->description_en ?? '')
            : ($this->description_en ?? $this->description_ar ?? '');
    }

    // ====================
    // Scopes
    // ====================
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeForHome($query, $limit = 12)
    {
        return $query->active()->sorted()->limit($limit);
    }
}