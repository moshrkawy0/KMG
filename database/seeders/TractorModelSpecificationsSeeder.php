<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\SpecificationGroup;
use App\Models\SpecificationItem;
use App\Models\SpecificationValue;
use App\Models\TractorModel;
use App\Models\TractorType;
use App\Models\TractorVariant;
use Illuminate\Database\Seeder;

class TractorModelSpecificationsSeeder extends Seeder
{
    public function run(): void
    {
        // 1) نوع الجرارات
        $type = TractorType::first() ?? TractorType::create([
            'name' => 'Tractors',
            'slug' => 'tractors',
        ]);

        // 2) براند
        $brand = Brand::first() ?? Brand::create([
            'name' => 'BELARUS',
            'slug' => 'belarus',
        ]);

        // 3) موديل
        $model = TractorModel::firstOrCreate(
            ['slug' => 'belarus-311'],
            [
                'tractor_type_id' => $type->id,
                'name'           => 'BELARUS-311',
                'horsepower'     => 33,
                'engine'         => 'Laidong 3T30',
                'year'           => 2024,
                'description'    => 'Sample description for BELARUS-311 tractor model.',
                'is_featured'    => true,
                'is_active'      => true,
                'sort_order'     => 0,
            ]
        );

        // ربط الموديل بالبراند
        $model->brands()->syncWithoutDetaching([$brand->id]);

        // 4) Variant تجريبي
        $variant = TractorVariant::firstOrCreate(
            [
                'tractor_model_id' => $model->id,
                'name'             => 'Standard',
            ],
            [
                'brand_id'  => $brand->id,
                'year'      => 2024,
                'price'     => 0,
                'horsepower'=> 33,
            ]
        );

        // 5) امسح أي groups قديمة (و Items و Values بتاعتها) عشان ما يتكرروش
        SpecificationValue::where('tractor_model_id', $model->id)->delete();
        $model->specificationGroups()->delete();

        /*
         * ========== Group: Engine Information ==========
         */

        $engineGroup = SpecificationGroup::create([
            'tractor_model_id' => $model->id,
            'group_name'       => 'Engine Information',
            'sort_order'       => 1,
        ]);

        $engineItems = [
            'type'   => SpecificationItem::create([
                'specification_group_id' => $engineGroup->id,
                'key'                    => 'Type',
                'sort_order'             => 1,
            ]),
            'model'  => SpecificationItem::create([
                'specification_group_id' => $engineGroup->id,
                'key'                    => 'Model',
                'sort_order'             => 2,
            ]),
            'power'  => SpecificationItem::create([
                'specification_group_id' => $engineGroup->id,
                'key'                    => 'Power, h.p.',
                'sort_order'             => 3,
            ]),
        ];

        /*
         * ========== Group: Transmission ==========
         */

        $transGroup = SpecificationGroup::create([
            'tractor_model_id' => $model->id,
            'group_name'       => 'Transmission',
            'sort_order'       => 2,
        ]);

        $transItems = [
            'clutch' => SpecificationItem::create([
                'specification_group_id' => $transGroup->id,
                'key'                    => 'Clutch',
                'sort_order'             => 1,
            ]),
            'gears'  => SpecificationItem::create([
                'specification_group_id' => $transGroup->id,
                'key'                    => 'Number of gears: forward/reverse',
                'sort_order'             => 2,
            ]),
        ];

        /*
         * ========== Group: Dimensions and weight ==========
         */

        $dimGroup = SpecificationGroup::create([
            'tractor_model_id' => $model->id,
            'group_name'       => 'Dimensions and weight',
            'sort_order'       => 3,
        ]);

        $dimItems = [
            'size'   => SpecificationItem::create([
                'specification_group_id' => $dimGroup->id,
                'key'                    => 'Length / width / height, mm',
                'sort_order'             => 1,
            ]),
            'weight' => SpecificationItem::create([
                'specification_group_id' => $dimGroup->id,
                'key'                    => 'Operating weight, kg',
                'sort_order'             => 2,
            ]),
        ];

        /*
         * ========== Values per Variant ==========
         * دلوقتي بنسجل القيم في جدول specification_values
         */

        // Engine values
        SpecificationValue::insert([
            [
                'tractor_model_id'        => $model->id,
                'specification_group_id'  => $engineGroup->id,
                'specification_item_id'   => $engineItems['type']->id,
                'tractor_variant_id'      => $variant->id,
                'value'                   => 'diesel',
                'value_max'               => null,
                'sort_order'              => 1,
            ],
            [
                'tractor_model_id'        => $model->id,
                'specification_group_id'  => $engineGroup->id,
                'specification_item_id'   => $engineItems['model']->id,
                'tractor_variant_id'      => $variant->id,
                'value'                   => 'Laidong 3T30',
                'value_max'               => null,
                'sort_order'              => 2,
            ],
            [
                'tractor_model_id'        => $model->id,
                'specification_group_id'  => $engineGroup->id,
                'specification_item_id'   => $engineItems['power']->id,
                'tractor_variant_id'      => $variant->id,
                'value'                   => '33',
                'value_max'               => null,
                'sort_order'              => 3,
            ],
        ]);

        // Transmission values
        SpecificationValue::insert([
            [
                'tractor_model_id'        => $model->id,
                'specification_group_id'  => $transGroup->id,
                'specification_item_id'   => $transItems['clutch']->id,
                'tractor_variant_id'      => $variant->id,
                'value'                   => 'mechanical, stepped',
                'value_max'               => null,
                'sort_order'              => 1,
            ],
            [
                'tractor_model_id'        => $model->id,
                'specification_group_id'  => $transGroup->id,
                'specification_item_id'   => $transItems['gears']->id,
                'tractor_variant_id'      => $variant->id,
                'value'                   => '8 / 4 (16 / 8)',
                'value_max'               => null,
                'sort_order'              => 2,
            ],
        ]);

        // Dimensions values
        SpecificationValue::insert([
            [
                'tractor_model_id'        => $model->id,
                'specification_group_id'  => $dimGroup->id,
                'specification_item_id'   => $dimItems['size']->id,
                'tractor_variant_id'      => $variant->id,
                'value'                   => '3050 / 1300 / 2280',
                'value_max'               => null,
                'sort_order'              => 1,
            ],
            [
                'tractor_model_id'        => $model->id,
                'specification_group_id'  => $dimGroup->id,
                'specification_item_id'   => $dimItems['weight']->id,
                'tractor_variant_id'      => $variant->id,
                'value'                   => '1500',
                'value_max'               => null,
                'sort_order'              => 2,
            ],
        ]);
    }
}
