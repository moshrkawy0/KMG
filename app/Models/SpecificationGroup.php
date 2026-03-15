<?php
// app/Models/SpecificationGroup.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpecificationGroup extends Model
{
    protected $fillable = [
        'tractor_model_id',
        'group_name',
        'sort_order',
    ];

    public function tractorModel(): BelongsTo
    {
        return $this->belongsTo(TractorModel::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SpecificationItem::class)
                    ->orderBy('sort_order');
    }
}
