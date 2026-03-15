<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TractorVariant extends Model
{
    protected $fillable = [
        'tractor_model_id',
        'brand_id',
        'name',
        'horsepower',
        'year',
        'price',
        'specs',
    ];

    protected $casts = [
        'specs' => 'array',
    ];

    public function model(): BelongsTo
    {
        return $this->belongsTo(TractorModel::class, 'tractor_model_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    // القيم المرتبطة بالمواصفات في جدول specification_values
    public function specificationValues(): HasMany
    {
        return $this->hasMany(SpecificationValue::class, 'tractor_variant_id');
    }
}
