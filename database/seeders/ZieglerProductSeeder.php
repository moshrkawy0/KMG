<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ZieglerProductSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::create([
            'name_en'        => 'Ziegler',
            'name_ar'        => 'زيغلر',
            'slug'           => Str::slug('Ziegler Homoopathika ad us vet'),
            'description_en' => 'ZIEGLER - Homöopathika ad us. vet. German manufacturer of naturally proven veterinary homeopathic medicines.',
            'description_ar' => 'زيغلر - شركة ألمانية متخصصة في تصنيع المستحضرات الهوميوباثية البيطرية الطبيعية المجربة.',
            'main_image'     => 'products/main/ziegler-logo.jpg',
            'is_active'      => true,
            'sort_order'     => 4,
        ]);

        $product->items()->create([
            'sku'            => 'ZIG-TARANTULA-D6',
            'name_en'        => 'Tarantula Cubensis D6',
            'name_ar'        => 'تارانتولا كيوبنسيس D6',
            'model_number'   => 'TARANTULA-D6-100ML',
            'price'          => 0.00,
            'compare_price'  => null,
            'stock_quantity' => 0,
            'in_stock'       => true,
            'image'          => 'products/items/tarantula-cubensis-d6.jpg',
            'sort_order'     => 1,
            'is_active'      => true,
            'specifications' => [
                'category'    => 'Homeopathic',
                'form'        => 'Injectable Solution - Liquid dilution',
                'size'        => '100 mL',
                'origin'      => 'Made in Germany',
                'composition' => [
                    'Tarantula cubensis D6' => '10 g per 10 mL',
                ],
            ],
            'attributes' => [
                'use_ar'         => 'مستحضر هوميوباثي مصنوع من الرتيلاء الكوبي بأكمله، يستخدم في الطب البيطري لخصائصه المضادة للالتهابات وتخفيف الآلام وشفاء الجروح وخصائصه المضادة للأورام.',
                'use_en'         => 'Homeopathic preparation made from the whole Cuban tarantula. Used in veterinary medicine for its anti-inflammatory, analgesic, wound-healing and antitumor properties.',
                'target_animals' => 'Horses, Cattle, Sheep, Goats, Camels',
                'administration' => 'Injectable - as per veterinary instructions',
                'dosage'         => 'As per veterinary doctor instructions',
                'manufacturer'   => 'ZIEGLER GmbH Homöopathika ad us. vet. - Germany',
            ],
        ]);
    }
}
