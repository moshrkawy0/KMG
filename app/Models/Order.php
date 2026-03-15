<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_country',
        'notes',
        'type',
        'status',
        'total_price',

        // متعدد اللغات
        'customer_name_en',
        'customer_name_ar',
        'notes_en',
        'notes_ar',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            $order->order_number = 'ORD-' . strtoupper(uniqid());
        });
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function tractorRequests()
    {
        return $this->hasMany(TractorRequest::class);
    }
}
