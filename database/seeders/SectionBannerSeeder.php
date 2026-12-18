<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SectionBanner;

class SectionBannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            // 1. New Arrivals - 1 Image (Full Width)
            [
                'section_key' => 'new_arrivals',
                'slot_number' => 1,
                'title' => 'New Arrivals Banner (Full Width)',
                'subtitle' => null,
                'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=1600&q=80',
                'link' => '/shop?filter=new_arrivals',
                'is_active' => true,
            ],

            // 2. Featured Couture Pieces - 2 Images (Col-6, Col-6)
            [
                'section_key' => 'featured_pieces',
                'slot_number' => 1,
                'title' => 'Featured Couture Banner (Left - Col 6)',
                'subtitle' => null,
                'image' => 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=1000&q=80',
                'link' => '/shop?filter=featured',
                'is_active' => true,
            ],
            [
                'section_key' => 'featured_pieces',
                'slot_number' => 2,
                'title' => 'Featured Couture Banner (Right - Col 6)',
                'subtitle' => null,
                'image' => 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?auto=format&fit=crop&w=1000&q=80',
                'link' => '/shop?filter=featured',
                'is_active' => true,
            ],

            // 3. Shop By Occasion - 1 Image (Full Width)
            [
                'section_key' => 'occasion',
                'slot_number' => 1,
                'title' => 'Shop By Occasion Banner (Full Width - Col 12)',
                'subtitle' => null,
                'image' => 'https://images.unsplash.com/photo-1583391733975-087dd70062bc?auto=format&fit=crop&w=1600&q=80',
                'link' => '/shop?category=sarees',
                'is_active' => true,
            ],

            // 4. Shop By Occasion - 4 Milestone Cards Grid
            [
                'section_key' => 'occasion_cards',
                'slot_number' => 1,
                'title' => 'Weddings & Sangeet',
                'subtitle' => 'Heirloom anarkalis, pure katan silks & zardozi suits',
                'image' => 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=800&q=80',
                'link' => '/shop?occasion=Wedding+%2F+Bridal',
                'is_active' => true,
            ],
            [
                'section_key' => 'occasion_cards',
                'slot_number' => 2,
                'title' => 'Festive Celebrations',
                'subtitle' => 'Radiant Chanderi, gota patti & vibrant jewel tones',
                'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=800&q=80',
                'link' => '/shop?occasion=Festive',
                'is_active' => true,
            ],
            [
                'section_key' => 'occasion_cards',
                'slot_number' => 3,
                'title' => 'Contemporary Luxury',
                'subtitle' => 'Airy fusion dresses, tiered maxis & peplum silhouettes',
                'image' => 'https://images.unsplash.com/photo-1566737236500-c8ac43014a67?auto=format&fit=crop&w=800&q=80',
                'link' => '/category/dresses',
                'is_active' => true,
            ],
            [
                'section_key' => 'occasion_cards',
                'slot_number' => 4,
                'title' => 'Everyday Royale',
                'subtitle' => 'Hand-block printed cotton mulmul & tailored trousers',
                'image' => 'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=800&q=80',
                'link' => '/shop?occasion=Casual+Luxury',
                'is_active' => true,
            ],

            // 5. Trending Bestsellers - 3 Images (Col-4, Col-4, Col-4)
            [
                'section_key' => 'bestsellers',
                'slot_number' => 1,
                'title' => 'Trending Bestseller Banner 1 (Col 4)',
                'subtitle' => null,
                'image' => 'https://images.unsplash.com/photo-1596704017254-9b121068fb31?auto=format&fit=crop&w=800&q=80',
                'link' => '/shop?sort=bestseller',
                'is_active' => true,
            ],
            [
                'section_key' => 'bestsellers',
                'slot_number' => 2,
                'title' => 'Trending Bestseller Banner 2 (Col 4)',
                'subtitle' => null,
                'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=80',
                'link' => '/shop?sort=bestseller',
                'is_active' => true,
            ],
            [
                'section_key' => 'bestsellers',
                'slot_number' => 3,
                'title' => 'Trending Bestseller Banner 3 (Col 4)',
                'subtitle' => null,
                'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=800&q=80',
                'link' => '/shop?sort=bestseller',
                'is_active' => true,
            ],
        ];

        foreach ($banners as $b) {
            SectionBanner::updateOrCreate(
                [
                    'section_key' => $b['section_key'],
                    'slot_number' => $b['slot_number'],
                ],
                $b
            );
        }
    }
}
