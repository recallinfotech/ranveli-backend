<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Banner;
use App\Models\SectionBanner;
use App\Models\Review;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Setting;

class ProductController extends Controller
{
    public static function resolveImageUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, 'data:')) {
            return $url;
        }
        return url(ltrim($url, '/'));
    }

    public static function formatProduct(Product $product): array
    {
        $images = $product->images->map(function ($img) use ($product) {
            return [
                'id' => (string)$img->id,
                'url' => self::resolveImageUrl($img->url),
                'altText' => $img->alt_text ?? $product->name,
                'isPrimary' => (bool)$img->is_primary,
                'isHover' => (bool)$img->is_hover
            ];
        })->toArray();

        // If no images relation loaded or empty
        if (empty($images)) {
            $images = [
                [
                    'id' => '1',
                    'url' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=800&q=80',
                    'altText' => $product->name,
                    'isPrimary' => true,
                    'isHover' => false
                ]
            ];
        }

        $variants = $product->variants->map(function ($v) {
            return [
                'id' => (string)$v->id,
                'sku' => $v->sku,
                'size' => $v->size,
                'color' => $v->color,
                'colorHex' => $v->color_hex ?? '#800020',
                'image' => self::resolveImageUrl($v->image),
                'price' => (float)$v->price,
                'stock' => (int)$v->stock
            ];
        })->toArray();

        $sizes = collect($variants)->groupBy('size')->map(function ($group, $size) {
            $totalStock = $group->sum('stock');
            return [
                'size' => $size,
                'stock' => (int)$totalStock,
                'isAvailable' => $totalStock > 0
            ];
        })->values()->toArray();

        if (empty($sizes)) {
            $sizes = [
                ['size' => 'S', 'stock' => (int)$product->stock, 'isAvailable' => $product->stock > 0],
                ['size' => 'M', 'stock' => (int)$product->stock, 'isAvailable' => $product->stock > 0],
                ['size' => 'L', 'stock' => (int)$product->stock, 'isAvailable' => $product->stock > 0],
                ['size' => 'XL', 'stock' => (int)$product->stock, 'isAvailable' => $product->stock > 0]
            ];
        }

        $colors = collect($variants)
            ->groupBy(function ($v) {
                $name = strtolower(trim($v['color']));
                if (in_array($name, ['', 'royal classic', 'standard'], true)) {
                    return $name . '|' . strtolower(trim($v['colorHex']));
                }
                return $name;
            })
            ->map(function ($group) use ($images) {
                $first = $group->first();
                $withImg = $group->first(fn($item) => !empty($item['image']));
                return [
                    'name' => $first['color'],
                    'hex' => $first['colorHex'] ?? '#800020',
                    'inStock' => $group->sum('stock') > 0,
                    'image' => $withImg ? $withImg['image'] : ($images[0]['url'] ?? '')
                ];
            })
            ->values()
            ->toArray();

        if (empty($colors)) {
            $colors = [
                [
                    'name' => 'Standard',
                    'hex' => '#800020',
                    'inStock' => $product->stock > 0,
                    'image' => $images[0]['url'] ?? ''
                ]
            ];
        }

        return [
            'id' => (string)$product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'sku' => $product->sku,
            'category' => $product->category ? $product->category->slug : 'kurtas',
            'categoryName' => $product->category ? $product->category->name : 'Kurtas',
            'subCategoryId' => $product->sub_category_id ? (string)$product->sub_category_id : null,
            'subCategorySlug' => $product->subCategory ? $product->subCategory->slug : null,
            'subCategoryName' => $product->subCategory ? $product->subCategory->name : null,
            'brandId' => $product->brand_id ? (string)$product->brand_id : null,
            'brandSlug' => $product->brand ? $product->brand->slug : null,
            'brandName' => $product->brand ? $product->brand->name : null,
            'brandLogo' => self::resolveImageUrl($product->brand ? $product->brand->logo : null),
            'collectionSlug' => $product->collection ? $product->collection->slug : null,
            'collectionName' => $product->collection ? $product->collection->name : null,
            'description' => $product->description ?? '',
            'mrp' => (float)$product->mrp,
            'sellingPrice' => (float)$product->selling_price,
            'discount' => (int)$product->discount,
            'rating' => (float)$product->rating,
            'reviewsCount' => (int)$product->reviews_count,
            'fabric' => $product->fabric ?? 'Pure Chanderi Silk',
            'pattern' => $product->pattern ?? 'Embroidered',
            'fit' => $product->fit ?? 'Regular Fit',
            'occasion' => $product->occasion ?? 'Festive',
            'careInstructions' => $product->care_instructions ?? 'Dry Clean Only',
            'highlights' => $product->highlights ?? [],
            'colors' => $colors,
            'sizes' => $sizes,
            'variants' => $variants,
            'images' => $images,
            'isNewArrival' => (bool)$product->is_new_arrival,
            'isTrending' => (bool)$product->is_trending,
            'isBestseller' => (bool)$product->is_bestseller,
            'isFeatured' => (bool)$product->is_featured,
            'stock' => (int)$product->stock,
            'hsnCode' => $product->hsn_code ?: '6204',
            'gstRate' => $product->gst_rate !== null ? (float)$product->gst_rate : 5.0,
            'taxIncluded' => $product->tax_included !== null ? (bool)$product->tax_included : true
        ];
    }

    public function home()
    {
        $banners = Banner::where('is_active', true)->orderBy('sort_order')->get()->map(function ($b) {
            return [
                'id' => (string)$b->id,
                'title' => $b->title,
                'subtitle' => $b->subtitle,
                'ctaText' => $b->cta_text,
                'ctaLink' => $b->cta_link,
                'image' => self::resolveImageUrl($b->image),
                'mobileImage' => $b->mobile_image ? self::resolveImageUrl($b->mobile_image) : null,
                'mobile_image' => $b->mobile_image ? self::resolveImageUrl($b->mobile_image) : null,
                'badge' => $b->badge,
                'isActive' => (bool)$b->is_active,
                'sortOrder' => (int)$b->sort_order
            ];
        });

        $sectionBanners = SectionBanner::where('is_active', true)
            ->orderBy('section_key')
            ->orderBy('slot_number')
            ->get()
            ->map(function ($sb) {
                return [
                    'id' => (string)$sb->id,
                    'sectionKey' => $sb->section_key,
                    'slotNumber' => (int)$sb->slot_number,
                    'title' => $sb->title,
                    'subtitle' => $sb->subtitle,
                    'image' => self::resolveImageUrl($sb->image),
                    'mobileImage' => $sb->mobile_image ? self::resolveImageUrl($sb->mobile_image) : null,
                    'mobile_image' => $sb->mobile_image ? self::resolveImageUrl($sb->mobile_image) : null,
                    'link' => $sb->link ?: '/shop',
                    'isActive' => (bool)$sb->is_active,
                ];
            });

        $categories = Category::where('is_active', true)->orderBy('sort_order')->get()->map(function ($c) {
            return [
                'id' => (string)$c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'description' => $c->description,
                'image' => self::resolveImageUrl($c->image),
                'bannerImage' => self::resolveImageUrl($c->banner_image),
                'subcategories' => $c->subcategories ?? [],
                'sortOrder' => (int)$c->sort_order,
                'itemCount' => $c->products()->count()
            ];
        });

        $collections = Collection::where('status', 'active')->get()->map(function ($col) {
            return [
                'id' => (string)$col->id,
                'name' => $col->name,
                'slug' => $col->slug,
                'tagline' => $col->tagline,
                'description' => $col->description,
                'bannerImage' => self::resolveImageUrl($col->banner_image),
                'status' => $col->status
            ];
        });

        $products = Product::with(['category', 'subCategory', 'brand', 'collection', 'images', 'variants'])
            ->where('is_active', true)
            ->get();

        $formatted = $products->map(fn($p) => self::formatProduct($p));

        $featured = $formatted->where('isFeatured', true)->values()->take(8);
        if ($featured->isEmpty()) {
            $featured = $formatted->take(8);
        }
        $newArrivals = $formatted->where('isNewArrival', true)->values()->take(8);
        $trending = $formatted->where('isTrending', true)->values()->take(8);
        $bestsellers = $formatted->where('isBestseller', true)->values()->take(8);

        $recentReviews = Review::with('product')
            ->where('status', 'approved')
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($r) {
                return [
                    'id' => (string)$r->id,
                    'productId' => (string)$r->product_id,
                    'userName' => $r->user_name,
                    'userEmail' => $r->user_email,
                    'rating' => (int)$r->rating,
                    'title' => $r->title,
                    'comment' => $r->comment,
                    'isVerifiedPurchase' => (bool)$r->is_verified_purchase,
                    'status' => $r->status,
                    'createdAt' => $r->created_at->toISOString()
                ];
            });

        $blogs = Blog::latest()->take(3)->get()->map(function ($b) {
            return [
                'id' => (string)$b->id,
                'title' => $b->title,
                'slug' => $b->slug,
                'excerpt' => $b->excerpt,
                'content' => $b->content,
                'coverImage' => $b->cover_image,
                'author' => $b->author,
                'category' => $b->category,
                'readTime' => $b->read_time,
                'createdAt' => $b->created_at->toISOString()
            ];
        });

        $announcement = Setting::get('announcementText', '✨ The Festive Edit is Live! Complimentary Luxury Box & Free Shipping over ₹999 | Use Code FESTIVE20 for 20% Off');

        return response()->json([
            'success' => true,
            'message' => 'Home data retrieved successfully',
            'data' => [
                'announcement' => $announcement,
                'banners' => $banners,
                'sectionBanners' => $sectionBanners,
                'categories' => $categories,
                'collections' => $collections,
                'featured' => $featured,
                'newArrivals' => $newArrivals,
                'trending' => $trending,
                'bestsellers' => $bestsellers,
                'recentReviews' => $recentReviews,
                'blogs' => $blogs,
                'settings' => [
                    'brandName' => Setting::get('brandName', 'RANVELI'),
                    'companyName' => Setting::get('companyName', 'RANVELI CREATIONS PRIVATE LIMITED'),
                    'brandLogo' => self::resolveImageUrl(Setting::get('brandLogo', '')),
                    'tagline' => Setting::get('tagline', 'Premium Indian Ethnic Wear'),
                    'supportEmail' => Setting::get('supportEmail', 'recallinfotech@gmail.com'),
                    'supportPhone' => Setting::get('supportPhone', '+91 98765 43210'),
                    'whatsappNumber' => Setting::get('whatsappNumber', '+91 98765 43210'),
                    'companyAddress' => Setting::get('companyAddress', 'Floor No.: GROUND FLOOR Building No./Flat No.: KH NO 1624 Road/Street: R. K PURAM Nearby Landmark: NEAR SHANAI FARM HOUSE Locality/Sub Locality: Govindpuram City/Town/Village: Ghaziabad District: Ghaziabad State: Uttar Pradesh PIN Code: 201013'),
                    'gstNumber' => Setting::get('gstNumber', '09AAQCR3415B1ZG'),
                    'gstState' => Setting::get('gstState', 'Uttar Pradesh'),
                    'gstStateCode' => Setting::get('gstStateCode', '09'),
                    'gstRate' => (float)Setting::get('gstRate', 5),
                    'instagramUrl' => Setting::get('instagramUrl', 'https://instagram.com/ranveli.in'),
                    'facebookUrl' => Setting::get('facebookUrl', 'https://facebook.com/ranveli.in'),
                    'pinterestUrl' => Setting::get('pinterestUrl', 'https://pinterest.com/ranveli'),
                    'youtubeUrl' => Setting::get('youtubeUrl', 'https://youtube.com/@ranveli'),
                    'currency' => Setting::get('currency', 'INR'),
                    'currencySymbol' => Setting::get('currencySymbol', '₹'),
                    'freeShippingThreshold' => (int)Setting::get('freeShippingThreshold', 999),
                    'defaultShippingFee' => (int)Setting::get('defaultShippingFee', 150),
                    'announcementText' => Setting::get('announcementText', '✨ The Festive Edit is Live! Complimentary Luxury Box & Free Shipping over ₹999 | Use Code FESTIVE20 for 20% Off'),
                    'announcementLink' => Setting::get('announcementLink', '/shop'),
                    'announcementEnabled' => Setting::get('announcementEnabled', '1') === '1',
                ]
            ]
        ]);
    }

    public function index(Request $request)
    {
        $query = Product::with(['category', 'subCategory', 'brand', 'collection', 'images', 'variants'])->where('is_active', true);

        if ($request->filled('category')) {
            $catSlug = $request->category;
            $query->whereHas('category', function ($q) use ($catSlug) {
                $q->where('slug', $catSlug)->orWhere('id', $catSlug);
            });
        }

        if ($request->filled('sub_category') || $request->filled('subcategory')) {
            $subVal = $request->get('sub_category', $request->get('subcategory'));
            $query->whereHas('subCategory', function ($q) use ($subVal) {
                $q->where('slug', $subVal)->orWhere('name', $subVal)->orWhere('id', $subVal);
            });
        }

        if ($request->filled('brand')) {
            $brandVal = $request->brand;
            $query->whereHas('brand', function ($q) use ($brandVal) {
                $q->where('slug', $brandVal)->orWhere('name', $brandVal)->orWhere('id', $brandVal);
            });
        }

        if ($request->filled('collection')) {
            $colSlug = $request->collection;
            $query->whereHas('collection', function ($q) use ($colSlug) {
                $q->where('slug', $colSlug);
            });
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%")
                  ->orWhere('fabric', 'like', "%{$s}%");
            });
        }

        if ($request->filled('minPrice')) {
            $query->where('selling_price', '>=', (float)$request->minPrice);
        }

        if ($request->filled('maxPrice')) {
            $query->where('selling_price', '<=', (float)$request->maxPrice);
        }

        // Sorting
        $sortBy = $request->get('sortBy', 'newest');
        switch ($sortBy) {
            case 'price_low_high':
                $query->orderBy('selling_price', 'asc');
                break;
            case 'price_high_low':
                $query->orderBy('selling_price', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'bestseller':
                $query->orderBy('is_bestseller', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('id', 'desc');
                break;
        }

        $perPage = (int)$request->get('perPage', 12);
        $paginator = $query->paginate($perPage);

        $products = collect($paginator->items())->map(fn($p) => self::formatProduct($p));

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully',
            'data' => [
                'products' => $products,
                'pagination' => [
                    'currentPage' => $paginator->currentPage(),
                    'perPage' => $paginator->perPage(),
                    'total' => $paginator->total(),
                    'totalPages' => $paginator->lastPage(),
                    'hasNextPage' => $paginator->hasMorePages(),
                    'hasPrevPage' => $paginator->currentPage() > 1
                ],
                'meta' => [
                    'totalCount' => $paginator->total()
                ]
            ]
        ]);
    }

    public function show(string $slug)
    {
        $product = Product::with(['category', 'subCategory', 'brand', 'collection', 'images', 'variants', 'reviews'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $formatted = self::formatProduct($product);

        $relatedProducts = Product::with(['category', 'subCategory', 'brand', 'collection', 'images', 'variants'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get()
            ->map(fn($p) => self::formatProduct($p));

        $similarProducts = Product::with(['category', 'collection', 'images', 'variants'])
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->take(4)
            ->get()
            ->map(fn($p) => self::formatProduct($p));

        $reviews = $product->reviews->map(function ($r) {
            return [
                'id' => (string)$r->id,
                'productId' => (string)$r->product_id,
                'userName' => $r->user_name,
                'userEmail' => $r->user_email,
                'rating' => (int)$r->rating,
                'title' => $r->title,
                'comment' => $r->comment,
                'isVerifiedPurchase' => (bool)$r->is_verified_purchase,
                'status' => $r->status,
                'createdAt' => $r->created_at->toISOString()
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Product details retrieved successfully',
            'data' => [
                'product' => $formatted,
                'relatedProducts' => $relatedProducts,
                'similarProducts' => $similarProducts,
                'reviews' => $reviews
            ]
        ]);
    }

    public function collections()
    {
        $collections = Collection::where('status', 'active')->get()->map(function ($c) {
            return [
                'id' => (string)$c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'tagline' => $c->tagline,
                'description' => $c->description,
                'bannerImage' => $c->banner_image,
                'status' => $c->status
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $collections
        ]);
    }

    public function autocomplete(Request $request)
    {
        $q = $request->get('q', '');
        if (strlen($q) < 2) {
            return response()->json([
                'success' => true,
                'data' => ['products' => [], 'categories' => []]
            ]);
        }

        $products = Product::where('name', 'like', "%{$q}%")
            ->where('is_active', true)
            ->take(5)
            ->get()
            ->map(fn($p) => self::formatProduct($p));

        $categories = Category::where('name', 'like', "%{$q}%")
            ->where('is_active', true)
            ->take(3)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'products' => $products,
                'categories' => $categories
            ]
        ]);
    }

    public function blogs()
    {
        $blogs = Blog::latest()->get()->map(function ($b) {
            return [
                'id' => (string)$b->id,
                'title' => $b->title,
                'slug' => $b->slug,
                'excerpt' => $b->excerpt,
                'content' => $b->content,
                'coverImage' => $b->cover_image,
                'author' => $b->author,
                'category' => $b->category,
                'readTime' => $b->read_time,
                'createdAt' => $b->created_at->toISOString()
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $blogs
        ]);
    }

    public function blogDetail(string $slug)
    {
        $blog = Blog::where('slug', $slug)->first();
        if (!$blog) {
            return response()->json(['success' => false, 'message' => 'Blog not found'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => (string)$blog->id,
                'title' => $blog->title,
                'slug' => $blog->slug,
                'excerpt' => $blog->excerpt,
                'content' => $blog->content,
                'coverImage' => $blog->cover_image,
                'author' => $blog->author,
                'category' => $blog->category,
                'readTime' => $blog->read_time,
                'createdAt' => $blog->created_at->toISOString()
            ]
        ]);
    }

    public function pageDetail(string $slug)
    {
        $page = Page::where('slug', $slug)->first();
        if (!$page) {
            return response()->json(['success' => false, 'message' => 'Page not found'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'slug' => $page->slug,
                'title' => $page->title,
                'content' => $page->content
            ]
        ]);
    }

    public function getPublicSettings()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        if (!empty($settings['brandLogo'])) {
            $settings['brandLogo'] = self::resolveImageUrl($settings['brandLogo']);
        }
        if (!empty($settings['brandFavicon'])) {
            $settings['brandFavicon'] = self::resolveImageUrl($settings['brandFavicon']);
        }
        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }
}

