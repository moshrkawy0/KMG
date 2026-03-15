<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpecificationValue extends Model
{
    protected $fillable = [
        'tractor_model_id',
        'specification_item_id',
        'tractor_variant_id',
        'value',
        'value_max',
            'unit', // ✅ أضفها هنا

    ];

    public function tractorModel(): BelongsTo
    {
        return $this->belongsTo(TractorModel::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(SpecificationItem::class, 'specification_item_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(TractorVariant::class, 'tractor_variant_id');
    }
}
