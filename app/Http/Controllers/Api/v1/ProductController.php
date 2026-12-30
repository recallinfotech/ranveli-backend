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

    private static function parseCsvParam(?string $value): array
    {
        if (!$value) {
            return [];
        }
        return array_values(array_filter(array_map('trim', explode(',', $value)), fn($v) => $v !== ''));
    }

    private static function applyLikeAttributeFilter($query, string $column, array $values): void
    {
        if (empty($values)) {
            return;
        }
        $query->where(function ($outer) use ($column, $values) {
            foreach ($values as $val) {
                // Split slash-separated labels like "Wedding / Bridal" or "Kalidar / Anarkali"
                $tokens = array_values(array_filter(array_map('trim', explode('/', $val)), fn($t) => $t !== ''));
                if (count($tokens) > 1) {
                    foreach ($tokens as $tok) {
                        $outer->orWhereRaw("LOWER(COALESCE({$column}, '')) LIKE ?", ['%' . strtolower($tok) . '%']);
                    }
                } else {
                    $outer->orWhereRaw("LOWER(COALESCE({$column}, '')) LIKE ?", ['%' . strtolower($val) . '%']);
                }
            }
        });
    }

    private static function buildFacets($baseQuery): array
    {
        $products = (clone $baseQuery)->with('variants')->get();

        $sizeOrder = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL', 'Free Size'];
        $sizesMap = [];
        $colorsMap = [];
        $fabrics = [];
        $occasions = [];
        $patterns = [];
        $fits = [];
        $minPrice = null;
        $maxPrice = null;

        foreach ($products as $p) {
            $price = (float)$p->selling_price;
            $minPrice = $minPrice === null ? $price : min($minPrice, $price);
            $maxPrice = $maxPrice === null ? $price : max($maxPrice, $price);

            foreach (['fabric' => &$fabrics, 'occasion' => &$occasions, 'pattern' => &$patterns, 'fit' => &$fits] as $field => &$bucket) {
                $val = trim((string)($p->$field ?? ''));
                if ($val !== '') {
                    $bucket[strtolower($val)] = $val;
                }
            }
            unset($bucket);

            if ($p->variants->isNotEmpty()) {
                foreach ($p->variants as $v) {
                    $vp = (float)$v->price;
                    if ($vp > 0) {
                        $minPrice = $minPrice === null ? $vp : min($minPrice, $vp);
                        $maxPrice = $maxPrice === null ? $vp : max($maxPrice, $vp);
                    }
                    $sz = trim((string)$v->size);
                    if ($sz !== '') {
                        $sizesMap[strtolower($sz)] = $sz;
                    }
                    $col = trim((string)$v->color);
                    $hex = trim((string)($v->color_hex ?: '#800020'));
                    if ($col !== '') {
                        $key = strtolower($col);
                        if (in_array($key, ['royal classic', 'standard'], true)) {
                            $key .= '|' . strtolower($hex);
                        }
                        if (!isset($colorsMap[$key])) {
                            $colorsMap[$key] = ['name' => $col, 'hex' => $hex];
                        }
                    }
                }
            } else {
                foreach (['S', 'M', 'L', 'XL'] as $defSize) {
                    $sizesMap[strtolower($defSize)] = $defSize;
                }
            }
        }

        $sizes = array_values($sizesMap);
        usort($sizes, function ($a, $b) use ($sizeOrder) {
            $ia = array_search(strtoupper($a), array_map('strtoupper', $sizeOrder), true);
            $ib = array_search(strtoupper($b), array_map('strtoupper', $sizeOrder), true);
            if ($ia !== false && $ib !== false) {
                return $ia <=> $ib;
            }
            if ($ia !== false) {
                return -1;
            }
            if ($ib !== false) {
                return 1;
            }
            return strnatcasecmp($a, $b);
        });

        return [
            'sizes' => $sizes,
            'colors' => array_values($colorsMap),
            'fabrics' => array_values($fabrics),
            'occasions' => array_values($occasions),
            'patterns' => array_values($patterns),
            'fits' => array_values($fits),
            'minPrice' => $minPrice !== null ? (int)floor($minPrice / 100) * 100 : 0,
            'maxPrice' => $maxPrice !== null ? (int)ceil($maxPrice / 500) * 500 : 25000,
        ];
    }

    public function index(Request $request)
    {
        $query = Product::with(['category', 'subCategory', 'brand', 'collection', 'images', 'variants'])->where('is_active', true);

        if ($request->filled('category')) {
            $cats = self::parseCsvParam($request->category);
            if (!empty($cats)) {
                $query->whereHas('category', function ($q) use ($cats) {
                    $q->whereIn('slug', $cats)->orWhereIn('id', $cats);
                });
            }
        }

        if ($request->filled('collection')) {
            $cols = self::parseCsvParam($request->collection);
            if (!empty($cols)) {
                $query->whereHas('collection', function ($q) use ($cols) {
                    $q->whereIn('slug', $cols)->orWhereIn('id', $cols);
                });
            }
        }

        if ($request->filled('search')) {
            $s = trim((string)$request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%")
                  ->orWhere('fabric', 'like', "%{$s}%")
                  ->orWhere('pattern', 'like', "%{$s}%")
                  ->orWhere('occasion', 'like', "%{$s}%");
            });
        }

        // Compute dynamic filter facets scoped to the active category / collection / search
        $facets = self::buildFacets($query);

        $subParam = $request->get('sub_category', $request->get('subcategory', $request->get('sub')));
        $subs = self::parseCsvParam($subParam);
        if (!empty($subs)) {
            $lowerSubs = array_map('strtolower', $subs);
            $query->whereHas('subCategory', function ($q) use ($subs, $lowerSubs) {
                $q->whereIn('slug', $subs)
                  ->orWhereIn('id', $subs)
                  ->orWhereIn(\Illuminate\Support\Facades\DB::raw('LOWER(name)'), $lowerSubs);
            });
        }

        $brands = self::parseCsvParam($request->brand);
        if (!empty($brands)) {
            $lowerBrands = array_map('strtolower', $brands);
            $query->whereHas('brand', function ($q) use ($brands, $lowerBrands) {
                $q->whereIn('slug', $brands)
                  ->orWhereIn('id', $brands)
                  ->orWhereIn(\Illuminate\Support\Facades\DB::raw('LOWER(name)'), $lowerBrands);
            });
        }

        if ($request->filled('filter')) {
            $f = strtolower(trim((string)$request->filter));
            if ($f === 'featured') {
                $query->where('is_featured', true);
            } elseif (in_array($f, ['new_arrivals', 'new_arrival', 'new'], true)) {
                $query->where('is_new_arrival', true);
            } elseif ($f === 'trending') {
                $query->where('is_trending', true);
            } elseif (in_array($f, ['bestseller', 'bestsellers'], true)) {
                $query->where('is_bestseller', true);
            }
        }

        $inStockOnly = strtolower((string)$request->get('availability', '')) === 'in_stock';
        if ($inStockOnly) {
            $query->where(function ($q) {
                $q->where('stock', '>', 0)
                  ->orWhereHas('variants', fn($vq) => $vq->where('stock', '>', 0));
            });
        }

        $sizes = self::parseCsvParam($request->size);
        if (!empty($sizes)) {
            $lowerSizes = array_map('strtolower', $sizes);
            $defaultSizes = ['s', 'm', 'l', 'xl'];
            $hasDefaultSize = !empty(array_intersect($lowerSizes, $defaultSizes));
            $query->where(function ($outer) use ($lowerSizes, $inStockOnly, $hasDefaultSize) {
                $outer->whereHas('variants', function ($vq) use ($lowerSizes, $inStockOnly) {
                    $vq->whereIn(\Illuminate\Support\Facades\DB::raw('LOWER(size)'), $lowerSizes);
                    if ($inStockOnly) {
                        $vq->where('stock', '>', 0);
                    }
                });
                if ($hasDefaultSize) {
                    $outer->orWhere(function ($noVar) use ($inStockOnly) {
                        $noVar->doesntHave('variants');
                        if ($inStockOnly) {
                            $noVar->where('stock', '>', 0);
                        }
                    });
                }
            });
        }

        $colors = self::parseCsvParam($request->color);
        if (!empty($colors)) {
            $lowerColors = array_map('strtolower', $colors);
            $query->whereHas('variants', function ($vq) use ($lowerColors) {
                $vq->where(function ($cq) use ($lowerColors) {
                    foreach ($lowerColors as $c) {
                        $cq->orWhereRaw("LOWER(COALESCE(color, '')) = ?", [$c])
                           ->orWhereRaw("LOWER(COALESCE(color, '')) LIKE ?", ['%' . $c . '%']);
                    }
                });
            });
        }

        self::applyLikeAttributeFilter($query, 'fabric', self::parseCsvParam($request->fabric));
        self::applyLikeAttributeFilter($query, 'occasion', self::parseCsvParam($request->occasion));
        self::applyLikeAttributeFilter($query, 'pattern', self::parseCsvParam($request->pattern));
        self::applyLikeAttributeFilter($query, 'fit', self::parseCsvParam($request->fit));

        if ($request->filled('discount') && is_numeric($request->discount)) {
            $minDisc = (int)$request->discount;
            $query->where(function ($q) use ($minDisc) {
                $q->where('discount', '>=', $minDisc)
                  ->orWhereRaw('CASE WHEN mrp > 0 THEN ROUND(((mrp - selling_price) / mrp) * 100) ELSE 0 END >= ?', [$minDisc]);
            });
        }

        if ($request->filled('minPrice') && is_numeric($request->minPrice)) {
            $minP = (float)$request->minPrice;
            $query->where(function ($q) use ($minP) {
                $q->where('selling_price', '>=', $minP)
                  ->orWhereHas('variants', fn($vq) => $vq->where('price', '>=', $minP));
            });
        }

        if ($request->filled('maxPrice') && is_numeric($request->maxPrice)) {
            $maxP = (float)$request->maxPrice;
            $query->where(function ($q) use ($maxP) {
                $q->where('selling_price', '<=', $maxP)
                  ->orWhereHas('variants', fn($vq) => $vq->where('price', '<=', $maxP));
            });
        }

        // Sorting (accept both `sortBy` and `sort`)
        $sortBy = $request->get('sortBy', $request->get('sort', 'newest'));
        switch ($sortBy) {
            case 'price_low_high':
                $query->orderBy('selling_price', 'asc');
                break;
            case 'price_high_low':
                $query->orderBy('selling_price', 'desc');
                break;
            case 'discount':
                $query->orderBy('discount', 'desc')->orderBy('id', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc')->orderBy('reviews_count', 'desc');
                break;
            case 'bestseller':
                $query->orderBy('is_bestseller', 'desc')->orderBy('id', 'desc');
                break;
            case 'recommended':
                $query->orderBy('is_featured', 'desc')->orderBy('is_bestseller', 'desc')->orderBy('id', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('id', 'desc');
                break;
        }

        $perPage = (int)$request->get('perPage', $request->get('limit', 12));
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
                    'totalCount' => $paginator->total(),
                    'facets' => $facets,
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

