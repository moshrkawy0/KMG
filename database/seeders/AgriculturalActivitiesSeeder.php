<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AgriculturalPage;
use App\Models\AgriculturalCrop;
use App\Models\AgriculturalContribution;
use App\Models\AgriculturalVisionItem;
use App\Models\AgriculturalBulletPoint;

class AgriculturalActivitiesSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Agricultural Page — صف واحد (اختار id ثابت أو سيبه للـ current())
        AgriculturalPage::updateOrCreate(
            ['id' => 1],
            [
                'id' => 1,

                // HERO EN/AR
                'hero_title_en'    => 'Agricultural Activities',
                'hero_title_ar'    => 'الأنشطة الزراعية',

                'hero_subtitle_en' => "Sustainable farming, land reclamation, and high-quality crop production contributing to Egypt's national economy.",
                'hero_subtitle_ar' => 'زراعة مستدامة، واستصلاح أراضٍ، وإنتاج محاصيل عالية الجودة تسهم في دعم الاقتصاد القومي المصري.',

                'hero_image'       => null,

                // OVERVIEW EN/AR
                'overview_title_en' => 'A Strategic Pillar for Sustainable Development',
                'overview_title_ar' => 'ركيزة استراتيجية للتنمية المستدامة',

                'overview_description_en' => "The Company places significant strategic emphasis on the agricultural sector as a key pillar for achieving sustainable development and supporting the national economy of Egypt. Through responsible land reclamation and high-quality crop production, the Company contributes to strengthening food security and enhancing the country’s agricultural export capabilities.",
                'overview_description_ar' => 'تولي الشركة أهمية استراتيجية كبيرة للقطاع الزراعي باعتباره ركيزة أساسية لتحقيق التنمية المستدامة ودعم الاقتصاد القومي المصري. ومن خلال استصلاح الأراضي بشكل مسؤول وإنتاج محاصيل عالية الجودة، تسهم الشركة في تعزيز الأمن الغذائي وزيادة القدرة التصديرية للمنتجات الزراعية المصرية.',

                'overview_image'   => null,
                'overview_feddans' => '900',
                'overview_project' => '1.5M',
                'overview_since'   => '2022',

                // Production header EN/AR
                'production_label_en'    => '02 — Production',
                'production_label_ar'    => '02 — الإنتاج',

                'production_title_en'    => 'Agricultural Production Activities',
                'production_title_ar'    => 'أنشطة الإنتاج الزراعي',

                'production_subtitle_en' => 'A diverse range of crops and fruit-bearing trees using advanced techniques, modern irrigation systems, and best-practice farm management programs.',
                'production_subtitle_ar' => 'مجموعة متنوعة من المحاصيل والأشجار المثمرة باستخدام تقنيات متقدمة، وأنظمة ري حديثة، وبرامج إدارة مزارع وفقًا لأفضل الممارسات.',

                // National EN/AR
                'national_title_en'       => '1.5 Million Feddan Reclamation Project',
                'national_title_ar'       => 'مشروع استصلاح 1.5 مليون فدان',

                'national_description_en' => "In 2022, the Company officially entered the agricultural investment sector as part of the 1.5 Million Feddan National Reclamation Project in West Minya, aligning with the State’s strategy to expand cultivated land and reclaim desert areas, establish integrated agricultural production communities, and promote sustainable, production-based economic growth.",
                'national_description_ar' => 'في عام 2022، دخلت الشركة رسميًا مجال الاستثمار الزراعي ضمن مشروع استصلاح المليون ونصف المليون فدان في غرب المنيا، تماشيًا مع استراتيجية الدولة للتوسع في الرقعة الزراعية واستصلاح الأراضي الصحراوية، وإنشاء مجتمعات إنتاج زراعي متكاملة، ودعم نمو اقتصادي مستدام قائم على الإنتاج.',

                'national_image'          => null,

                // Forage EN/AR
                'forage_title_en'       => 'Forage Production & Export',
                'forage_title_ar'       => 'إنتاج وتصدير الأعلاف',

                'forage_description_en' => "In addition to crop production, the Company invests in the production and export of natural forage, particularly high-quality alfalfa (Lucerne), which is exported to Gulf countries in accordance with international standards. This activity supports livestock industries in importing markets, generates valuable foreign currency revenues, and reinforces the Company’s position as a reliable regional supplier of agricultural commodities.",
                'forage_description_ar' => 'بالإضافة إلى إنتاج المحاصيل، تستثمر الشركة في إنتاج وتصدير الأعلاف الطبيعية، وخاصة البرسيم الحجازي (اللفت) عالي الجودة، الذي يُصدَّر إلى دول الخليج وفقًا للمعايير الدولية. ويسهم هذا النشاط في دعم صناعات الثروة الحيوانية في أسواق الاستيراد، وتوليد عوائد مهمة من العملات الأجنبية، وتعزيز مكانة الشركة كمورّد إقليمي موثوق للسلع الزراعية.',

                'forage_image'          => null,

                // Vision quote EN/AR
                'vision_quote_en' => "The Company views agriculture not merely as a business activity, but as a national commitment to building a modern, sustainable agricultural sector that contributes to economic growth and strengthens Egypt’s regional and global standing.",
                'vision_quote_ar' => 'تنظر الشركة إلى الزراعة ليس فقط كنشاط تجاري، بل كالتزام وطني ببناء قطاع زراعي حديث ومستدام يسهم في دفع النمو الاقتصادي وتعزيز مكانة مصر إقليميًا وعالميًا.',
            ]
        );

        // 2) Agricultural Crops
        $crops = [
            [
                'emoji'           => '🌴',
                'title_en'        => 'Date Palms',
                'title_ar'        => 'أشجار النخيل',
                'description_en'  => 'Cultivated using advanced agricultural techniques for premium quality yield.',
                'description_ar'  => 'تُزرع باستخدام تقنيات زراعية متقدمة للحصول على محصول عالي الجودة.',
                'image'           => null,
                'sort_order'      => 1,
            ],
            [
                'emoji'           => '🍋',
                'title_en'        => 'Lemon & Citrus',
                'title_ar'        => 'الليمون والحمضيات',
                'description_en'  => 'Export-grade quality meeting international market standards.',
                'description_ar'  => 'جودة عالية ملائمة للتصدير بما يتوافق مع معايير الأسواق الدولية.',
                'image'           => null,
                'sort_order'      => 2,
            ],
            [
                'emoji'           => '🍎',
                'title_en'        => 'Fruit Crops',
                'title_ar'        => 'المحاصيل الثمرية',
                'description_en'  => "Diverse varieties suited to the region’s soil and climate conditions.",
                'description_ar'  => 'تشكيلة متنوعة من المحاصيل الملائمة لطبيعة التربة والظروف المناخية في المنطقة.',
                'image'           => null,
                'sort_order'      => 3,
            ],
            [
                'emoji'           => '🌿',
                'title_en'        => 'Alfalfa (Lucerne)',
                'title_ar'        => 'البرسيم الحجازي (اللفت)',
                'description_en'  => 'High-quality forage exported to Gulf countries per international standards.',
                'description_ar'  => 'علف طبيعي عالي الجودة يُصدَّر إلى دول الخليج وفقًا للمعايير الدولية.',
                'image'           => null,
                'sort_order'      => 4,
            ],
        ];

        foreach ($crops as $data) {
            AgriculturalCrop::updateOrCreate(
                ['title_en' => $data['title_en']],
                $data + [
                    'title'     => $data['title_en'], // لعمود title القديم
                    'is_active' => true,
                ]
            );
        }

        // 3) Contributions
        $contributions = [
            [
                'icon'           => '📈',
                'title_en'       => 'Agricultural Output',
                'title_ar'       => 'زيادة الإنتاج الزراعي',
                'description_en' => 'Increasing local agricultural output and improving crop quality.',
                'description_ar' => 'زيادة الإنتاج الزراعي المحلي وتحسين جودة المحاصيل.',
                'sort_order'     => 1,
            ],
            [
                'icon'           => '🔗',
                'title_en'       => 'Supply Chains',
                'title_ar'       => 'سلاسل الإمداد',
                'description_en' => 'Strengthening agricultural supply chains and market competitiveness.',
                'description_ar' => 'تعزيز سلاسل الإمداد الزراعية ورفع القدرة التنافسية في الأسواق.',
                'sort_order'     => 2,
            ],
            [
                'icon'           => '🌍',
                'title_en'       => 'Export Growth',
                'title_ar'       => 'نمو الصادرات',
                'description_en' => 'Supporting the growth of agricultural exports and access to new international markets.',
                'description_ar' => 'دعم نمو الصادرات الزراعية وفتح أسواق دولية جديدة.',
                'sort_order'     => 3,
            ],
            [
                'icon'           => '👷',
                'title_en'       => 'Job Creation',
                'title_ar'       => 'خلق فرص عمل',
                'description_en' => 'Creating employment opportunities and fostering development in newly reclaimed regions.',
                'description_ar' => 'خلق فرص عمل ودعم التنمية في المناطق الجديدة المستصلحة.',
                'sort_order'     => 4,
            ],
        ];

        foreach ($contributions as $data) {
            AgriculturalContribution::updateOrCreate(
                ['title_en' => $data['title_en']],
                $data + [
                    'title'     => $data['title_en'], // عمود title القديم
                    'is_active' => true,
                ]
            );
        }

        // 4) Bullet Points: National (استخدام العمود القديم text فقط)
        $nationalBullets = [
            'Expand cultivated land and reclaim desert areas.',
            'Establish integrated agricultural production communities.',
            'Promote sustainable, production-based economic growth.',
        ];

        foreach ($nationalBullets as $index => $text) {
            AgriculturalBulletPoint::updateOrCreate(
                ['section' => 'national', 'sort_order' => $index + 1],
                [
                    'section'    => 'national',
                    'text'       => $text,
                    'sort_order' => $index + 1,
                    'is_active'  => true,
                ]
            );
        }

        // 5) Bullet Points: Forage
        $forageBullets = [
            'Supporting livestock industries in importing markets.',
            'Generating valuable foreign currency revenues.',
            'Reinforcing the Company’s position as a reliable regional supplier.',
        ];

        foreach ($forageBullets as $index => $text) {
            AgriculturalBulletPoint::updateOrCreate(
                ['section' => 'forage', 'sort_order' => $index + 1],
                [
                    'section'    => 'forage',
                    'text'       => $text,
                    'sort_order' => $index + 1,
                    'is_active'  => true,
                ]
            );
        }

        // 6) Vision Items
        $visions = [
            [
                'number'        => '01',
                'title_en'      => 'Land Expansion',
                'title_ar'      => 'توسيع الرقعة الزراعية',
                'description_en'=> 'Expanding reclaimed and cultivated areas while improving per-feddan productivity.',
                'description_ar'=> 'توسيع المساحات المستصلحة والمزروعة مع تحسين إنتاجية الفدان.',
                'sort_order'    => 1,
            ],
            [
                'number'        => '02',
                'title_en'      => 'Smart Agriculture',
                'title_ar'      => 'الزراعة الذكية',
                'description_en'=> 'Integrating smart agriculture and modern technologies.',
                'description_ar'=> 'دمج الزراعة الذكية والتقنيات الحديثة في منظومة العمل.',
                'sort_order'    => 2,
            ],
            [
                'number'        => '03',
                'title_en'      => 'Sustainability',
                'title_ar'      => 'الاستدامة',
                'description_en'=> 'Achieving environmental sustainability and responsible resource management.',
                'description_ar'=> 'تحقيق الاستدامة البيئية والإدارة المسؤولة للموارد.',
                'sort_order'    => 3,
            ],
            [
                'number'        => '04',
                'title_en'      => 'Export Growth',
                'title_ar'      => 'نمو الصادرات',
                'description_en'=> 'Supporting national objectives to increase agricultural exports and drive comprehensive development.',
                'description_ar'=> 'دعم الأهداف الوطنية لزيادة الصادرات الزراعية ودفع مسيرة التنمية الشاملة.',
                'sort_order'    => 4,
            ],
        ];

        foreach ($visions as $data) {
            AgriculturalVisionItem::updateOrCreate(
                ['number' => $data['number']],
                $data + [
                    'title'     => $data['title_en'], // لعمود title القديم لو موجود
                    'is_active' => true,
                ]
            );
        }
    }
}
