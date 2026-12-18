<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use App\Models\Banner;
use App\Models\Coupon;
use App\Models\Review;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Order;
use App\Models\OrderItem;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin & Customer Users
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@ranveli.in'],
            [
                'name' => 'RANVELI Atelier Admin',
                'mobile' => '+91 98765 43210',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_blocked' => false
            ]
        );

        Admin::firstOrCreate(
            ['user_id' => $adminUser->id],
            [
                'role_title' => 'Chief Curator & Atelier Director',
                'permissions' => ['all' => true]
            ]
        );

        $customerUser = User::firstOrCreate(
            ['email' => 'priya.sharma@example.com'],
            [
                'name' => 'Priya Sharma',
                'mobile' => '+91 98111 22334',
                'password' => Hash::make('password123'),
                'role' => 'customer',
                'is_blocked' => false
            ]
        );

        // 2. Settings
        $settings = [
            'brandName' => 'RANVELI',
            'tagline' => 'Haute Couture & Artisanal Indian Luxury',
            'supportEmail' => 'concierge@ranveli.in',
            'supportPhone' => '+91 98765 43210',
            'currency' => 'INR',
            'currencySymbol' => '₹',
            'gstRate' => '5',
            'freeShippingThreshold' => '999',
            'defaultShippingFee' => '150',
            'announcementText' => '✨ The Festive Edit is Live! Complimentary Luxury Box & Free Shipping over ₹999 | Use Code FESTIVE20 for 20% Off'
        ];

        foreach ($settings as $key => $val) {
            Setting::updateOrCreate(['key' => $key], ['value' => $val]);
        }

        // 3. Categories
        $categoriesData = [
            [
                'name' => 'Kurtas',
                'slug' => 'kurtas',
                'description' => 'Artisanal everyday & festive straight, A-line and flared kurtas crafted in breathable luxury fabrics.',
                'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=800&q=80',
                'banner_image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=1600&q=80',
                'subcategories' => ['Straight Kurtas', 'A-Line Kurtas', 'Anarkali Kurtas', 'Short Kurtas'],
                'sort_order' => 1
            ],
            [
                'name' => 'Kurta Sets',
                'slug' => 'kurta-sets',
                'description' => 'Coordinated kurta and bottom ensembles paired with luxurious dupattas in handwoven textiles.',
                'image' => 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=800&q=80',
                'banner_image' => 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=1600&q=80',
                'subcategories' => ['Kurta & Palazzo Sets', 'Kurta & Pant Sets', 'Kurta & Sharara Sets'],
                'sort_order' => 2
            ],
            [
                'name' => 'Suit Sets',
                'slug' => 'suit-sets',
                'description' => 'Opulent festive & wedding suit sets adorned with zardozi, gota patti, and antique zari work.',
                'image' => 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=800&q=80',
                'banner_image' => 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=1600&q=80',
                'subcategories' => ['Anarkali Suits', 'Sharara Suits', 'Gharara Sets', 'Straight Silk Suits'],
                'sort_order' => 3
            ],
            [
                'name' => 'Dresses',
                'slug' => 'dresses',
                'description' => 'Contemporary fusion silhouettes blending Indian heritage prints with modern western aesthetics.',
                'image' => 'https://images.unsplash.com/photo-1596783049514-41e974e79607?auto=format&fit=crop&w=800&q=80',
                'banner_image' => 'https://images.unsplash.com/photo-1596783049514-41e974e79607?auto=format&fit=crop&w=1600&q=80',
                'subcategories' => ['Maxi Dresses', 'Tiered Dresses', 'Occasion Gowns'],
                'sort_order' => 4
            ],
            [
                'name' => 'Sarees',
                'slug' => 'sarees',
                'description' => 'Heirloom six yards of elegance: Banarasi katan silk, Chanderi tissue, Kanjeevaram and organza.',
                'image' => 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=800&q=80',
                'banner_image' => 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=1600&q=80',
                'subcategories' => ['Banarasi Sarees', 'Organza Sarees', 'Chanderi Sarees', 'Tissue Silk Sarees'],
                'sort_order' => 5
            ],
            [
                'name' => 'Jewellery',
                'slug' => 'jewellery',
                'description' => 'Royal kundan, meenakari, uncut polki, and temple jewellery designed to crown your festive look.',
                'image' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80',
                'banner_image' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=1600&q=80',
                'subcategories' => ['Necklace Sets', 'Jhumkas & Chaandbalis', 'Maang Tikka', 'Chokers'],
                'sort_order' => 6
            ]
        ];

        $categories = [];
        foreach ($categoriesData as $c) {
            $categories[$c['slug']] = Category::updateOrCreate(['slug' => $c['slug']], $c);
        }

        // 4. Collections
        $collectionsData = [
            [
                'name' => 'The Festive Edit',
                'slug' => 'the-festive-edit',
                'tagline' => 'Royal Chanderi, Zardozi & Banarasi Brocades',
                'description' => 'An ode to Indian celebrations with deep jewel tones, real metallic zari weaves, and hand-embroidered silhouettes.',
                'banner_image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=1600&q=80',
                'status' => 'active'
            ],
            [
                'name' => 'Vasant Bloom',
                'slug' => 'vasant-bloom',
                'tagline' => 'Whispers of Spring in Chanderi & Organza',
                'description' => 'Pastel peaches, blush pinks, and fresh sage greens adorned with delicate floral thread embroidery.',
                'banner_image' => 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=1600&q=80',
                'status' => 'active'
            ],
            [
                'name' => 'Wedding Capsule',
                'slug' => 'wedding-capsule',
                'tagline' => 'Bridal Opulence & Trousseau Essentials',
                'description' => 'Heirloom anarkali gowns, ghararas, and bridal sarees handcrafted with authentic zardozi embroidery.',
                'banner_image' => 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=1600&q=80',
                'status' => 'active'
            ],
            [
                'name' => 'Royal Velvet',
                'slug' => 'royal-velvet',
                'tagline' => 'Midnight Velvets & Antique Zari',
                'description' => 'Sumptuous micro-velvet kurtas and ensembles for winter weddings and regal evening celebrations.',
                'banner_image' => 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=1600&q=80',
                'status' => 'active'
            ]
        ];

        $collections = [];
        foreach ($collectionsData as $col) {
            $collections[$col['slug']] = Collection::updateOrCreate(['slug' => $col['slug']], $col);
        }

        // 5. Banners
        $bannersData = [
            [
                'title' => 'THE FESTIVE EDIT 2026',
                'subtitle' => 'Royal Chanderi silks, handwoven Banarasi zari, and regal jewel silhouettes.',
                'cta_text' => 'EXPLORE THE EDIT',
                'cta_link' => '/collection/the-festive-edit',
                'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=1920&q=80',
                'badge' => 'NEW COUTURE LAUNCH',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'title' => 'THE WEDDING TROUSSEAU',
                'subtitle' => 'Exquisite bridal anarkalis, pure katan sarees, and statement heirloom jewels.',
                'cta_text' => 'DISCOVER WEDDING WEAR',
                'cta_link' => '/collection/wedding-capsule',
                'image' => 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=1920&q=80',
                'badge' => 'LUXURY BRIDAL',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'title' => 'SPRING CHANDERI SOIRÉE',
                'subtitle' => 'Breezy silhouettes in blush pinks, mint organzas, and handcrafted block prints.',
                'cta_text' => 'SHOP VASANT BLOOM',
                'cta_link' => '/collection/vasant-bloom',
                'image' => 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=1920&q=80',
                'badge' => 'EVERYDAY ELEGANCE',
                'is_active' => true,
                'sort_order' => 3
            ]
        ];

        foreach ($bannersData as $b) {
            Banner::updateOrCreate(['title' => $b['title']], $b);
        }

        // 6. Coupons
        $couponsData = [
            [
                'code' => 'FESTIVE20',
                'discount_type' => 'percentage',
                'discount_value' => 20,
                'min_order_value' => 1999,
                'max_discount' => 1000,
                'description' => 'Flat 20% off on all Festive Edit couture above ₹1,999',
                'is_active' => true
            ],
            [
                'code' => 'WELCOME10',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'min_order_value' => 999,
                'max_discount' => 500,
                'description' => 'Welcome gift: 10% off on your inaugural RANVELI order',
                'is_active' => true
            ],
            [
                'code' => 'ROYAL500',
                'discount_type' => 'fixed',
                'discount_value' => 500,
                'min_order_value' => 3999,
                'max_discount' => 500,
                'description' => 'Flat ₹500 off on luxury ensembles above ₹3,999',
                'is_active' => true
            ],
            [
                'code' => 'FREESHIP',
                'discount_type' => 'free_shipping',
                'discount_value' => 150,
                'min_order_value' => 499,
                'max_discount' => 150,
                'description' => 'Complimentary premium white-glove shipping on any order',
                'is_active' => true
            ]
        ];

        foreach ($couponsData as $c) {
            Coupon::updateOrCreate(['code' => $c['code']], $c);
        }

        // 7. Products Catalog
        $productsSeed = [
            [
                'name' => 'Gulabi Rose Gold Chanderi A-Line Kurta',
                'slug' => 'gulabi-rose-gold-chanderi-a-line-kurta',
                'sku' => 'RV-KRT-001',
                'cat' => 'kurtas',
                'col' => 'the-festive-edit',
                'mrp' => 4299,
                'selling_price' => 2999,
                'discount' => 30,
                'rating' => 4.9,
                'reviews_count' => 18,
                'fabric' => 'Pure Chanderi Silk with Cotton Silk Lining',
                'pattern' => 'Handwoven Zari Motif & Zardozi Yoke',
                'fit' => 'Flattering A-Line Silhouette',
                'occasion' => 'Diwali Soirée, Sangeet & Festive Poojas',
                'care' => 'Dry Clean Only. Steam iron on reverse.',
                'highlights' => ['Woven with real golden tissue threads', 'Deep side slits for effortless drape', 'Includes tonal modal lining'],
                'stock' => 24,
                'is_new_arrival' => true,
                'is_trending' => true,
                'is_bestseller' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=900&q=80'
                ]
            ],
            [
                'name' => 'Emerald Green Regal Velvet Flared Kurta',
                'slug' => 'emerald-green-regal-velvet-flared-kurta',
                'sku' => 'RV-KRT-002',
                'cat' => 'kurtas',
                'col' => 'royal-velvet',
                'mrp' => 5999,
                'selling_price' => 4499,
                'discount' => 25,
                'rating' => 5.0,
                'reviews_count' => 24,
                'fabric' => 'Micro-Velvet with Antique Gold Gota',
                'pattern' => 'Intricate Marodi & Dabka Hand Embroidery',
                'fit' => 'Flared Kalidar Anarkali Cut',
                'occasion' => 'Winter Weddings, Reception & Grand Festivities',
                'care' => 'Specialist Dry Clean Only. Store wrapped in muslin.',
                'highlights' => ['Lustrous plush velvet that catches the light', 'Full statement sleeves with detailed cuffs', 'Comfortable satin lining'],
                'stock' => 15,
                'is_new_arrival' => true,
                'is_trending' => true,
                'is_bestseller' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=900&q=80'
                ]
            ],
            [
                'name' => 'Noor Ivory Hand-Embroidered Organza Kurta Set',
                'slug' => 'noor-ivory-hand-embroidered-organza-kurta-set',
                'sku' => 'RV-SET-001',
                'cat' => 'kurta-sets',
                'col' => 'vasant-bloom',
                'mrp' => 8499,
                'selling_price' => 6499,
                'discount' => 24,
                'rating' => 4.8,
                'reviews_count' => 31,
                'fabric' => 'Tissue Organza with Pure Silk Chanderi Pants',
                'pattern' => 'Resham Threadwork & Mukaish Highlights',
                'fit' => 'Straight Cut Kurta with Cigarette Pants & Scalloped Dupatta',
                'occasion' => 'Mehendi, Haldi & Intimate Day Weddings',
                'care' => 'Dry Clean Only.',
                'highlights' => ['3-piece ensemble: Kurta, Slim Pants & Dupatta', 'Hand-cut scalloped borders on organza drape', 'Pearl button detailing at neckline'],
                'stock' => 12,
                'is_new_arrival' => false,
                'is_trending' => true,
                'is_bestseller' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1596783049514-41e974e79607?auto=format&fit=crop&w=900&q=80'
                ]
            ],
            [
                'name' => 'Rani Pink Zardozi Pure Silk Anarkali Suit Set',
                'slug' => 'rani-pink-zardozi-pure-silk-anarkali-suit-set',
                'sku' => 'RV-SUT-001',
                'cat' => 'suit-sets',
                'col' => 'wedding-capsule',
                'mrp' => 14999,
                'selling_price' => 11999,
                'discount' => 20,
                'rating' => 5.0,
                'reviews_count' => 14,
                'fabric' => 'Raw Silk Kurta, Shantoon Bottom, Pure Organza Dupatta',
                'pattern' => 'Mastercraft Zardozi, Cutdana & Sequins Work',
                'fit' => 'Full Volume 32-Kali Flare with Tailored Bodice',
                'occasion' => 'Bridal Trousseau, Sister of the Bride, Grand Reception',
                'care' => 'Strictly Specialist Dry Clean Only.',
                'highlights' => ['32 hand-stitched kalis creating dramatic spin volume', 'Heavy embellished border on 2.7m organza dupatta', 'Handcrafted fabric tassels at back closure'],
                'stock' => 8,
                'is_new_arrival' => false,
                'is_trending' => true,
                'is_bestseller' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=900&q=80'
                ]
            ],
            [
                'name' => 'Kashi Banarasi Katan Silk Saree in Royal Crimson',
                'slug' => 'kashi-banarasi-katan-silk-saree-in-royal-crimson',
                'sku' => 'RV-SAR-001',
                'cat' => 'sarees',
                'col' => 'the-festive-edit',
                'mrp' => 18999,
                'selling_price' => 14999,
                'discount' => 21,
                'rating' => 4.9,
                'reviews_count' => 27,
                'fabric' => '100% Certified Pure Katan Silk with Silk Mark',
                'pattern' => 'Kadwa Weave Antique Gold & Silver (Ganga Jamuna) Zari',
                'fit' => 'Classic 6.3m Saree with Unstitched Blouse Piece',
                'occasion' => 'Weddings, Karwa Chauth & Heritage Celebrations',
                'care' => 'Dry Clean Only. Preserve in pure cotton bag.',
                'highlights' => ['Authentic Varanasi handloom certified', 'Heavy ornamental pallu with peacock & paisley jaal', 'Includes matching brocade blouse fabric'],
                'stock' => 6,
                'is_new_arrival' => true,
                'is_trending' => false,
                'is_bestseller' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=900&q=80'
                ]
            ],
            [
                'name' => 'Sitara Jadau Kundan & Freshwater Pearl Choker Set',
                'slug' => 'sitara-jadau-kundan-freshwater-pearl-choker-set',
                'sku' => 'RV-JWL-001',
                'cat' => 'jewellery',
                'col' => 'the-festive-edit',
                'mrp' => 6999,
                'selling_price' => 4999,
                'discount' => 29,
                'rating' => 5.0,
                'reviews_count' => 19,
                'fabric' => '22K Gold Micro-Plated Brass Alloy',
                'pattern' => 'Bikaner Meenakari Enamelling on Reverse with Uncut Kundan',
                'fit' => 'Adjustable Dori Choker with Matching Drop Earrings',
                'occasion' => 'Weddings, Engagements & Royal Festive Dressing',
                'care' => 'Keep away from moisture & perfumes. Store in airtight box.',
                'highlights' => ['Grade-A natural emerald drop beads and real pearls', 'Traditional green-and-white meenakari back-detailing', 'Includes pair of matching heavy earrings'],
                'stock' => 10,
                'is_new_arrival' => true,
                'is_trending' => true,
                'is_bestseller' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=900&q=80'
                ]
            ],
            [
                'name' => 'Miraya Pastel Sage Tiered Indo-Western Gown Dress',
                'slug' => 'miraya-pastel-sage-tiered-indo-western-gown-dress',
                'sku' => 'RV-DRS-001',
                'cat' => 'dresses',
                'col' => 'vasant-bloom',
                'mrp' => 6499,
                'selling_price' => 4799,
                'discount' => 26,
                'rating' => 4.7,
                'reviews_count' => 12,
                'fabric' => 'Airy Georgette with Butter-Crepe Inner Lining',
                'pattern' => 'Delicate Thread Embroidery with Pearl Waist Belt',
                'fit' => 'Tiered Flared Maxi Dress with Concealed Side Zip',
                'occasion' => 'Destination Sangeet, Cocktail Evenings & Garden Parties',
                'care' => 'Gentle Hand Wash or Dry Clean.',
                'highlights' => ['Detachable pearl-encrusted fabric belt', 'Flowy breathable tiers for fluid movement', 'Comfortable breathable inner slip included'],
                'stock' => 18,
                'is_new_arrival' => true,
                'is_trending' => false,
                'is_bestseller' => false,
                'images' => [
                    'https://images.unsplash.com/photo-1596783049514-41e974e79607?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=900&q=80'
                ]
            ],
            [
                'name' => 'Zubeida Mustard Georgette Sharara Suit Set',
                'slug' => 'zubeida-mustard-georgette-sharara-suit-set',
                'sku' => 'RV-SUT-002',
                'cat' => 'suit-sets',
                'col' => 'the-festive-edit',
                'mrp' => 9999,
                'selling_price' => 7499,
                'discount' => 25,
                'rating' => 4.9,
                'reviews_count' => 22,
                'fabric' => 'Heavy Faux Georgette with Shantoon Inner',
                'pattern' => 'Lucknowi Chikankari Embroidery with Foil Mirror Work',
                'fit' => 'Peplum Style Short Kurta with Wide-Flared Tiered Sharara',
                'occasion' => 'Haldi Functions, Diwali Celebrations & Family Weddings',
                'care' => 'Dry Clean Only.',
                'highlights' => ['Vibrant Haldi-ready sunshine mustard hue', 'High flare tiered sharara with comfortable elastic waistband', 'Chiffon dupatta with four-side lace borders'],
                'stock' => 14,
                'is_new_arrival' => false,
                'is_trending' => true,
                'is_bestseller' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=900&q=80',
                    'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=900&q=80'
                ]
            ]
        ];

        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];

        foreach ($productsSeed as $p) {
            $catId = $categories[$p['cat']]->id ?? null;
            $colId = isset($p['col']) && isset($collections[$p['col']]) ? $collections[$p['col']]->id : null;

            $product = Product::updateOrCreate(
                ['sku' => $p['sku']],
                [
                    'name' => $p['name'],
                    'slug' => $p['slug'],
                    'category_id' => $catId,
                    'collection_id' => $colId,
                    'description' => "Crafted with passion in RANVELI ateliers, {$p['name']} represents the pinnacle of luxury Indian couture.",
                    'mrp' => $p['mrp'],
                    'selling_price' => $p['selling_price'],
                    'discount' => $p['discount'],
                    'rating' => $p['rating'],
                    'reviews_count' => $p['reviews_count'],
                    'fabric' => $p['fabric'],
                    'pattern' => $p['pattern'],
                    'fit' => $p['fit'],
                    'occasion' => $p['occasion'],
                    'care_instructions' => $p['care'],
                    'highlights' => $p['highlights'],
                    'stock' => $p['stock'],
                    'hsn_code' => '6204',
                    'gst_rate' => 5.0,
                    'is_new_arrival' => $p['is_new_arrival'],
                    'is_trending' => $p['is_trending'],
                    'is_bestseller' => $p['is_bestseller'],
                    'is_active' => true
                ]
            );

            // Images
            foreach ($p['images'] as $idx => $imgUrl) {
                ProductImage::firstOrCreate(
                    ['product_id' => $product->id, 'url' => $imgUrl],
                    [
                        'alt_text' => $product->name,
                        'is_primary' => $idx === 0,
                        'is_hover' => $idx === 1,
                        'sort_order' => $idx
                    ]
                );
            }

            // Variants (Sizes)
            foreach ($sizes as $sz) {
                ProductVariant::firstOrCreate(
                    ['product_id' => $product->id, 'sku' => "{$product->sku}-{$sz}"],
                    [
                        'size' => $sz,
                        'color' => 'Royal Classic',
                        'price' => $product->selling_price,
                        'stock' => rand(3, 8)
                    ]
                );
            }

            // Sample Review
            Review::firstOrCreate(
                ['product_id' => $product->id, 'user_email' => 'priya.sharma@example.com'],
                [
                    'user_name' => 'Priya Sharma',
                    'rating' => 5,
                    'title' => 'Breathtaking quality and fabric!',
                    'comment' => 'The fabric feels so luxurious and the zari finish is top-notch. Received endless compliments at the wedding!',
                    'is_verified_purchase' => true,
                    'status' => 'approved'
                ]
            );
        }

        // 8. Blogs
        $blogsData = [
            [
                'title' => 'The Timeless Allure of Pure Katan Silk Sarees',
                'slug' => 'the-timeless-allure-of-pure-katan-silk-sarees',
                'excerpt' => 'Exploring the rich centuries-old weaving legacy of Varanasi and how each warp and weft defines royal Indian couture.',
                'content' => 'Varanasi has been the heart of handloom excellence for over five hundred years. In this editorial, we dive into the artisanal history...',
                'cover_image' => 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=1200&q=80',
                'author' => 'Aarohi Sen',
                'category' => 'Couture Chronicles',
                'read_time' => '5 min read'
            ],
            [
                'title' => 'Festive Colour Forecast: Jewels & Muted Earths',
                'slug' => 'festive-colour-forecast-jewels-and-muted-earths',
                'excerpt' => 'From deep peacock teals to regal wine and antique golds, here are the palette inspirations dominating this season.',
                'content' => 'Colours in Indian fashion tell stories of celebration, seasons, and heritage. As the festivities arrive...',
                'cover_image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=1200&q=80',
                'author' => 'Meera Kapoor',
                'category' => 'Style Guide',
                'read_time' => '4 min read'
            ]
        ];

        foreach ($blogsData as $blg) {
            Blog::updateOrCreate(['slug' => $blg['slug']], $blg);
        }

        // 9. CMS Pages
        $pagesData = [
            [
                'slug' => 'about-us',
                'title' => 'About RANVELI',
                'content' => '<h2>The Atelier Story</h2><p>Born out of an uncompromising reverence for Indian craftsmanship, <strong>RANVELI</strong> celebrates traditional textiles through a modern sartorial lens...</p>'
            ],
            [
                'slug' => 'shipping-policy',
                'title' => 'Shipping & Delivery Policy',
                'content' => '<h2>Complimentary White Glove Delivery</h2><p>All orders above ₹999 qualify for complimentary insured domestic shipping across India with premium courier partners...</p>'
            ],
            [
                'slug' => 'returns-exchanges',
                'title' => 'Returns & Exchanges',
                'content' => '<h2>Hassle-Free 7-Day Doorstep Returns</h2><p>We take immense pride in every creation. If you are not delighted with your purchase, initiate an easy return within 7 days of delivery...</p>'
            ],
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy',
                'content' => '<h2>Your Privacy Matters</h2><p>At RANVELI, we treat your personal data with the highest standard of confidential care and encrypted security...</p>'
            ],
            [
                'slug' => 'terms-conditions',
                'title' => 'Terms & Conditions',
                'content' => '<h2>Terms of Atelier Service</h2><p>Welcome to www.ranveli.in. By browsing or purchasing from our platform, you agree to our terms and conditions...</p>'
            ]
        ];

        foreach ($pagesData as $pg) {
            Page::updateOrCreate(['slug' => $pg['slug']], $pg);
        }

        // 10. Sample Order for Admin testing
        $firstProd = Product::first();
        if ($firstProd) {
            $order = Order::firstOrCreate(
                ['order_number' => 'RV-20261101-0089'],
                [
                    'user_id' => $customerUser->id,
                    'customer_name' => 'Priya Sharma',
                    'customer_email' => 'priya.sharma@example.com',
                    'customer_mobile' => '+91 98111 22334',
                    'shipping_address' => [
                        'fullName' => 'Priya Sharma',
                        'mobile' => '+91 98111 22334',
                        'email' => 'priya.sharma@example.com',
                        'addressLine1' => 'Flat 402, Royal Palms, Golf Course Road',
                        'city' => 'Gurugram',
                        'state' => 'Haryana',
                        'pincode' => '122002'
                    ],
                    'subtotal' => $firstProd->selling_price,
                    'discount_amount' => 0,
                    'shipping_fee' => 0,
                    'tax_amount' => round($firstProd->selling_price * 0.05, 2),
                    'total_amount' => round($firstProd->selling_price * 1.05, 2),
                    'payment_method' => 'UPI',
                    'payment_status' => 'Paid',
                    'order_status' => 'Confirmed',
                    'tracking_number' => 'BLUEDART-889123441',
                    'courier_name' => 'Blue Dart Express',
                    'estimated_delivery' => now()->addDays(4)->toDateString(),
                    'status_history' => [
                        ['status' => 'Confirmed', 'timestamp' => now()->subHours(2)->toISOString(), 'note' => 'Payment verified via Razorpay UPI']
                    ]
                ]
            );

            OrderItem::firstOrCreate(
                ['order_id' => $order->id, 'product_id' => $firstProd->id],
                [
                    'product_name' => $firstProd->name,
                    'product_slug' => $firstProd->slug,
                    'image' => $firstProd->images()->first()->url ?? '',
                    'size' => 'M',
                    'color' => 'Royal Classic',
                    'quantity' => 1,
                    'unit_price' => $firstProd->selling_price,
                    'total_price' => $firstProd->selling_price
                ]
            );
        }
    }
}
