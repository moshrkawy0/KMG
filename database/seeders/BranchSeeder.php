<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [

            // ====================
            // Branch 1 — Dubai
            // ====================
            [
                'branch' => [
                    'name'       => 'Dubai Headquarters',
                    'city'       => 'Dubai',
                    'country'    => 'UAE',
                    'address'    => 'Al Quoz Industrial Area 3, Warehouse 15, Dubai, UAE',
                    'latitude'   => 25.1340,
                    'longitude'  => 55.2220,
                    'is_active'  => true,
                    'sort_order' => 1,

                    // متعدد اللغات
                    'name_en'    => 'Dubai Headquarters',
                    'name_ar'    => 'المقر الرئيسي دبي',
                    'city_en'    => 'Dubai',
                    'city_ar'    => 'دبي',
                    'country_en' => 'United Arab Emirates',
                    'country_ar' => 'الإمارات العربية المتحدة',
                    'address_en' => 'Al Quoz Industrial Area 3, Warehouse 15, Dubai, UAE',
                    'address_ar' => 'منطقة القوز الصناعية 3، مستودع 15، دبي، الإمارات',

                    // Hero & Labels
                    'page_title_en'       => 'Contact Us — Sobek',
                    'page_title_ar'       => 'تواصل معنا — سوبيك',
                    'hero_title_en'       => 'Get In Touch',
                    'hero_title_ar'       => 'تواصل معنا',
                    'hero_subtitle_en'    => 'Contact Us',
                    'hero_subtitle_ar'    => 'تواصل معنا',
                    'hero_description_en' => 'Find us across multiple locations — we are always here to help you with your needs.',
                    'hero_description_ar' => 'تواجدنا في عدة فروع يضمن لك قرب الخدمة ودعم سريع لاحتياجاتك في أي وقت.',

                    'branches_label_en'   => 'Our Branches',
                    'branches_label_ar'   => 'فروعنا',
                    'details_label_en'    => 'Branch Details',
                    'details_label_ar'    => 'بيانات الفرع',
                    'team_label_en'       => 'Our Team',
                    'team_label_ar'       => 'فريق العمل',
                ],
                'contacts' => [
                    ['type' => 'phone',    'label' => 'Main Line',  'value' => '+971 4 123 4567',   'sort_order' => 1],
                    ['type' => 'whatsapp', 'label' => 'Sales',      'value' => '+971501234567',    'sort_order' => 2],
                    ['type' => 'email',    'label' => 'General',    'value' => 'dubai@sobek.com',  'sort_order' => 3],
                ],
                'team' => [
                    [
                        'name'         => 'Ahmed Al Mansouri',
                        'name_en'      => 'Ahmed Al Mansouri',
                        'name_ar'      => 'أحمد المنصوري',
                        'position'     => 'Branch Manager',
                        'position_en'  => 'Branch Manager',
                        'position_ar'  => 'مدير الفرع',
                        'phone'        => '+971501111111',
                        'email'        => 'ahmed@sobek.com',
                        'sort_order'   => 1,
                    ],
                    [
                        'name'         => 'Sara El Sayed',
                        'name_en'      => 'Sara El Sayed',
                        'name_ar'      => 'سارة السيد',
                        'position'     => 'Sales Executive',
                        'position_en'  => 'Sales Executive',
                        'position_ar'  => 'مسؤول مبيعات',
                        'phone'        => '+971502222222',
                        'email'        => 'sara@sobek.com',
                        'sort_order'   => 2,
                    ],
                    [
                        'name'         => 'Khalid Ibrahim',
                        'name_en'      => 'Khalid Ibrahim',
                        'name_ar'      => 'خالد إبراهيم',
                        'position'     => 'Technical Support',
                        'position_en'  => 'Technical Support',
                        'position_ar'  => 'دعم فني',
                        'phone'        => '+971503333333',
                        'email'        => 'khalid@sobek.com',
                        'sort_order'   => 3,
                    ],
                ],
            ],

            // ====================
            // Branch 2 — Abu Dhabi
            // ====================
            [
                'branch' => [
                    'name'       => 'Abu Dhabi Branch',
                    'city'       => 'Abu Dhabi',
                    'country'    => 'UAE',
                    'address'    => 'Mussafah Industrial Area, Sector M-10, Abu Dhabi, UAE',
                    'latitude'   => 24.3613,
                    'longitude'  => 54.5124,
                    'is_active'  => true,
                    'sort_order' => 2,

                    'name_en'    => 'Abu Dhabi Branch',
                    'name_ar'    => 'فرع أبوظبي',
                    'city_en'    => 'Abu Dhabi',
                    'city_ar'    => 'أبوظبي',
                    'country_en' => 'United Arab Emirates',
                    'country_ar' => 'الإمارات العربية المتحدة',
                    'address_en' => 'Mussafah Industrial Area, Sector M-10, Abu Dhabi, UAE',
                    'address_ar' => 'المنطقة الصناعية مصفح، قطاع M-10، أبوظبي، الإمارات',

                    'page_title_en'       => 'Contact Us — Sobek',
                    'page_title_ar'       => 'تواصل معنا — سوبيك',
                    'hero_title_en'       => 'Get In Touch',
                    'hero_title_ar'       => 'تواصل معنا',
                    'hero_subtitle_en'    => 'Contact Us',
                    'hero_subtitle_ar'    => 'تواصل معنا',
                    'hero_description_en' => 'Find us across multiple locations — we are always here to help you with your needs.',
                    'hero_description_ar' => 'تواجدنا في عدة فروع يضمن لك قرب الخدمة ودعم سريع لاحتياجاتك في أي وقت.',

                    'branches_label_en'   => 'Our Branches',
                    'branches_label_ar'   => 'فروعنا',
                    'details_label_en'    => 'Branch Details',
                    'details_label_ar'    => 'بيانات الفرع',
                    'team_label_en'       => 'Our Team',
                    'team_label_ar'       => 'فريق العمل',
                ],
                'contacts' => [
                    ['type' => 'phone',    'label' => 'Main Line',  'value' => '+971 2 987 6543',      'sort_order' => 1],
                    ['type' => 'whatsapp', 'label' => 'Support',    'value' => '+971509876543',        'sort_order' => 2],
                    ['type' => 'email',    'label' => 'General',    'value' => 'abudhabi@sobek.com',   'sort_order' => 3],
                    ['type' => 'fax',      'label' => 'Fax',        'value' => '+971 2 987 6500',      'sort_order' => 4],
                ],
                'team' => [
                    [
                        'name'         => 'Mohamed Al Hamdan',
                        'name_en'      => 'Mohamed Al Hamdan',
                        'name_ar'      => 'محمد الحمدان',
                        'position'     => 'Branch Manager',
                        'position_en'  => 'Branch Manager',
                        'position_ar'  => 'مدير الفرع',
                        'phone'        => '+971504444444',
                        'email'        => 'mohamed@sobek.com',
                        'sort_order'   => 1,
                    ],
                    [
                        'name'         => 'Fatima Nasser',
                        'name_en'      => 'Fatima Nasser',
                        'name_ar'      => 'فاطمة ناصر',
                        'position'     => 'Sales Executive',
                        'position_en'  => 'Sales Executive',
                        'position_ar'  => 'مسؤول مبيعات',
                        'phone'        => '+971505555555',
                        'email'        => 'fatima@sobek.com',
                        'sort_order'   => 2,
                    ],
                ],
            ],

            // ====================
            // Branch 3 — Sharjah
            // ====================
            [
                'branch' => [
                    'name'       => 'Sharjah Branch',
                    'city'       => 'Sharjah',
                    'country'    => 'UAE',
                    'address'    => 'Industrial Area 18, Street 5, Sharjah, UAE',
                    'latitude'   => 25.3462,
                    'longitude'  => 55.4209,
                    'is_active'  => true,
                    'sort_order' => 3,

                    'name_en'    => 'Sharjah Branch',
                    'name_ar'    => 'فرع الشارقة',
                    'city_en'    => 'Sharjah',
                    'city_ar'    => 'الشارقة',
                    'country_en' => 'United Arab Emirates',
                    'country_ar' => 'الإمارات العربية المتحدة',
                    'address_en' => 'Industrial Area 18, Street 5, Sharjah, UAE',
                    'address_ar' => 'المنطقة الصناعية 18، شارع 5، الشارقة، الإمارات',

                    'page_title_en'       => 'Contact Us — Sobek',
                    'page_title_ar'       => 'تواصل معنا — سوبيك',
                    'hero_title_en'       => 'Get In Touch',
                    'hero_title_ar'       => 'تواصل معنا',
                    'hero_subtitle_en'    => 'Contact Us',
                    'hero_subtitle_ar'    => 'تواصل معنا',
                    'hero_description_en' => 'Find us across multiple locations — we are always here to help you with your needs.',
                    'hero_description_ar' => 'تواجدنا في عدة فروع يضمن لك قرب الخدمة ودعم سريع لاحتياجاتك في أي وقت.',

                    'branches_label_en'   => 'Our Branches',
                    'branches_label_ar'   => 'فروعنا',
                    'details_label_en'    => 'Branch Details',
                    'details_label_ar'    => 'بيانات الفرع',
                    'team_label_en'       => 'Our Team',
                    'team_label_ar'       => 'فريق العمل',
                ],
                'contacts' => [
                    ['type' => 'phone',    'label' => 'Main Line', 'value' => '+971 6 555 7890',     'sort_order' => 1],
                    ['type' => 'whatsapp', 'label' => 'Sales',     'value' => '+971506667890',       'sort_order' => 2],
                    ['type' => 'email',    'label' => 'General',   'value' => 'sharjah@sobek.com',   'sort_order' => 3],
                ],
                'team' => [
                    [
                        'name'         => 'Omar Saleh',
                        'name_en'      => 'Omar Saleh',
                        'name_ar'      => 'عمر صالح',
                        'position'     => 'Branch Manager',
                        'position_en'  => 'Branch Manager',
                        'position_ar'  => 'مدير الفرع',
                        'phone'        => '+971506000001',
                        'email'        => 'omar@sobek.com',
                        'sort_order'   => 1,
                    ],
                    [
                        'name'         => 'Layla Hassan',
                        'name_en'      => 'Layla Hassan',
                        'name_ar'      => 'ليلى حسن',
                        'position'     => 'Sales Executive',
                        'position_en'  => 'Sales Executive',
                        'position_ar'  => 'مسؤول مبيعات',
                        'phone'        => '+971506000002',
                        'email'        => 'layla@sobek.com',
                        'sort_order'   => 2,
                    ],
                    [
                        'name'         => 'Yousef Khalil',
                        'name_en'      => 'Yousef Khalil',
                        'name_ar'      => 'يوسف خليل',
                        'position'     => 'Technical Support',
                        'position_en'  => 'Technical Support',
                        'position_ar'  => 'دعم فني',
                        'phone'        => '+971506000003',
                        'email'        => 'yousef@sobek.com',
                        'sort_order'   => 3,
                    ],
                ],
            ],

            // ====================
            // Branch 4 — Ras Al Khaimah
            // ====================
            [
                'branch' => [
                    'name'       => 'Ras Al Khaimah Branch',
                    'city'       => 'Ras Al Khaimah',
                    'country'    => 'UAE',
                    'address'    => 'Al Hamra Industrial Zone, RAK, UAE',
                    'latitude'   => 25.7895,
                    'longitude'  => 55.9432,
                    'is_active'  => true,
                    'sort_order' => 4,

                    'name_en'    => 'Ras Al Khaimah Branch',
                    'name_ar'    => 'فرع رأس الخيمة',
                    'city_en'    => 'Ras Al Khaimah',
                    'city_ar'    => 'رأس الخيمة',
                    'country_en' => 'United Arab Emirates',
                    'country_ar' => 'الإمارات العربية المتحدة',
                    'address_en' => 'Al Hamra Industrial Zone, RAK, UAE',
                    'address_ar' => 'منطقة الحمراء الصناعية، رأس الخيمة، الإمارات',

                    'page_title_en'       => 'Contact Us — Sobek',
                    'page_title_ar'       => 'تواصل معنا — سوبيك',
                    'hero_title_en'       => 'Get In Touch',
                    'hero_title_ar'       => 'تواصل معنا',
                    'hero_subtitle_en'    => 'Contact Us',
                    'hero_subtitle_ar'    => 'تواصل معنا',
                    'hero_description_en' => 'Find us across multiple locations — we are always here to help you with your needs.',
                    'hero_description_ar' => 'تواجدنا في عدة فروع يضمن لك قرب الخدمة ودعم سريع لاحتياجاتك في أي وقت.',

                    'branches_label_en'   => 'Our Branches',
                    'branches_label_ar'   => 'فروعنا',
                    'details_label_en'    => 'Branch Details',
                    'details_label_ar'    => 'بيانات الفرع',
                    'team_label_en'       => 'Our Team',
                    'team_label_ar'       => 'فريق العمل',
                ],
                'contacts' => [
                    ['type' => 'phone',    'label' => 'Main Line', 'value' => '+971 7 222 3344', 'sort_order' => 1],
                    ['type' => 'whatsapp', 'label' => 'Sales',     'value' => '+971507223344',  'sort_order' => 2],
                    ['type' => 'email',    'label' => 'General',   'value' => 'rak@sobek.com',  'sort_order' => 3],
                ],
                'team' => [
                    [
                        'name'         => 'Hassan Al Zaabi',
                        'name_en'      => 'Hassan Al Zaabi',
                        'name_ar'      => 'حسن الزعابي',
                        'position'     => 'Branch Manager',
                        'position_en'  => 'Branch Manager',
                        'position_ar'  => 'مدير الفرع',
                        'phone'        => '+971507000001',
                        'email'        => 'hassan@sobek.com',
                        'sort_order'   => 1,
                    ],
                    [
                        'name'         => 'Noor Mahmoud',
                        'name_en'      => 'Noor Mahmoud',
                        'name_ar'      => 'نور محمود',
                        'position'     => 'Sales Executive',
                        'position_en'  => 'Sales Executive',
                        'position_ar'  => 'مسؤول مبيعات',
                        'phone'        => '+971507000002',
                        'email'        => 'noor@sobek.com',
                        'sort_order'   => 2,
                    ],
                ],
            ],

        ];

        foreach ($branches as $data) {

            $slugBase = $data['branch']['name_en'] ?? $data['branch']['name'];

            $branch = Branch::firstOrCreate(
                ['slug' => Str::slug($slugBase)],
                $data['branch']
            );

            foreach ($data['contacts'] as $contact) {
                $branch->contacts()->firstOrCreate(
                    ['type' => $contact['type'], 'value' => $contact['value']],
                    $contact
                );
            }

            foreach ($data['team'] as $member) {
                $branch->teamMembers()->firstOrCreate(
                    ['email' => $member['email']],
                    $member
                );
            }
        }
    }
}
