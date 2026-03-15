<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactInfo extends Model
{
    use HasFactory;

    /**
     * الأعمدة المسموح تملىّتها بالـ mass assignment
     * يعني تقدر تعمل ContactInfo::create([...]) بالقيم دي
     */
protected $fillable = [
    'company_name',
    'company_name_en',
    'company_name_ar',
    'phone',
    'whatsapp',
    'email',
    'location_text',
    'address_en',
    'address_ar',
    'latitude',
    'longitude',
    'location_link', // لو عايز تحتفظ بيه اختياري
    // ... الحقول الموجودة
    'phone_image',
    'whatsapp_image',
    'email_image',
        'section_image',  // ✅ لازم يكون هنا

];



    /**
     * دالة ترجع سجل الإعدادات الوحيد
     * لو مش موجود تنشئه تلقائيًا (id = 1)
     */
    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],              // الشرط
            [                         // القيم الافتراضية لو ملوش سجل
                'company_name'   => 'اسم الشركة',
                'phone'          => null,
                'whatsapp'       => null,
                'email'          => null,
                'location_text'  => null,
                'location_link'  => null,
            ]
        );
    }
}
