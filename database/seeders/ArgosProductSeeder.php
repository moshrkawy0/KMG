<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArgosProductSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::create([
            'name_en'        => 'Laboratorios Argos S.R.L.',
            'name_ar'        => 'لابوراتوريوس أرجوس',
            'slug'           => Str::slug('Laboratorios Argos SRL'),
            'description_en' => 'Laboratorios ARGOS S.R.L. is a veterinary pharmaceutical manufacturer specializing in injectable solutions for animal healthcare.',
            'description_ar' => 'لابوراتوريوس أرجوس شركة متخصصة في تصنيع المستحضرات البيطرية القابلة للحقن للرعاية الصحية للحيوانات.',
            'main_image'     => 'products/main/argos-logo.jpg',
            'is_active'      => true,
            'sort_order'     => 2,
        ]);

        $items = [
            [
                'sku'          => 'ARGOS-ESTROBEN',
                'name_en'      => 'Estroben',
                'model_number' => 'ESTROBEN-10ML',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/estroben.jpg',
                'sort_order'   => 1,
                'specifications' => [
                    'category'    => 'Hormonal',
                    'form'        => 'Injectable Solution',
                    'size'        => '10 mL Glass Vials',
                    'per_unit'    => '100mL',
                    'composition' => [
                        'Estradiol benzoate' => '250 mg',
                        'Formulating agents' => 'qs',
                    ],
                ],
                'attributes' => [
                    'indications'    => 'Treatment of anestrus. Retained placenta and expulsion of mummified fetus. Pus expulsion in pyometra. Oestrus induction. For avoiding the implantation of a fertilized egg in queens and bitches.',
                    'target_animals' => 'Bovines, Porcines, Equines, Ovines, Camels, Canines and Felines',
                    'administration' => 'Intramuscular or subcutaneous',
                    'dosage' => [
                        'Cows'    => '1-2 mL general; Anestrus: 4 mL; Metritis: 1.5-2 mL',
                        'Mares'   => 'Anestrus 2-4 mL; Urinary incontinence: 0.8-1.6 mL',
                        'Camels'  => 'General dose: 1-2 mL; Anestrus 2-4 mL',
                        'Sow'     => '1-2 mL',
                        'Ewe'     => '1-2 mL',
                        'Bitches' => '0.01-0.1 mL per kg bodyweight',
                        'Queens'  => '0.01 mL',
                    ],
                ],
            ],
            [
                'sku'          => 'ARGOS-MINERCAL',
                'name_en'      => 'Minercal',
                'model_number' => 'MINERCAL-250ML',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/minercal.jpg',
                'sort_order'   => 2,
                'specifications' => [
                    'category'    => 'Vitamins and Minerals',
                    'form'        => 'Injectable Solution',
                    'size'        => '50, 100 and 250 mL glass vials',
                    'per_unit'    => '100mL',
                    'composition' => [
                        'Vitamin A palmitate'               => '2.000.000 IU',
                        'Vitamin D3'                        => '2.000.000 IU',
                        'Vitamin E acetate'                 => '1.000 IU',
                        'Sodium selenite pentahydrate'      => '14 mg',
                        'Copper sulphate pentahydrate'      => '850 mg',
                        'Zinc sulphate monohydrate'         => '55 mg',
                        'Cobalt chloride hexahydrate'       => '55 mg',
                        'Magnesium hypophosphite trihydrate' => '2.5 g',
                        'Calcium chloride dihydrate'        => '12 g',
                        'Formulating agents'                => 'qs',
                    ],
                ],
                'attributes' => [
                    'indications'    => 'Coadjuvant in the prevention of Selenium, Phosphorus, Magnesium, Calcium, Vitamin A, E and D deficiencies. Myositis in equines and bovines. White muscle disease.',
                    'target_animals' => 'Cattle, Horses, Calves, Foals, Sheep, Goats',
                    'administration' => 'Intramuscular or subcutaneous',
                    'dosage' => [
                        'Cattle and Horses'  => '10 mL intramuscular',
                        'Calves and Foals'   => '5 mL intramuscular',
                        'Sheep and Goats'    => '3-5 mL subcutaneous or intramuscular',
                    ],
                ],
            ],
            [
                'sku'          => 'ARGOS-CINCOBE',
                'name_en'      => 'Cincobe',
                'model_number' => 'CINCOBE-50ML',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/cincobe.jpg',
                'sort_order'   => 3,
                'specifications' => [
                    'category'    => 'Vitamins',
                    'form'        => 'Injectable Solution',
                    'size'        => '50, 100 and 250 mL glass vials',
                    'per_unit'    => '100mL',
                    'composition' => [
                        'Thiamine HCl'        => '2 g',
                        'Riboflavin phosphate' => '100 mg',
                        'Piridoxine HCL'      => '200 mg',
                        'Nicotinamide'        => '1 g',
                        'Calcium panthotenate'=> '200 mg',
                        'Formulating agents'  => 'qs',
                    ],
                ],
                'attributes' => [
                    'indications'    => 'Lacking states. Anorexia. Stress. Adynamia. Hypovitaminosis B. Neuritis. Neuralgias. Cachexia. Race horses training.',
                    'target_animals' => 'Cattle, Horses, Sheep, Swine, Dogs, Cats',
                    'administration' => 'Intravenous or intramuscular',
                    'dosage' => [
                        'Cattle and Horses'      => '10 mL daily for 5 days IV or IM',
                        'Sheep, Swine, Big dogs' => '5 mL daily for 5 days IM',
                        'Small dogs and cats'    => '2.5 mL daily for 5 days IM',
                    ],
                ],
            ],
            [
                'sku'          => 'ARGOS-VITALBE',
                'name_en'      => 'Vitalbe',
                'model_number' => 'VITALBE-1000ML',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/vitalbe.jpg',
                'sort_order'   => 4,
                'specifications' => [
                    'category'    => 'Glucose Solution with Electrolytes and B-Complex Vitamins',
                    'form'        => 'Injectable',
                    'size'        => '250, 500 and 1000 mL vials',
                    'per_unit'    => '100mL',
                    'composition' => [
                        'Pure anhydrous glucose'                    => '10 g',
                        'Thiamine hydrochloride (Vitamin B1)'       => '0.05 g',
                        'Riboflavin phosphate (Vitamin B2)'         => '0.015 g',
                        'Pyridoxine hydrochloride (Vitamin B6)'     => '0.004 g',
                        'Nicotinamide'                              => '0.10 g',
                        'Sodium chloride'                           => '0.70 g',
                        'Potassium chloride'                        => '0.04 g',
                        'Calcium chloride hexahydrate'              => '0.024 g',
                        'Magnesium chloride hexahydrate'            => '0.01 g',
                        'Excipients'                                => 'q.s.',
                    ],
                ],
                'attributes' => [
                    'indications'    => 'Immediate energy supply. Dehydration, cachexia, hypovitaminosis, training in racehorses, severe diarrhea, surgical interventions, puerperal toxicosis.',
                    'target_animals' => 'Horses, Cattle, Calves, Sheep, Cats, Dogs',
                    'administration' => 'Slow intravenous, subcutaneous, or intraperitoneal',
                    'dosage' => [
                        'Adult Horses and Cattle' => '500 to 1000 mL daily for 1 to 7 days',
                        'Calves and Sheep'        => '250 to 500 mL daily for 1 to 7 days',
                        'Cats and Dogs up to 10kg'=> '20 to 40 mL IV or 80 mL SC/IP',
                        'Dogs over 15kg'          => '150 mL by any indicated route',
                    ],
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
