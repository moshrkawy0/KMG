<?php

namespace Database\Seeders;

use App\Models\ContactInfo;
use Illuminate\Database\Seeder;

class ContactInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // نضمن سجل واحد فقط للإعدادات (id = 1)
        ContactInfo::updateOrCreate(
            ['id' => 1],
            [
                'company_name_en' => 'MKG Headquarters',
                'company_name_ar' => 'المقر الرئيسي MKG',

                // العنوان بالإنجليزي (من الصورة + اللينكدإن)
                'address_en' => 'Dubai – Al Ain Road, Blue Wave Tower – Office 52, Dubai, AE',

                // تقدر تكتب نفس العنوان بالعربي أو ترجمة حرة
                'address_ar' => 'دبي – شارع العين، برج بلو ويف – مكتب 52، دبي، الإمارات العربية المتحدة',

                // لو عندك بيانات فعلية حطّها هنا، حالياً أمثلة:
                'phone'    => '+971 4 000 0000',
                'whatsapp' => '+971 50 000 0000',
                'email'    => 'info@mkg.ae',

                // رابط جوجل مابس اللي انت بعته
                'location_link' => 'https://maps.app.goo.gl/jpFTZkgS48FE2Ng3A?g_st=iwb',

                // لو لسه محتفظ بـ location_text القديم
                'location_text' => 'Dubai – Al Ain Road, Blue Wave Tower – Office 52',
            ]
        );
    }
}
