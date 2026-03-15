<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TractorRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'tractor_model_id', 'message'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function tractorModel()
    {
        return $this->belongsTo(TractorModel::class);
    }
}
