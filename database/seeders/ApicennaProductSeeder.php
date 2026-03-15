<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ApicennaProductSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::create([
            'name_en'        => 'Apicenna',
            'name_ar'        => 'أبيسينا',
            'slug'           => Str::slug('Apicenna Veterinary'),
            'description_en' => 'Apicenna - Modern veterinary pharmaceutical company specializing in antiparasitic drugs and hepatic disease treatments.',
            'description_ar' => 'أبيسينا - شركة بيطرية حديثة متخصصة في الأدوية المضادة للطفيليات وعلاج أمراض الكبد.',
            'main_image'     => 'products/main/apicenna-logo.jpg',
            'is_active'      => true,
            'sort_order'     => 5,
        ]);

        $items = [
            [
                'sku'          => 'API-EPRIMEC',
                'name_en'      => 'Eprimec',
                'name_ar'      => 'إبريمك',
                'model_number' => 'EPRIMEC-500ML',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/eprimec.jpg',
                'sort_order'   => 1,
                'specifications' => [
                    'category'    => 'Antiparasitic Drugs',
                    'form'        => 'Injectable Solution',
                    'size'        => '10 mL, 100 mL and 500 mL vials',
                    'per_unit'    => '1 mL',
                    'composition' => [
                        'Eprinomectin' => '10 mg/ml',
                        'Excipients'   => 'up to 1 ml',
                    ],
                ],
                'attributes' => [
                    'use'            => 'Drug for treatment and prevention of parasitic diseases in animals',
                    'target_animals' => 'Cattle, Sheep, Goats, Horses, Deer, Camels, Pigs, Arctic foxes',
                    'administration' => 'Subcutaneous or intramuscular',
                    'dosage' => [
                        'Cattle, small ruminants, horses, deer and camels' => '1 mL per 50 kg body weight (200 mcg/kg) subcutaneously or intramuscularly',
                        'Pigs'           => '1 mL per 33 kg body weight (300 mcg/kg) intramuscularly',
                        'Arctic and other foxes' => '0.2 mL per 10 kg body weight (200 mcg/kg) subcutaneously or intramuscularly',
                    ],
                    'indications' => 'Nematode diseases: dictyocausalosis, trichostrongylatosis, strongyloidosis, ascariasis, bunostomosis, telaziosis; hypodermatosis, estrosis, psoroptosis, sarcoptosis, sifunculatosis, malophagosis, blowflies and flesh flies. Horses: strongylosis, parascaridosis, oxyurosis, sarcoptosis and gastrophiliasis.',
                    'features' => [
                        'Broad-ranging action against internal and external parasites',
                        'Long-term protection up to 1 month',
                        'Effective against fly larvae',
                        'No milk rejections',
                        'Suitable for pregnant females',
                        'Only 8 days of beef rejection after drug administration',
                    ],
                    'shelf_life'   => '3 years from manufacture date; 28 days once opened',
                    'storage'      => '+5°C to +25°C, protected from direct sunlight',
                    'manufacturer' => 'Apicenna - EN.APICENNA.RU',
                ],
            ],
            [
                'sku'          => 'API-HEPATOJECT',
                'name_en'      => 'Hepatoject',
                'name_ar'      => 'هيباتوجيكت',
                'model_number' => 'HEPATOJECT-500ML',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/hepatoject.jpg',
                'sort_order'   => 2,
                'specifications' => [
                    'category'    => 'Drugs for Treatment and Prevention of Hepatic Diseases',
                    'form'        => 'Injectable Solution',
                    'size'        => '20 mL, 100 mL and 500 mL vials',
                    'per_unit'    => '1 mL',
                    'composition' => [
                        'L-ornithine hydrochloride' => '15 mg/ml',
                        'L-citrulline'              => '10 mg/ml',
                        'Arginine hydrochloride'    => '40 mg/ml',
                        'Excipients'                => 'up to 1 ml',
                    ],
                ],
                'attributes' => [
                    'use'            => 'For treatment of liver diseases of various etiologies in animals',
                    'target_animals' => 'Horses, Cattle, Pigs, Sheep, Piglets, Lambs, Foals, Calves',
                    'administration' => 'Subcutaneous, deep intramuscular or slowly intravenous',
                    'dosage' => [
                        'Horses'         => '50-100 mL per animal',
                        'Cattle (adults)'=> '50-100 mL per animal',
                        'Pigs, sheep (adults)' => '10-15 mL per animal',
                        'Piglets, lambs' => '3-5 mL per animal',
                        'Foals, calves'  => '1 mL per 5-10 kg body weight',
                        'Course'         => '1-2 times daily for 5 to 7 days',
                    ],
                    'indications' => 'Treatment of acute and chronic hepatic diseases of various etiologies, normalize liver function, accelerate liver cell regeneration after endo-and exatoxicosis, somatic and infectious diseases and reduce hepatotoxic effects of other drugs.',
                    'features' => [
                        'Wide range of applications',
                        'Has anti-ketosis effect',
                        'Has choleretic effect',
                        'Removes toxins from the body',
                        'Restores liver cells',
                        'Produces a rapid therapeutic effect',
                        'Suitable for various animal species',
                        'May be used for animals of any age',
                        'Minimal milk rejection period',
                    ],
                    'shelf_life'   => '3 years from manufacture date; 21 days once opened',
                    'storage'      => '+5°C to +25°C, protected from direct sunlight',
                    'manufacturer' => 'Apicenna - EN.APICENNA.RU',
                ],
            ],
        ];

        foreach ($items as $item) {
            $product->items()->create(array_merge($item, [
                'stock_quantity' => 0,
                'is_active'      => true,
            ]));
        }
    }
}
