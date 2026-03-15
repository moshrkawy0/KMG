<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgriculturalBulletPoint extends Model
{
    protected $table = 'agricultural_bullet_points';

    protected $fillable = [
        'section',
        'text',
        'sort_order',
        'is_active',
    ];

    public function scopeSection($query, string $section)
    {
        return $query->where('section', $section);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
