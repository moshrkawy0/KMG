<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MicrocareProductSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::create([
            'name_en'        => 'Microcare Formulations',
            'name_ar'        => 'ميكروكير فورميولايشنز',
            'slug'           => Str::slug('Microcare Formulations'),
            'description_en' => 'Manufacturers of Animal Healthcare Specialities by MKG Vet - Dubai, UAE.',
            'description_ar' => 'شركة ميكروكير متخصصة في تصنيع مستحضرات الرعاية الصحية للحيوانات.',
            'main_image'     => 'products/main/microcare-logo.jpg',
            'is_active'      => true,
            'sort_order'     => 1,
        ]);

        $items = [
            [
                'sku'          => 'MKG-JOINTER-PRO',
                'name_en'      => 'Jointer Pro',
                'model_number' => 'JOINTER-PRO-1KG',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/jointer-pro.jpg',
                'sort_order'   => 1,
                'specifications' => [
                    'size'        => '1 kg',
                    'form'        => 'Powder',
                    'per_unit'    => '100gm',
                    'composition' => [
                        'Collagen'                  => '10000gm',
                        'Glucosamine HCl'           => '7200gm',
                        'Chondroitin sulphate'      => '4750gm',
                        'Methyl sulfonyl methane'   => '20000gm',
                        'Ginger oil'                => '500gm',
                        'Hyaluronic acid'           => '250gm',
                        'Excipients'                => 'Qs',
                    ],
                ],
                'attributes' => [
                    'use'    => 'Improves Joint Health in Camels',
                    'target' => 'Horses & Camels',
                ],
            ],
            [
                'sku'          => 'MKG-MUSCLE-FREE',
                'name_en'      => 'Muscle Free',
                'model_number' => 'MUSCLE-FREE-25GM',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/muscle-free.jpg',
                'sort_order'   => 2,
                'specifications' => [
                    'size'        => '25 gm',
                    'form'        => 'Powder',
                    'per_unit'    => '25gm',
                    'composition' => [
                        'Alpha lipoic acid'   => '1300gm',
                        'Vitamin B1'          => '550gm',
                        'D-Pantothenic acid'  => '550gm',
                        'Vitamin B2'          => '50gm',
                        'Naicinamide'         => '40gm',
                        'Vitamin B12'         => '150mcg',
                        'Excipients'          => 'Qs',
                    ],
                ],
                'attributes' => [
                    'use'    => 'Stress Reducer & Performance Enhancer',
                    'target' => 'Camels',
                ],
            ],
            [
                'sku'          => 'MKG-JOINTER',
                'name_en'      => 'Jointer',
                'model_number' => 'JOINTER-50GM',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/jointer.jpg',
                'sort_order'   => 3,
                'specifications' => [
                    'size'        => '50 gm',
                    'form'        => 'Powder',
                    'per_unit'    => '25gm',
                    'composition' => [
                        'Collagen'                => '5000gm',
                        'Glucosamine HCl'         => '3600gm',
                        'Chondroitin sulphate'    => '2375gm',
                        'Methyl sulfonyl methane' => '10000gm',
                        'Ginger oil'              => '250gm',
                        'Excipients'              => 'Qs',
                    ],
                ],
                'attributes' => [
                    'use'    => 'Improves Joint Health in Camels',
                    'target' => 'Camels',
                ],
            ],
            [
                'sku'          => 'MKG-NEUTRAWIN',
                'name_en'      => 'Neutrawin',
                'model_number' => 'NEUTRAWIN-1L',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/neutrawin.jpg',
                'sort_order'   => 4,
                'specifications' => [
                    'size'        => '1 L',
                    'form'        => 'Liquid',
                    'per_unit'    => '1000ml',
                    'composition' => [
                        'Sodium acid citrate' => '282.3gm',
                        'Excipients'          => 'Qs',
                    ],
                ],
                'attributes' => [
                    'use'    => 'Diuretic and Urinary Buffer',
                    'target' => 'Camels',
                ],
            ],
            [
                'sku'          => 'MKG-RENIWIN',
                'name_en'      => 'Reniwin',
                'model_number' => 'RENIWIN-1L',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/reniwin.jpg',
                'sort_order'   => 5,
                'specifications' => [
                    'size'        => '1 L',
                    'form'        => 'Liquid',
                    'per_unit'    => '100ml',
                    'composition' => [
                        'Sodium hydrogen carbonate' => '1.5gm',
                        'Ammonium chloride'         => '1gm',
                        'Sodium citrate'            => '1gm',
                        'Sodium chloride'           => '1gm',
                        'Dandelion'                 => '2000mg',
                        'Zinger'                    => '1000mg',
                        'Potassium chloride'        => 'Qs',
                        'Excipients'                => 'Qs',
                    ],
                ],
                'attributes' => [
                    'use'    => 'Herbal Kidney Tonik',
                    'target' => 'Horses & Camels',
                ],
            ],
            [
                'sku'          => 'MKG-LIVO',
                'name_en'      => 'Livo',
                'model_number' => 'LIVO-1L',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/livo.jpg',
                'sort_order'   => 6,
                'specifications' => [
                    'size'        => '1 L',
                    'form'        => 'Liquid',
                    'per_unit'    => '1000ml',
                    'composition' => [
                        'Eclibta alba'               => '10000mg',
                        'Ocimum sanctum'             => '20000mg',
                        'Phyllanthus emblica'        => '10000mg',
                        'Andrographis paniculata'    => '10000mg',
                        'Tinospora cordifolia'       => '10000mg',
                        'Excipients'                 => 'Qs',
                    ],
                ],
                'attributes' => [
                    'use'    => 'Herbal Liver Tonic',
                    'target' => 'Horses',
                ],
            ],
            [
                'sku'          => 'MKG-HEPA-LIVO',
                'name_en'      => 'Hepa Livo',
                'model_number' => 'HEPA-LIVO-1L',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/hepa-livo.jpg',
                'sort_order'   => 7,
                'specifications' => [
                    'size'        => '1 L',
                    'form'        => 'Liquid',
                    'per_unit'    => '1000ml',
                    'composition' => [
                        'Betaine anhydrous'              => '60000mg',
                        'Choline chloride'               => '75000mg',
                        'L-lysine monohydrochloride'     => '15000mg',
                        'Amino acid'                     => '-',
                        'DL-methionine hydroxy analogue' => '-',
                        'Sorbitol (350g/L)'              => '-',
                        'Sodium Chloride (D-glucitol)'   => '300g/l',
                        'Mixture of flavouring compounds'=> '-',
                    ],
                ],
                'attributes' => [
                    'use'    => 'Liver Tonic',
                    'target' => 'Camels',
                ],
            ],
            [
                'sku'          => 'MKG-RUJEST-ANTI-ACID',
                'name_en'      => 'Rujest Anti Acid',
                'model_number' => 'RUJEST-320GM',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/rujest-anti-acid.jpg',
                'sort_order'   => 8,
                'specifications' => [
                    'size'        => '320 gm',
                    'form'        => 'Powder',
                    'per_unit'    => '320gm',
                    'composition' => [
                        'Calcium Carbonate'               => '220gm',
                        'Sodium Propionate'               => '38.55gm',
                        'Alcaline Magnesium Carbonate'    => '20gm',
                        'Sodium Hydrogen Phosphate'       => '10gm',
                        'Gentian Root'                    => '19.3gm',
                        'Cobalt Sulphate'                 => '0.04gm',
                        'Copper Sulphate Anhydroud'       => '0.15gm',
                        'Manganese Sulphate Anhydroud'    => '0.2gm',
                        'Ferrous Sulphate Anhydroud'      => '0.2gm',
                        'Zinc Sulphate Anhydroud'         => '0.01gm',
                        'Excipients'                      => 'Qs',
                    ],
                ],
                'attributes' => [
                    'use'    => 'Anti Acid for Camel',
                    'target' => 'Camels',
                ],
            ],
            [
                'sku'          => 'MKG-MICRO-AMINO-YEAST',
                'name_en'      => 'Micro Amino Yeast',
                'model_number' => 'AMINO-YEAST-1KG',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/micro-amino-yeast.jpg',
                'sort_order'   => 9,
                'specifications' => [
                    'size'        => '1 kg',
                    'form'        => 'Powder',
                    'per_unit'    => '1kg',
                    'composition' => [
                        'Mannan oligosaccharide' => '73.5gm',
                        'Beta Glucan'            => '68.25gm',
                        'D.L.Methianin'          => '25gm',
                        'L.Lysine'               => '25gm',
                        'Calcium Carbonate up to'=> '1kg',
                    ],
                ],
                'attributes' => [
                    'use'    => 'Amino Acid Feed Additive',
                    'target' => 'Camels',
                ],
            ],
            [
                'sku'          => 'MKG-MICROMIX',
                'name_en'      => 'Micromix',
                'model_number' => 'MICROMIX-1KG',
                'price'        => 0.00,
                'in_stock'     => true,
                'image'        => 'products/items/micromix.jpg',
                'sort_order'   => 10,
                'specifications' => [
                    'size'        => '1 kg',
                    'form'        => 'Powder',
                    'per_unit'    => '1kg',
                    'composition' => [
                        'Phosphorus (Monacalcium Phosphate %22)' => '161.36g',
                        'Zinc (Zinc Sulphate %35)'               => '22.7g',
                        'Copper (Copper Sulphate %24)'           => '4.5g',
                        'Manganese (Manganese Sulphate %31.8)'   => '46.12g',
                        'Selenium Yeast (Saccharomyces cerevisiae)' => '13.5mg',
                        'Dicalcium Phosphate Up to'              => '1kg',
                    ],
                ],
                'attributes' => [
                    'use'    => 'Essential Mineral Feed Additive',
                    'target' => 'Camels, Horses & Cattle',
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
