<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OlkarProductSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::create([
            'name_en'        => 'O.L.KAR. Animal Health',
            'name_ar'        => 'أو إل كار - صحة الحيوانات',
            'slug'           => Str::slug('OLKAR Animal Health'),
            'description_en' => 'O.L.KAR. Animal Health - AgroZooVet service, manufacturer of veterinary medicines №1 in Ukraine.',
            'description_ar' => 'أو إل كار - شركة أوكرانية رائدة في تصنيع الأدوية البيطرية.',
            'main_image'     => 'products/main/olkar-logo.jpg',
            'is_active'      => true,
            'sort_order'     => 6,
        ]);

        $product->items()->create([
            'sku'            => 'OLK-METRONIDAZOLE-25',
            'name_en'        => 'Metronidazole 25% Powder',
            'name_ar'        => 'ميترونيدازول 25% مسحوق',
            'model_number'   => 'METRONIDAZOLE-25-500G',
            'price'          => 0.00,
            'compare_price'  => null,
            'stock_quantity' => 0,
            'in_stock'       => true,
            'image'          => 'products/items/metronidazole-25-powder.jpg',
            'sort_order'     => 1,
            'is_active'      => true,
            'specifications' => [
                'category'    => 'Anthelmintic Agents',
                'form'        => 'Powder - Microcrystalline white or light yellow color',
                'size'        => '10, 50, 100, 500, 1000 g',
                'packaging'   => 'Plastic jars, bags of polyethylene film or laminated foil',
                'per_unit'    => '1 g',
                'composition' => [
                    'Metronidazole' => '250 mg per 1 g of drug',
                ],
            ],
            'attributes' => [
                'use_en'         => 'Synthetic antimicrobial and antiprotozoal drug. Treatment of diarrhea caused by Campylobacter spp., ulcerous gingivitis, giardiasis, amebiasis, trichomoniasis, anaerobic infections.',
                'use_ar'         => 'دواء مضاد للميكروبات والطفيليات. يستخدم لعلاج الإسهال الناتج عن الكامبيلوباكتر، التهاب اللثة التقرحي، الجيارديا، داء الأميبا، داء المشعرات، والتهابات اللاهوائية.',
                'target_animals' => 'Dogs, Cats, Mink',
                'administration' => 'Oral',
                'dosage' => [
                    'General dose' => '40 mg (10 mg active ingredient) per 1 kg body weight twice a day',
                    'Course'       => '10-20 days',
                    'Giardiasis'   => '100 mg/kg body weight',
                ],
                'pharmacology'   => 'Active against Trichomonas spp., Gardnerella spp., Giardia spp., Entamoeba histolytica, Balantidium coli, Lamblia spp., and obligate anaerobes Bacteroides spp., Helicobacter pylori, Fusobacterium spp., Veillonela spp., Eubacterium spp., Clostridium spp., Prevotella spp., Peptococcus spp., Peptostreptococcus spp.',
                'contraindications' => 'Hypersensitivity to the drug, pregnancy (first trimester), lactation',
                'storage'        => 'Dry, dark place at 0°C to 20°C (List B)',
                'shelf_life'     => '3 years from the date of manufacture',
                'manufacturer'   => 'O.L.KAR. AgroZooVet service - Ukraine - www.agroolkar.com.ua',
            ],
        ]);
    }
}
