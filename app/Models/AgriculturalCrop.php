<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgriculturalCrop extends Model
{
    protected $table = 'agricultural_crops';

    protected $fillable = [
        'emoji',
        'title',
        'description',
        'image',
        'sort_order',
        'is_active',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
