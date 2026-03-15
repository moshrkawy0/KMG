<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class TractorModel extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'tractor_type_id',

        // قديم
        'name',
        'slug',
        'horsepower',
        'engine',
        'description',
        'year',
        'specifications',
        'brochure_path',
        'is_featured',
        'sort_order',
        'meta_title',
        'meta_description',
        'is_active',
        'value_label',
        'value_max_label',
        'value_unit_label',
        'whatsapp_number',

        // جديد: متعدد اللغات
        'name_en',
        'name_ar',
        'description_en',
        'description_ar',
        'value_label_en',
        'value_label_ar',
        'value_max_label_en',
        'value_max_label_ar',
        'value_unit_label_en',
        'value_unit_label_ar',
        'meta_title_en',
        'meta_title_ar',
        'meta_description_en',
        'meta_description_ar',
    ];

    protected $casts = [
        'specifications' => 'array',
        'is_featured'    => 'boolean',
        'is_active'      => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(function (self $model) {
                return $model->name_en ?? $model->name ?? '';
            })
            ->saveSlugsTo('slug');
    }

    public function tractorType()
    {
        return $this->belongsTo(TractorType::class);
    }

    public function images()
    {
        return $this->hasMany(TractorImage::class)->orderBy('sort_order');
    }

    public function spareParts()
    {
        return $this->belongsToMany(SparePart::class, 'spare_part_tractor_model');
    }

    public function tractorRequests()
    {
        return $this->hasMany(TractorRequest::class);
    }

    public function brands()
    {
        return $this->belongsToMany(Brand::class, 'brand_tractor_model');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(TractorVariant::class);
    }

    public function specificationGroups(): HasMany
    {
        return $this->hasMany(SpecificationGroup::class)
            ->orderBy('sort_order');
    }

    public function specificationValues(): HasMany
    {
        return $this->hasMany(SpecificationValue::class);
    }
}
