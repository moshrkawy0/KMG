<?php
// app/Models/SpecificationItem.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpecificationItem extends Model
{
    protected $fillable = [
        'specification_group_id',
        'key',
        'sort_order',
    ];

    // العلاقة مع الـ Group
    public function group(): BelongsTo
    {
        return $this->belongsTo(SpecificationGroup::class, 'specification_group_id');
    }

    // القيم لكل Variant (الجدول الجديد specification_values)
    public function values(): HasMany
    {
        return $this->hasMany(SpecificationValue::class);
    }
}
