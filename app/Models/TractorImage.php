<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TractorImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'tractor_model_id', 'image_path', 'alt_text', 'sort_order'
    ];

    public function tractorModel()
    {
        return $this->belongsTo(TractorModel::class);
    }
}
