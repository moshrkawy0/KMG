<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BranchContact extends Model
{
    protected $fillable = [
        'branch_id',
        'type',
        'label',
        'value',
        'sort_order',

        // متعدد اللغات
        'label_en',
        'label_ar',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    // Relationships
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    // Accessors

    // ✅ رقم WhatsApp نظيف بدون رموز — $contact->whatsapp_number
    public function getWhatsappNumberAttribute(): string
    {
        return preg_replace('/[^0-9]/', '', $this->value ?? '');
    }
}
