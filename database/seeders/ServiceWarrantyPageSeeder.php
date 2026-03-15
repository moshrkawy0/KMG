<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class ServiceWarrantyPageSeeder extends Seeder
{
    public function run(): void
    {
        // ========== English content ==========
        $serviceIntroEn = <<<'TEXT'
We provide a complete range of services for tractors and agricultural machinery. Our service center is equipped with modern tools and staffed by highly qualified specialists who deliver reliable maintenance and repair for your equipment.
TEXT;

        $serviceTypesEn = <<<'TEXT'
Pre‑delivery inspection (PDI)
Before equipment is handed over to the customer, it undergoes a thorough pre‑delivery process, which includes:
- Comprehensive technical inspection
- Adjustment and calibration of all systems
- Operational testing and functionality checks
- Ensuring full compliance with quality standards


In‑warranty repairs
Within the warranty period, our service center performs all necessary repair work and replaces components that fail due to manufacturing defects. We provide:
- Fast diagnostics and fault detection
- Immediate repairs and component replacement
- Use of genuine spare parts from the manufacturer


Major overhauls
Our service center also performs full overhauls of machinery, including:
- Complete disassembly and inspection of all units and assemblies
- Repair or replacement of major components
- Reassembly, adjustment, and calibration after repair
- Final testing to ensure compliance with factory specifications


Scheduled maintenance
To keep your equipment in optimal working condition, we offer scheduled maintenance services, including:
- Replacement of worn parts and components
- Adjustment and calibration of working mechanisms
- Maintenance of engine, transmission, and hydraulic systems
- Inspection and early detection of potential faults


Regular service support
Regular servicing is the key to long, trouble‑free operation of your machinery. We offer:
- Periodic maintenance according to manufacturer recommendations
- Oil, filter, and consumable replacement
- Inspection and maintenance of the chassis and working implements
- Diagnostics and prevention of possible issues


On‑site repair service
We understand that equipment may fail in the field or in remote locations, so we provide mobile on‑site repair service:
- Rapid dispatch of a mobile service team to the breakdown location
- On‑site diagnostics and repair
- Supply of necessary spare parts and tools
- Minimizing downtime and restoring operation as quickly as possible
TEXT;

        $serviceAdvantagesEn = <<<'TEXT'
Qualified staff
Our technicians receive regular training and certification from equipment manufacturers to ensure professional service quality.


Modern equipment
We use the latest diagnostic and repair tools to handle jobs of every complexity.


Genuine parts
We use only original or approved spare parts to guarantee reliability and long service life for your machinery.


Individual approach
We treat every customer’s needs individually and provide solutions tailored to their operations and working conditions.
TEXT;

        $warrantyTermsEn = <<<'TEXT'
Warranty terms

- International Import & Export is the exclusive dealer of BELARUS tractors in Egypt.
- Warranty applies only to BELARUS tractors sold through International Import & Export.
- All scheduled maintenance must be performed at the company’s service center or via the mobile service unit.
- Only recommended oils and genuine or company‑approved spare parts must be used.
- Any modification or change to the tractor systems without the company’s approval voids the warranty.
- Misuse or operation of the tractor outside its intended purpose will void the warranty.
- Failures caused by accidents or natural disasters are not covered by the warranty.
- Properly completed service records are a mandatory condition for maintaining warranty coverage.
- Any failure must be reported within 48 hours of occurrence to ensure prompt support.
TEXT;

        // ========== Arabic content ==========
        $serviceIntroAr = <<<'TEXT'
نقدّم مجموعة متكاملة من خدمات الصيانة لجرارات BELARUS والمعدات الزراعية. مركز الخدمة لدينا مجهّز بأحدث الأجهزة ويعمل به فنيون متخصصون لتقديم صيانة وإصلاحات موثوقة لمعدّاتك.
TEXT;

        $serviceTypesAr = <<<'TEXT'
فحص ما قبل التسليم
قبل تسليم المعدة للعميل، تمرّ بعملية فحص شاملة قبل التسليم، تشمل:
- فحص فني كامل للمعدة
- ضبط ومعايرة جميع الأنظمة
- اختبارات تشغيل وفحص الأداء
- التأكد من الالتزام الكامل بمعايير الجودة

إصلاحات ضمن الضمان
خلال فترة الضمان، يقوم مركز الخدمة بتنفيذ جميع أعمال الإصلاح اللازمة واستبدال الأجزاء التي تتعرّض لأعطال بسبب عيوب تصنيع، بما في ذلك:
- تشخيص الأعطال بسرعة ودقة
- تنفيذ الإصلاحات واستبدال الأجزاء فورًا
- استخدام قطع غيار أصلية من الشركة المصنعة

إصلاحات شاملة (عمرة كاملة)
يقوم مركز الخدمة أيضًا بتنفيذ عمرة كاملة للمعدات، وتشمل:
- فك كامل لجميع الوحدات والتجميعات وفحصها
- إصلاح أو استبدال المكوّنات الرئيسية
- إعادة التجميع والضبط والمعايرة بعد الإصلاح
- الاختبارات النهائية للتأكد من مطابقة مواصفات المصنع

الصيانة الدورية
للحفاظ على المعدة في أفضل حالة تشغيلية، نوفر خدمات صيانة دورية، تشمل:
- استبدال الأجزاء والقطع المستهلكة
- ضبط ومعايرة الأجزاء العاملة
- صيانة المحرك وناقل الحركة وأنظمة الهيدروليك
- الفحص المبكر لاكتشاف الأعطال المحتملة

خدمات الدعم والصيانة المستمرة
الصيانة المنتظمة هي مفتاح التشغيل الطويل الخالي من الأعطال. لذلك نقدم:
- صيانة دورية وفقًا لتوصيات الشركة المصنعة
- تغيير الزيوت والفلاتر والمواد الاستهلاكية
- فحص وصيانة الشاسيه وأدوات العمل
- تشخيص الأعطال والوقاية من المشكلات المحتملة

خدمة الإصلاح في الموقع
ندرك أن الأعطال قد تحدث في الحقل أو في مناطق بعيدة، لذلك نوفر خدمة صيانة متنقلة في موقع العمل:
- إرسال فريق خدمة متنقل بسرعة إلى مكان العطل
- تشخيص وإصلاح الأعطال في الموقع
- توفير قطع الغيار والأدوات اللازمة
- تقليل فترات التوقف عن العمل واستعادة التشغيل بأسرع وقت ممكن
TEXT;

        $serviceAdvantagesAr = <<<'TEXT'
طاقم فني مؤهل
يحصل الفنيون لدينا على تدريب وشهادات معتمدة بشكل مستمر من الشركات المصنعة للمعدات لضمان جودة خدمة احترافية.

معدات حديثة
نستخدم أحدث أجهزة التشخيص وأدوات الإصلاح للتعامل مع الأعمال بمختلف مستويات التعقيد.

قطع غيار أصلية
نستخدم فقط قطع غيار أصلية أو معتمدة لضمان الاعتمادية وعمر تشغيلي طويل لمعدّاتك.

نهج مرن مع كل عميل
نتعامل مع احتياجات كل عميل على حدة ونقدّم حلولاً تناسب طبيعة عمله وظروف التشغيل.
TEXT;

        $warrantyTermsAr = <<<'TEXT'
شروط الضمان

- شركة International Import & Export هي الوكيل الحصري لجرارات BELARUS في مصر.
- يسري الضمان فقط على الجرارات المباعة من خلال الشركة.
- يجب تنفيذ جميع أعمال الصيانة الدورية في مركز خدمة الشركة أو من خلال فريق الخدمة المتنقل.
- يجب استخدام الزيوت وقطع الغيار الأصلية أو المعتمدة من الشركة فقط.
- أي تعديل أو تغيير في أنظمة الجرار بدون موافقة الشركة يؤدي إلى إلغاء الضمان.
- سوء الاستخدام أو تشغيل الجرار خارج نطاق الاستخدام المخصص يؤدي إلى إلغاء الضمان.
- الأعطال الناتجة عن الحوادث أو الكوارث الطبيعية لا يشملها الضمان.
- استكمال سجلات الصيانة بشكل صحيح شرط أساسي لاستمرار تغطية الضمان.
- يجب الإبلاغ عن أي عطل خلال ٤٨ ساعة من حدوثه لضمان سرعة الاستجابة.
TEXT;

        Page::updateOrCreate(
            ['slug' => 'service-warranty'],
            [
                // الحقول القديمة للتوافق
                'title'        => 'Service & Warranty',
                'hero_heading' => 'Service & Warranty',
                'hero_intro'   => 'Comprehensive service, maintenance, and warranty support for BELARUS tractors and agricultural machinery.',

                'service_intro_block'      => $serviceIntroEn,
                'service_types_block'      => $serviceTypesEn,
                'service_advantages_block' => $serviceAdvantagesEn,
                'warranty_terms_block'     => $warrantyTermsEn,

                // EN
                'title_en'        => 'Service & Warranty',
                'hero_heading_en' => 'Service & Warranty',
                'hero_intro_en'   => 'Comprehensive service, maintenance, and warranty support for BELARUS tractors and agricultural machinery.',
                'service_intro_block_en'      => $serviceIntroEn,
                'service_types_block_en'      => $serviceTypesEn,
                'service_advantages_block_en' => $serviceAdvantagesEn,
                'warranty_terms_block_en'     => $warrantyTermsEn,

                // AR
                'title_ar'        => 'الخدمة والضمان',
                'hero_heading_ar' => 'الخدمة والضمان',
                'hero_intro_ar'   => 'خدمات شاملة للصيانة والدعم والضمان لجرارات BELARUS والمعدات الزراعية.',
                'service_intro_block_ar'      => $serviceIntroAr,
                'service_types_block_ar'      => $serviceTypesAr,
                'service_advantages_block_ar' => $serviceAdvantagesAr,
                'warranty_terms_block_ar'     => $warrantyTermsAr,
            ]
        );
    }
}
