<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgriculturalContribution extends Model
{
    protected $table = 'agricultural_contributions';

    protected $fillable = [
        'icon',
        'title',
        'description',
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
