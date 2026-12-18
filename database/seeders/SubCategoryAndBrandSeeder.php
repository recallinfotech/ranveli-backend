<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Brand;
use App\Models\Product;

class SubCategoryAndBrandSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Brands
        $brandsData = [
            [
                'name' => 'RANVELI Atelier',
                'slug' => 'ranveli-atelier',
                'description' => 'Signature in-house couture by RANVELI, featuring handwoven silks and intricate embroidery.',
                'website' => 'https://ranveli.in',
                'is_featured' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Varanasi Silk Guild',
                'slug' => 'varanasi-silk-guild',
                'description' => 'Authentic Varanasi Katan and Organza silks hand-loomed by master weavers.',
                'website' => 'https://varanasiweavers.in',
                'is_featured' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Jaipur Royal Craft',
                'slug' => 'jaipur-royal-craft',
                'description' => 'Heritage hand-block prints, gota patti and Bandhani work from the heart of Rajasthan.',
                'website' => 'https://jaipurcrafts.in',
                'is_featured' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'Chanderi Heritage',
                'slug' => 'chanderi-heritage',
                'description' => 'Lightweight sheer gossamer and gold zari Chanderi ensembles.',
                'website' => 'https://chanderiheritage.in',
                'is_featured' => false,
                'sort_order' => 4
            ],
            [
                'name' => 'Royal Kundan House',
                'slug' => 'royal-kundan-house',
                'description' => 'Handcrafted 22K gold plated Kundan, Meenakari and Jadau jewellery.',
                'website' => 'https://royalkundan.in',
                'is_featured' => true,
                'sort_order' => 5
            ]
        ];

        $brandModels = [];
        foreach ($brandsData as $b) {
            $brandModels[$b['slug']] = Brand::firstOrCreate(['slug' => $b['slug']], $b);
        }

        // 2. Seed SubCategories from Categories
        $categories = Category::all();
        $subCatMap = [];

        foreach ($categories as $cat) {
            $subs = $cat->subcategories ?? [];
            $order = 1;
            foreach ($subs as $subName) {
                $subSlug = Str::slug($subName);
                $subCat = SubCategory::firstOrCreate(
                    ['slug' => $subSlug],
                    [
                        'category_id' => $cat->id,
                        'name' => $subName,
                        'slug' => $subSlug,
                        'description' => "Exquisite collections of {$subName} by RANVELI.",
                        'sort_order' => $order++,
                        'is_active' => true,
                    ]
                );
                $subCatMap[$subSlug] = $subCat;
            }
        }

        // 3. Assign Brands and SubCategories to existing Products
        $products = Product::all();
        $defaultBrand = $brandModels['ranveli-atelier'] ?? Brand::first();

        foreach ($products as $product) {
            $cat = $product->category;
            $assignedSub = null;

            if ($cat) {
                // Find first matching subcategory for this category
                $firstSub = SubCategory::where('category_id', $cat->id)->first();
                if ($firstSub) {
                    $assignedSub = $firstSub->id;
                }
            }

            // Assign brand based on category / style
            $assignedBrand = $defaultBrand ? $defaultBrand->id : null;
            if ($cat && $cat->slug === 'sarees' && isset($brandModels['varanasi-silk-guild'])) {
                $assignedBrand = $brandModels['varanasi-silk-guild']->id;
            } elseif ($cat && $cat->slug === 'jewellery' && isset($brandModels['royal-kundan-house'])) {
                $assignedBrand = $brandModels['royal-kundan-house']->id;
            } elseif ($cat && ($cat->slug === 'kurta-sets' || $cat->slug === 'suit-sets') && isset($brandModels['jaipur-royal-craft'])) {
                $assignedBrand = $brandModels['jaipur-royal-craft']->id;
            }

            $product->update([
                'sub_category_id' => $assignedSub,
                'brand_id' => $assignedBrand,
            ]);
        }
    }
}

