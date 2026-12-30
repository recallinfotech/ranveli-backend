<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Brand;
use App\Models\Collection;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\Review;
use App\Models\Banner;
use App\Models\SectionBanner;
use App\Models\Setting;
use App\Services\OrderMailService;

class AdminWebController extends Controller
{
    public function loginForm()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->role !== 'admin') {
                Auth::logout();
                return back()->withErrors(['email' => 'Access denied: Admin credentials required.']);
            }
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('success', 'Welcome back to RANVELI Admin Panel.');
        }

        return back()->withErrors(['email' => 'Invalid email or password credentials.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Logged out successfully.');
    }

    public function dashboard()
    {
        $totalSales = Order::where('payment_status', 'Paid')->sum('total_amount');
        $totalOrders = Order::count();
        $pendingOrders = Order::whereIn('order_status', ['Pending', 'Confirmed', 'Processing'])->count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock', '<=', 5)->get();

        $recentOrders = Order::with('items')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalSales',
            'totalOrders',
            'pendingOrders',
            'totalCustomers',
            'totalProducts',
            'lowStockProducts',
            'recentOrders'
        ));
    }

    // ==========================================
    // PRODUCTS MANAGEMENT
    // ==========================================
    public function products()
    {
        $products = Product::with(['category', 'subCategory', 'brand', 'images'])->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        $categories = Category::with('subCategories')->orderBy('sort_order')->get();
        $subCategories = SubCategory::where('is_active', true)->orderBy('sort_order')->get();
        $brands = Brand::where('is_active', true)->orderBy('sort_order')->get();
        $collections = Collection::all();
        return view('admin.products.create', compact('categories', 'subCategories', 'brands', 'collections'));
    }

    public function bulkImportForm()
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.products.bulk-import', compact('categories'));
    }

    public function downloadBulkTemplate()
    {
        $headers = [
            'name', 'sku', 'category', 'subcategory', 'brand', 'mrp', 'selling_price',
            'stock', 'tax_included', 'gst_rate', 'hsn_code', 'sizes', 'color', 'color_hex',
            'thumbnail_url', 'gallery_urls', 'fabric', 'pattern', 'fit', 'occasion',
            'description', 'is_featured', 'is_new_arrival', 'is_trending', 'is_bestseller', 'is_active'
        ];

        $sampleCat = Category::first()?->name ?? 'Kurtas';
        $rows = [
            [
                'Sample Chanderi Festive Kurta', 'RV-BULK-001', $sampleCat, 'Straight Kurtas', 'RANVELI',
                '4999', '3499', '25', '1', '5', '6204',
                'S:3499:5|M:3499:10|L:3699:5|XL:3699:5', 'Emerald Green', '#046307',
                'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=800&q=80|https://images.unsplash.com/photo-1596783049514-41e974e79607?auto=format&fit=crop&w=800&q=80',
                'Pure Chanderi Silk', 'Zari Work', 'Regular Fit', 'Festive',
                'Elegant festive kurta with hand-finished details.', '1', '1', '0', '1', '1'
            ],
            [
                'Sample Banarasi Suit Set (Tax Extra)', 'RV-BULK-002', $sampleCat, '', 'RANVELI',
                '6999', '5499', '16', '0', '12', '6204',
                'S,M,L,XL', 'Maroon', '#800020',
                'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?auto=format&fit=crop&w=800&q=80',
                '',
                'Banarasi Silk', 'Woven Brocade', 'Flared', 'Wedding',
                'Rich Banarasi weave suit set. 12% GST extra at checkout.', '0', '1', '1', '0', '1'
            ],
        ];

        $callback = function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel opening
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        };

        return response()->streamDownload($callback, 'ranveli_products_template.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function parseBoolValue($val, bool $default = false): bool
    {
        if ($val === null || trim((string)$val) === '') {
            return $default;
        }
        $v = strtolower(trim((string)$val));
        if (in_array($v, ['1', 'true', 'yes', 'y', 'included', 'incl', 'active'], true)) {
            return true;
        }
        if (in_array($v, ['0', 'false', 'no', 'n', 'excluded', 'excl', 'inactive'], true)) {
            return false;
        }
        return $default;
    }

    private function generateUniqueProductSlug(string $name, ?int $ignoreProductId = null): string
    {
        $base = Str::slug($name) ?: 'product-' . strtolower(Str::random(5));
        $slug = $base;
        $counter = 1;
        while (
            Product::where('slug', $slug)
                ->when($ignoreProductId, fn($q) => $q->where('id', '!=', $ignoreProductId))
                ->exists()
        ) {
            $slug = $base . '-' . (++$counter);
        }
        return $slug;
    }

    public function processBulkImport(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');
        if (!$handle) {
            return back()->withErrors(['csv_file' => 'Unable to open uploaded CSV file.']);
        }

        $rawHeaders = fgetcsv($handle);
        if (!$rawHeaders || empty($rawHeaders)) {
            fclose($handle);
            return back()->withErrors(['csv_file' => 'CSV file appears to be empty.']);
        }

        // Normalize headers and strip UTF-8 BOM
        $headers = array_map(function ($h, $idx) {
            $clean = (string)$h;
            if ($idx === 0) {
                $clean = preg_replace('/^\xEF\xBB\xBF/', '', $clean);
            }
            $clean = strtolower(trim($clean));
            $clean = str_replace([' ', '-'], '_', $clean);
            return $clean;
        }, $rawHeaders, array_keys($rawHeaders));

        $updateExisting = $request->has('update_existing');
        $defaultGst = (float)Setting::get('gstRate', 5);
        $created = 0;
        $updated = 0;
        $errors = [];
        $rowNum = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;
            // Skip completely blank lines
            if (count(array_filter($row, fn($c) => trim((string)$c) !== '')) === 0) {
                continue;
            }

            $data = [];
            foreach ($headers as $i => $key) {
                if ($key !== '') {
                    $data[$key] = isset($row[$i]) ? trim((string)$row[$i]) : '';
                }
            }

            $name = $data['name'] ?? '';
            $catInput = $data['category'] ?? '';
            $mrpRaw = $data['mrp'] ?? '';
            $sellingRaw = $data['selling_price'] ?? '';

            if ($name === '' || $catInput === '' || !is_numeric($mrpRaw) || !is_numeric($sellingRaw)) {
                $errors[] = "Row {$rowNum}: Missing required field (name, category, mrp, selling_price).";
                continue;
            }

            $mrp = (float)$mrpRaw;
            $selling = (float)$sellingRaw;
            if ($mrp < 0 || $selling < 0) {
                $errors[] = "Row {$rowNum}: Price values cannot be negative.";
                continue;
            }

            try {
                DB::transaction(function () use ($data, $name, $catInput, $mrp, $selling, $updateExisting, $defaultGst, &$created, &$updated, &$errors, $rowNum) {
                    // Resolve or auto-create Category
                    $catSlug = Str::slug($catInput);
                    $category = Category::where('slug', $catSlug)
                        ->orWhereRaw('LOWER(name) = ?', [strtolower($catInput)])
                        ->first();
                    if (!$category) {
                        $category = Category::create([
                            'name' => $catInput,
                            'slug' => $catSlug ?: 'cat-' . strtolower(Str::random(4)),
                            'is_active' => true,
                            'sort_order' => (Category::max('sort_order') ?? 0) + 1,
                        ]);
                    }

                    // Resolve optional Sub-Category
                    $subCategoryId = null;
                    $subInput = $data['subcategory'] ?? ($data['sub_category'] ?? '');
                    if ($subInput !== '') {
                        $subSlug = Str::slug($subInput);
                        $subCat = SubCategory::where('category_id', $category->id)
                            ->where(function ($q) use ($subSlug, $subInput) {
                                $q->where('slug', $subSlug)->orWhereRaw('LOWER(name) = ?', [strtolower($subInput)]);
                            })->first();
                        if (!$subCat) {
                            $subCat = SubCategory::create([
                                'category_id' => $category->id,
                                'name' => $subInput,
                                'slug' => $subSlug ?: 'sub-' . strtolower(Str::random(4)),
                                'is_active' => true,
                                'sort_order' => (SubCategory::max('sort_order') ?? 0) + 1,
                            ]);
                        }
                        $subCategoryId = $subCat->id;
                    }

                    // Resolve optional Brand
                    $brandId = null;
                    $brandInput = $data['brand'] ?? '';
                    if ($brandInput !== '') {
                        $brandSlug = Str::slug($brandInput);
                        $brand = Brand::where('slug', $brandSlug)
                            ->orWhereRaw('LOWER(name) = ?', [strtolower($brandInput)])
                            ->first();
                        if (!$brand) {
                            $brand = Brand::create([
                                'name' => $brandInput,
                                'slug' => $brandSlug ?: 'brand-' . strtolower(Str::random(4)),
                                'is_active' => true,
                                'sort_order' => (Brand::max('sort_order') ?? 0) + 1,
                            ]);
                        }
                        $brandId = $brand->id;
                    }

                    $sku = trim((string)($data['sku'] ?? ''));
                    $existingProduct = $sku !== '' ? Product::where('sku', $sku)->first() : null;

                    if ($existingProduct && !$updateExisting) {
                        $errors[] = "Row {$rowNum}: SKU '{$sku}' already exists (skipped).";
                        return;
                    }

                    $stock = isset($data['stock']) && is_numeric($data['stock']) ? max(0, (int)$data['stock']) : 10;
                    $taxIncluded = $this->parseBoolValue($data['tax_included'] ?? '1', true);
                    $gstRate = isset($data['gst_rate']) && is_numeric($data['gst_rate']) ? (float)$data['gst_rate'] : $defaultGst;
                    $hsnCode = !empty($data['hsn_code']) ? $data['hsn_code'] : '6204';
                    $discount = $mrp > 0 ? max(0, (int)round((($mrp - $selling) / $mrp) * 100)) : 0;

                    $attrs = [
                        'name' => $name,
                        'category_id' => $category->id,
                        'sub_category_id' => $subCategoryId,
                        'brand_id' => $brandId,
                        'mrp' => $mrp,
                        'selling_price' => $selling,
                        'discount' => $discount,
                        'stock' => $stock,
                        'gst_rate' => $gstRate,
                        'hsn_code' => $hsnCode,
                        'tax_included' => $taxIncluded,
                        'fabric' => !empty($data['fabric']) ? $data['fabric'] : 'Pure Chanderi Silk',
                        'pattern' => !empty($data['pattern']) ? $data['pattern'] : 'Handcrafted Weave',
                        'fit' => !empty($data['fit']) ? $data['fit'] : 'Regular Fit',
                        'occasion' => !empty($data['occasion']) ? $data['occasion'] : 'Festive',
                        'description' => $data['description'] ?? '',
                        'is_featured' => $this->parseBoolValue($data['is_featured'] ?? '0', false),
                        'is_new_arrival' => $this->parseBoolValue($data['is_new_arrival'] ?? '1', true),
                        'is_trending' => $this->parseBoolValue($data['is_trending'] ?? '0', false),
                        'is_bestseller' => $this->parseBoolValue($data['is_bestseller'] ?? '0', false),
                        'is_active' => $this->parseBoolValue($data['is_active'] ?? '1', true),
                    ];

                    if ($existingProduct) {
                        $existingProduct->update($attrs);
                        $product = $existingProduct;
                        $updated++;
                    } else {
                        $attrs['sku'] = $sku !== '' ? $sku : ('RV-' . strtoupper(Str::random(6)));
                        $attrs['slug'] = $this->generateUniqueProductSlug($name);
                        $product = Product::create($attrs);
                        $created++;
                    }

                    // Thumbnail & Gallery Images
                    $thumbUrl = trim((string)($data['thumbnail_url'] ?? ($data['image_url'] ?? '')));
                    if ($thumbUrl !== '') {
                        $primaryImg = $product->images()->where('is_primary', true)->first();
                        if ($primaryImg) {
                            $primaryImg->update(['url' => $thumbUrl, 'sort_order' => 0]);
                        } else {
                            ProductImage::create([
                                'product_id' => $product->id,
                                'url' => $thumbUrl,
                                'is_primary' => true,
                                'is_hover' => false,
                                'sort_order' => 0,
                            ]);
                        }
                    }

                    $galleryRaw = trim((string)($data['gallery_urls'] ?? ''));
                    if ($galleryRaw !== '') {
                        $galleryList = array_values(array_filter(array_map('trim', preg_split('/[|,]+/', $galleryRaw))));
                        if (!empty($galleryList)) {
                            $maxOrder = (int)($product->images()->max('sort_order') ?? 0);
                            $hasHover = $product->images()->where('is_hover', true)->exists();
                            foreach ($galleryList as $idx => $gUrl) {
                                if (!$product->images()->where('url', $gUrl)->exists()) {
                                    $maxOrder++;
                                    ProductImage::create([
                                        'product_id' => $product->id,
                                        'url' => $gUrl,
                                        'is_primary' => false,
                                        'is_hover' => (!$hasHover && $idx === 0),
                                        'sort_order' => $maxOrder,
                                    ]);
                                }
                            }
                        }
                    }

                    // Variants (supports "S,M,L,XL" OR "S:3499:5|M:3599:10")
                    $sizesRaw = trim((string)($data['sizes'] ?? ''));
                    $colorName = trim((string)($data['color'] ?? 'Standard')) ?: 'Standard';
                    $colorHex = trim((string)($data['color_hex'] ?? '#800020')) ?: '#800020';

                    if ($sizesRaw !== '') {
                        $tokens = array_values(array_filter(array_map('trim', preg_split('/[|,]+/', $sizesRaw))));
                        if (!empty($tokens)) {
                            $product->variants()->delete();
                            $totalVarStock = 0;
                            $perSizeStock = max(1, (int)round($stock / count($tokens)));
                            foreach ($tokens as $tok) {
                                $parts = explode(':', $tok);
                                $vSize = trim($parts[0]);
                                if ($vSize === '') continue;
                                $vPrice = (isset($parts[1]) && is_numeric($parts[1])) ? (float)$parts[1] : $selling;
                                $vStock = (isset($parts[2]) && is_numeric($parts[2])) ? max(0, (int)$parts[2]) : $perSizeStock;
                                $totalVarStock += $vStock;
                                ProductVariant::create([
                                    'product_id' => $product->id,
                                    'sku' => $this->generateUniqueVariantSku($product, $vSize, $colorName),
                                    'size' => $vSize,
                                    'color' => $colorName,
                                    'color_hex' => $colorHex,
                                    'price' => $vPrice,
                                    'stock' => $vStock,
                                ]);
                            }
                            $product->update(['stock' => $totalVarStock]);
                        }
                    } elseif ($product->variants()->count() === 0) {
                        foreach (['S', 'M', 'L', 'XL'] as $sz) {
                            ProductVariant::create([
                                'product_id' => $product->id,
                                'sku' => $this->generateUniqueVariantSku($product, $sz, $colorName),
                                'size' => $sz,
                                'color' => $colorName,
                                'color_hex' => $colorHex,
                                'price' => $selling,
                                'stock' => (int)max(0, round($stock / 4)),
                            ]);
                        }
                    }
                });
            } catch (\Throwable $e) {
                $errors[] = "Row {$rowNum}: " . $e->getMessage();
            }
        }

        fclose($handle);

        return redirect()->route('admin.products.bulkImport')
            ->with('success', "Bulk import finished: {$created} created, {$updated} updated.")
            ->with('import_report', [
                'created' => $created,
                'updated' => $updated,
                'errors' => $errors,
            ]);
    }

    private function saveProductImageFile($file, string $prefix = 'prod'): string
    {
        $destDir = public_path('uploads/products');
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }
        $filename = $prefix . '_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $file->move($destDir, $filename);
        return '/uploads/products/' . $filename;
    }

    private function collectGalleryUrls(Request $request): array
    {
        $urls = [];
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $file) {
                if ($file && $file->isValid()) {
                    $urls[] = $this->saveProductImageFile($file, 'gallery');
                }
            }
        }
        if ($request->filled('gallery_urls')) {
            $lines = preg_split('/[\r\n,]+/', (string) $request->input('gallery_urls'));
            foreach ($lines as $line) {
                $clean = trim($line);
                if (!empty($clean)) {
                    $urls[] = $clean;
                }
            }
        }
        return $urls;
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'collection_id' => 'nullable|exists:collections,id',
            'selling_price' => 'required|numeric|min:0',
            'mrp' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'fabric' => 'nullable|string',
            'pattern' => 'nullable|string',
            'description' => 'nullable|string',
            'gst_rate' => 'nullable|numeric|min:0|max:28',
            'hsn_code' => 'nullable|string|max:20',
            'tax_included' => 'nullable|in:0,1',
            'image_file' => 'nullable|image|max:5120',
            'image_url' => 'nullable|string',
            'gallery_files' => 'nullable|array',
            'gallery_files.*' => 'image|max:5120',
            'gallery_urls' => 'nullable|string'
        ]);

        $slug = Str::slug($validated['name']);
        $sku = 'RV-' . strtoupper(Str::random(6));

        $product = Product::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'sku' => $sku,
            'category_id' => $validated['category_id'],
            'sub_category_id' => $validated['sub_category_id'] ?? null,
            'brand_id' => $validated['brand_id'] ?? null,
            'collection_id' => $validated['collection_id'] ?? null,
            'selling_price' => $validated['selling_price'],
            'mrp' => $validated['mrp'],
            'discount' => $validated['mrp'] > 0 ? round((($validated['mrp'] - $validated['selling_price']) / $validated['mrp']) * 100) : 0,
            'stock' => $validated['stock'],
            'fabric' => $validated['fabric'] ?? 'Pure Chanderi Silk',
            'pattern' => $validated['pattern'] ?? 'Handcrafted Weave',
            'description' => $validated['description'] ?? '',
            'gst_rate' => isset($validated['gst_rate']) ? (float)$validated['gst_rate'] : (float)Setting::get('gstRate', 5),
            'hsn_code' => !empty($validated['hsn_code']) ? trim($validated['hsn_code']) : '6204',
            'tax_included' => ($request->input('tax_included', '1') == '1'),
            'is_new_arrival' => $request->has('is_new_arrival'),
            'is_trending' => $request->has('is_trending'),
            'is_bestseller' => $request->has('is_bestseller'),
            'is_featured' => $request->has('is_featured'),
            'is_active' => true
        ]);

        // 1. Save Primary Thumbnail Image
        $thumbUrl = $validated['image_url'] ?? null;
        if ($request->hasFile('image_file')) {
            $thumbUrl = $this->saveProductImageFile($request->file('image_file'), 'thumb');
        }

        // 2. Collect Gallery Images (Files + URLs)
        $galleryUrls = $this->collectGalleryUrls($request);

        // If no dedicated thumbnail provided, promote first gallery image as thumbnail
        if (empty($thumbUrl) && !empty($galleryUrls)) {
            $thumbUrl = array_shift($galleryUrls);
        }

        if (!empty($thumbUrl)) {
            ProductImage::create([
                'product_id' => $product->id,
                'url' => $thumbUrl,
                'is_primary' => true,
                'is_hover' => false,
                'sort_order' => 0
            ]);
        }

        foreach ($galleryUrls as $index => $gUrl) {
            ProductImage::create([
                'product_id' => $product->id,
                'url' => $gUrl,
                'is_primary' => false,
                'is_hover' => $index === 0,
                'sort_order' => $index + 1
            ]);
        }

        $this->syncProductVariants($product, $request, true);

        return redirect()->route('admin.products')->with('success', "Product '{$product->name}' created successfully!");
    }

    public function editProduct($id)
    {
        $product = Product::with(['images', 'variants', 'subCategory', 'brand'])->findOrFail($id);
        $categories = Category::with('subCategories')->orderBy('sort_order')->get();
        $subCategories = SubCategory::where('is_active', true)->orderBy('sort_order')->get();
        $brands = Brand::where('is_active', true)->orderBy('sort_order')->get();
        $collections = Collection::all();
        return view('admin.products.edit', compact('product', 'categories', 'subCategories', 'brands', 'collections'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'collection_id' => 'nullable|exists:collections,id',
            'selling_price' => 'required|numeric|min:0',
            'mrp' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'fabric' => 'nullable|string',
            'pattern' => 'nullable|string',
            'description' => 'nullable|string',
            'gst_rate' => 'nullable|numeric|min:0|max:28',
            'hsn_code' => 'nullable|string|max:20',
            'tax_included' => 'nullable|in:0,1',
            'image_file' => 'nullable|image|max:5120',
            'image_url' => 'nullable|string',
            'gallery_files' => 'nullable|array',
            'gallery_files.*' => 'image|max:5120',
            'gallery_urls' => 'nullable|string',
            'remove_image_ids' => 'nullable|array',
            'remove_image_ids.*' => 'integer'
        ]);

        $product->update([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'sub_category_id' => $validated['sub_category_id'] ?? null,
            'brand_id' => $validated['brand_id'] ?? null,
            'collection_id' => $validated['collection_id'] ?? null,
            'selling_price' => $validated['selling_price'],
            'mrp' => $validated['mrp'],
            'discount' => $validated['mrp'] > 0 ? round((($validated['mrp'] - $validated['selling_price']) / $validated['mrp']) * 100) : 0,
            'stock' => $validated['stock'],
            'fabric' => $validated['fabric'] ?? $product->fabric,
            'pattern' => $validated['pattern'] ?? $product->pattern,
            'description' => $validated['description'] ?? $product->description,
            'gst_rate' => isset($validated['gst_rate']) ? (float)$validated['gst_rate'] : ($product->gst_rate ?? 5),
            'hsn_code' => array_key_exists('hsn_code', $validated) && !empty($validated['hsn_code']) ? trim($validated['hsn_code']) : ($product->hsn_code ?: '6204'),
            'tax_included' => ($request->input('tax_included', '1') == '1'),
            'is_new_arrival' => $request->has('is_new_arrival'),
            'is_trending' => $request->has('is_trending'),
            'is_bestseller' => $request->has('is_bestseller'),
            'is_featured' => $request->has('is_featured'),
            'is_active' => $request->has('is_active')
        ]);

        // 1. Update Primary Thumbnail Image
        $thumbUrl = $validated['image_url'] ?? null;
        if ($request->hasFile('image_file')) {
            $thumbUrl = $this->saveProductImageFile($request->file('image_file'), 'thumb');
        }

        if (!empty($thumbUrl)) {
            $primaryImg = $product->images()->where('is_primary', true)->first()
                ?? $product->images()->orderBy('sort_order')->first();
            if ($primaryImg) {
                $primaryImg->update([
                    'url' => $thumbUrl,
                    'is_primary' => true,
                    'sort_order' => 0
                ]);
            } else {
                ProductImage::create([
                    'product_id' => $product->id,
                    'url' => $thumbUrl,
                    'is_primary' => true,
                    'is_hover' => false,
                    'sort_order' => 0
                ]);
            }
        }

        // 2. Remove Checked Gallery Images
        $removeIds = $request->input('remove_image_ids', []);
        if (!empty($removeIds) && is_array($removeIds)) {
            $product->images()
                ->whereIn('id', $removeIds)
                ->delete();
        }

        // 3. Append Newly Uploaded / Pasted Gallery Images
        $newGalleryUrls = $this->collectGalleryUrls($request);
        if (!empty($newGalleryUrls)) {
            $maxOrder = (int) ($product->images()->max('sort_order') ?? 0);
            $hasHover = $product->images()->where('is_hover', true)->exists();
            foreach ($newGalleryUrls as $idx => $gUrl) {
                $maxOrder++;
                ProductImage::create([
                    'product_id' => $product->id,
                    'url' => $gUrl,
                    'is_primary' => false,
                    'is_hover' => (!$hasHover && $idx === 0),
                    'sort_order' => $maxOrder
                ]);
            }
        }

        $this->syncProductVariants($product, $request, false);

        return redirect()->route('admin.products')->with('success', "Product '{$product->name}' updated successfully!");
    }

    private function generateUniqueVariantSku(Product $product, string $size, string $color, ?string $customSku = null, ?int $ignoreVariantId = null): string
    {
        $base = trim((string)$customSku);
        if ($base === '') {
            $sizePart = strtoupper(Str::slug($size) ?: 'SZ');
            $colorPart = strtoupper(substr(Str::slug($color) ?: 'CLR', 0, 4));
            $base = "{$product->sku}-{$sizePart}-{$colorPart}";
        }

        $candidate = $base;
        $counter = 1;
        while (
            ProductVariant::where('sku', $candidate)
                ->when($ignoreVariantId, fn($q) => $q->where('id', '!=', $ignoreVariantId))
                ->exists()
        ) {
            $candidate = $base . '-' . (++$counter);
        }

        return $candidate;
    }

    private function syncProductVariants(Product $product, Request $request, bool $createDefaultIfEmpty): void
    {
        $rawVariants = $request->input('variants', []);
        $cleanRows = [];

        if (is_array($rawVariants)) {
            foreach ($rawVariants as $formKey => $row) {
                $size = trim((string)($row['size'] ?? ''));
                $color = trim((string)($row['color'] ?? ''));
                if ($size === '' && $color === '') {
                    continue;
                }
                $uploadedFile = $request->file("variants.{$formKey}.image_file");
                $cleanRows[] = [
                    'id' => !empty($row['id']) ? (int)$row['id'] : null,
                    'size' => $size !== '' ? $size : 'Free Size',
                    'color' => $color !== '' ? $color : 'Standard',
                    'color_hex' => trim((string)($row['color_hex'] ?? '#800020')) ?: '#800020',
                    'price' => is_numeric($row['price'] ?? null) ? (float)$row['price'] : (float)$product->selling_price,
                    'stock' => is_numeric($row['stock'] ?? null) ? max(0, (int)$row['stock']) : 0,
                    'sku' => trim((string)($row['sku'] ?? '')),
                    'image_file' => ($uploadedFile && $uploadedFile->isValid()) ? $uploadedFile : null,
                    'remove_image' => !empty($row['remove_image']),
                ];
            }
        }

        if (empty($cleanRows)) {
            if ($createDefaultIfEmpty) {
                foreach (['S', 'M', 'L', 'XL'] as $size) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'sku' => $this->generateUniqueVariantSku($product, $size, 'Standard'),
                        'size' => $size,
                        'color' => 'Standard',
                        'color_hex' => '#800020',
                        'price' => $product->selling_price,
                        'stock' => (int)max(0, round($product->stock / 4))
                    ]);
                }
            } else {
                $product->variants()->delete();
            }
            return;
        }

        $keptIds = [];
        foreach ($cleanRows as $row) {
            if ($row['id']) {
                $existing = ProductVariant::where('product_id', $product->id)->where('id', $row['id'])->first();
                if ($existing) {
                    $sku = $this->generateUniqueVariantSku($product, $row['size'], $row['color'], $row['sku'], $existing->id);
                    $variantImage = $existing->image;
                    if ($row['image_file']) {
                        $variantImage = $this->saveProductImageFile($row['image_file'], 'var');
                    } elseif ($row['remove_image']) {
                        $variantImage = null;
                    }

                    $existing->update([
                        'sku' => $sku,
                        'size' => $row['size'],
                        'color' => $row['color'],
                        'color_hex' => $row['color_hex'],
                        'image' => $variantImage,
                        'price' => $row['price'],
                        'stock' => $row['stock'],
                    ]);
                    $keptIds[] = $existing->id;
                    continue;
                }
            }

            $variantImage = $row['image_file'] ? $this->saveProductImageFile($row['image_file'], 'var') : null;
            $sku = $this->generateUniqueVariantSku($product, $row['size'], $row['color'], $row['sku']);
            $created = ProductVariant::create([
                'product_id' => $product->id,
                'sku' => $sku,
                'size' => $row['size'],
                'color' => $row['color'],
                'color_hex' => $row['color_hex'],
                'image' => $variantImage,
                'price' => $row['price'],
                'stock' => $row['stock'],
            ]);
            $keptIds[] = $created->id;
        }

        $product->variants()->whereNotIn('id', $keptIds)->delete();

        $totalStock = $product->variants()->sum('stock');
        $product->update(['stock' => $totalStock]);
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $product->delete();
        return redirect()->route('admin.products')->with('success', "Product '{$name}' deleted.");
    }

    public function deleteProductImage(Request $request, $productId, $imageId)
    {
        $product = Product::findOrFail($productId);
        $image = ProductImage::where('product_id', $product->id)->findOrFail($imageId);
        $wasPrimary = (bool) $image->is_primary;
        $url = $image->url;

        $image->delete();

        // Remove local uploaded file if no other product image references it
        if ($url && str_starts_with($url, '/uploads/products/')) {
            $stillUsed = ProductImage::where('url', $url)->exists();
            if (!$stillUsed) {
                $fullPath = public_path(ltrim($url, '/'));
                if (is_file($fullPath)) {
                    @unlink($fullPath);
                }
            }
        }

        // Promote next image if primary thumbnail was deleted
        if ($wasPrimary) {
            $next = $product->images()->orderBy('sort_order')->first();
            if ($next) {
                $next->update(['is_primary' => true, 'sort_order' => 0]);
            }
        }

        if ($request->wantsJson() || $request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Image removed successfully.',
                'remainingGalleryCount' => $product->images()->where('is_primary', false)->count()
            ]);
        }

        return back()->with('success', 'Product image removed.');
    }

    // Toggle Featured Status for Home Showcase Display
    public function toggleFeaturedProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->is_featured = !$product->is_featured;
        $product->save();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'is_featured' => (bool)$product->is_featured,
                'message' => $product->is_featured 
                    ? "Product '{$product->name}' marked as Featured on Home Showcase!"
                    : "Product '{$product->name}' removed from Home Showcase."
            ]);
        }

        return back()->with('success', $product->is_featured 
            ? "★ Product '{$product->name}' is now featured on the homepage!"
            : "Product '{$product->name}' removed from homepage features.");
    }

    // Featured / Home Dashboard Products Section
    public function featuredProducts()
    {
        $featuredProducts = Product::with(['category', 'subCategory', 'brand', 'images'])
            ->where('is_featured', true)
            ->latest()
            ->get();

        $allProducts = Product::with(['category', 'subCategory', 'brand'])
            ->where('is_active', true)
            ->where('is_featured', false)
            ->orderBy('name')
            ->get();

        return view('admin.featured.index', compact('featuredProducts', 'allProducts'));
    }

    // ==========================================
    // CATEGORIES & SUBCATEGORIES MANAGEMENT
    // ==========================================
    public function categories()
    {
        $categories = Category::withCount('products')->orderBy('sort_order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
            'subcategories' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'image_url' => 'nullable|string'
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']);

        $imageUrl = $validated['image_url'] ?? null;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'cat_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/categories'), $filename);
            $imageUrl = '/uploads/categories/' . $filename;
        }

        $subcategories = [];
        if (!empty($request->input('subcategories'))) {
            $parts = preg_split('/[\r\n,]+/', $request->input('subcategories'));
            $subcategories = array_values(array_filter(array_map('trim', $parts)));
        }

        Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? '',
            'image' => $imageUrl ?? 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=800&q=80',
            'subcategories' => $subcategories,
            'sort_order' => (int)($request->input('sort_order', Category::count() + 1)),
            'is_active' => $request->boolean('is_active', true)
        ]);

        return back()->with('success', "Category '{$validated['name']}' created with " . count($subcategories) . " subcategories!");
    }

    public function editCategory($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $id,
            'description' => 'nullable|string',
            'subcategories' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'image_url' => 'nullable|string'
        ]);

        $imageUrl = $category->image;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'cat_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/categories'), $filename);
            $imageUrl = '/uploads/categories/' . $filename;
        } elseif ($request->filled('image_url')) {
            $imageUrl = $request->input('image_url');
        }

        $subcategories = [];
        if (!empty($request->input('subcategories'))) {
            $parts = preg_split('/[\r\n,]+/', $request->input('subcategories'));
            $subcategories = array_values(array_filter(array_map('trim', $parts)));
        }

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['slug']),
            'description' => $validated['description'] ?? $category->description,
            'image' => $imageUrl,
            'subcategories' => $subcategories,
            'sort_order' => (int)($request->input('sort_order', $category->sort_order)),
            'is_active' => $request->boolean('is_active')
        ]);

        return redirect()->route('admin.categories')->with('success', "Category '{$category->name}' updated successfully!");
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        $name = $category->name;
        $category->delete();
        return back()->with('success', "Category '{$name}' deleted.");
    }

    // ==========================================
    // SUBCATEGORIES MANAGEMENT
    // ==========================================
    public function subCategories()
    {
        $subCategories = SubCategory::with('category')->withCount('products')->orderBy('category_id')->orderBy('sort_order')->get();
        $categories = Category::orderBy('name')->get();
        return view('admin.subcategories.index', compact('subCategories', 'categories'));
    }

    public function getSubCategoriesByCategory($categoryId)
    {
        $subCategories = SubCategory::where('category_id', $categoryId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug']);
        return response()->json($subCategories);
    }

    public function storeSubCategory(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:sub_categories,slug',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'image_url' => 'nullable|string'
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']);

        $imageUrl = $validated['image_url'] ?? null;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'subcat_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/subcategories'), $filename);
            $imageUrl = '/uploads/subcategories/' . $filename;
        }

        SubCategory::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? '',
            'image' => $imageUrl,
            'sort_order' => (int)($request->input('sort_order', SubCategory::where('category_id', $validated['category_id'])->count() + 1)),
            'is_active' => $request->boolean('is_active', true)
        ]);

        return back()->with('success', "Sub-category '{$validated['name']}' created successfully!");
    }

    public function editSubCategory($id)
    {
        $subCategory = SubCategory::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        return view('admin.subcategories.edit', compact('subCategory', 'categories'));
    }

    public function updateSubCategory(Request $request, $id)
    {
        $subCategory = SubCategory::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:sub_categories,slug,' . $id,
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'image_url' => 'nullable|string'
        ]);

        $imageUrl = $subCategory->image;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'subcat_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/subcategories'), $filename);
            $imageUrl = '/uploads/subcategories/' . $filename;
        } elseif ($request->filled('image_url')) {
            $imageUrl = $request->input('image_url');
        }

        $subCategory->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['slug']),
            'description' => $validated['description'] ?? '',
            'image' => $imageUrl,
            'sort_order' => (int)($request->input('sort_order', $subCategory->sort_order)),
            'is_active' => $request->boolean('is_active', true)
        ]);

        return redirect()->route('admin.subcategories')->with('success', "Sub-category '{$subCategory->name}' updated successfully!");
    }

    public function deleteSubCategory($id)
    {
        $subCategory = SubCategory::findOrFail($id);
        $name = $subCategory->name;
        $subCategory->delete();
        return redirect()->route('admin.subcategories')->with('success', "Sub-category '{$name}' deleted.");
    }

    // ==========================================
    // BRANDS MANAGEMENT
    // ==========================================
    public function brands()
    {
        $brands = Brand::withCount('products')->orderBy('sort_order')->get();
        return view('admin.brands.index', compact('brands'));
    }

    public function storeBrand(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:brands,slug',
            'description' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer',
            'logo_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg,gif|max:5120',
            'logo_url' => 'nullable|string'
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']);

        $logoUrl = $validated['logo_url'] ?? null;
        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $filename = 'brand_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/brands'), $filename);
            $logoUrl = '/uploads/brands/' . $filename;
        }

        Brand::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? '',
            'website' => $validated['website'] ?? null,
            'logo' => $logoUrl,
            'sort_order' => (int)($request->input('sort_order', Brand::count() + 1)),
            'is_featured' => $request->boolean('is_featured', false),
            'is_active' => $request->boolean('is_active', true)
        ]);

        return back()->with('success', "Brand '{$validated['name']}' created successfully!");
    }

    public function editBrand($id)
    {
        $brand = Brand::findOrFail($id);
        return view('admin.brands.edit', compact('brand'));
    }

    public function updateBrand(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:brands,slug,' . $id,
            'description' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer',
            'logo_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg,gif|max:5120',
            'logo_url' => 'nullable|string'
        ]);

        $logoUrl = $brand->logo;
        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $filename = 'brand_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/brands'), $filename);
            $logoUrl = '/uploads/brands/' . $filename;
        } elseif ($request->filled('logo_url')) {
            $logoUrl = $request->input('logo_url');
        }

        $brand->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['slug']),
            'description' => $validated['description'] ?? '',
            'website' => $validated['website'] ?? null,
            'logo' => $logoUrl,
            'sort_order' => (int)($request->input('sort_order', $brand->sort_order)),
            'is_featured' => $request->boolean('is_featured', false),
            'is_active' => $request->boolean('is_active', true)
        ]);

        return redirect()->route('admin.brands')->with('success', "Brand '{$brand->name}' updated successfully!");
    }

    public function deleteBrand($id)
    {
        $brand = Brand::findOrFail($id);
        $name = $brand->name;
        $brand->delete();
        return redirect()->route('admin.brands')->with('success', "Brand '{$name}' deleted.");
    }

    // ==========================================
    // BANNERS MANAGEMENT (Image Upload + Target URL)
    // ==========================================
    public function banners()
    {
        $banners = Banner::orderBy('sort_order')->latest()->paginate(15);
        return view('admin.banners.index', compact('banners'));
    }

    public function storeBanner(Request $request)
    {
        $request->validate([
            'cta_link' => 'required|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:8192',
            'image_url' => 'nullable|string',
            'mobile_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:8192',
            'mobile_image_url' => 'nullable|string',
        ]);

        $targetDir = public_path('uploads/banners');
        if (!file_exists($targetDir)) {
            @mkdir($targetDir, 0777, true);
        }

        // 1. Desktop Image
        $imageUrl = null;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'banner_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move($targetDir, $filename);
            $imageUrl = '/uploads/banners/' . $filename;
        } elseif ($request->filled('image_url')) {
            $imageUrl = $request->input('image_url');
        }

        if (!$imageUrl) {
            return back()->withErrors(['image_file' => 'Please upload a desktop banner image file or provide an image URL.']);
        }

        // 2. Mobile Image (Higher height portrait banner)
        $mobileImageUrl = null;
        if ($request->hasFile('mobile_image_file')) {
            $mFile = $request->file('mobile_image_file');
            $mFilename = 'banner_mob_' . time() . '_' . Str::random(6) . '.' . $mFile->getClientOriginalExtension();
            $mFile->move($targetDir, $mFilename);
            $mobileImageUrl = '/uploads/banners/' . $mFilename;
        } elseif ($request->filled('mobile_image_url')) {
            $mobileImageUrl = $request->input('mobile_image_url');
        }

        $title = $request->input('title') ?: 'Banner ' . (Banner::count() + 1);
        $sortOrder = $request->input('sort_order', Banner::count() + 1);

        Banner::create([
            'title' => $title,
            'subtitle' => $request->input('subtitle', ''),
            'cta_text' => $request->input('cta_text', 'SHOP NOW'),
            'cta_link' => $request->input('cta_link'),
            'image' => $imageUrl,
            'mobile_image' => $mobileImageUrl,
            'badge' => $request->input('badge'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $sortOrder
        ]);

        return back()->with('success', 'Banner created and live!');
    }

    public function editBanner($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin.banners.edit', compact('banner'));
    }

    public function updateBanner(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $request->validate([
            'cta_link' => 'required|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:8192',
            'image_url' => 'nullable|string',
            'mobile_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:8192',
            'mobile_image_url' => 'nullable|string',
        ]);

        $targetDir = public_path('uploads/banners');
        if (!file_exists($targetDir)) {
            @mkdir($targetDir, 0777, true);
        }

        // 1. Desktop Image
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'banner_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move($targetDir, $filename);
            $banner->image = '/uploads/banners/' . $filename;
        } elseif ($request->filled('image_url')) {
            $banner->image = $request->input('image_url');
        }

        // 2. Mobile Image
        if ($request->hasFile('mobile_image_file')) {
            $mFile = $request->file('mobile_image_file');
            $mFilename = 'banner_mob_' . time() . '_' . Str::random(6) . '.' . $mFile->getClientOriginalExtension();
            $mFile->move($targetDir, $mFilename);
            $banner->mobile_image = '/uploads/banners/' . $mFilename;
        } elseif ($request->filled('mobile_image_url')) {
            $banner->mobile_image = $request->input('mobile_image_url');
        }

        if ($request->filled('title')) $banner->title = $request->input('title');
        $banner->subtitle = $request->input('subtitle', $banner->subtitle);
        $banner->cta_text = $request->input('cta_text', $banner->cta_text);
        $banner->cta_link = $request->input('cta_link');
        $banner->badge = $request->input('badge');
        $banner->is_active = $request->boolean('is_active');
        $banner->sort_order = (int)$request->input('sort_order', $banner->sort_order);
        $banner->save();

        return redirect()->route('admin.banners')->with('success', 'Banner updated successfully!');
    }

    public function deleteBanner($id)
    {
        $banner = Banner::findOrFail($id);
        $banner->delete();
        return back()->with('success', 'Banner removed.');
    }

    // ==========================================
    // SECTION PROMOTIONAL BANNERS
    // ==========================================
    public function sectionBanners()
    {
        $banners = SectionBanner::orderBy('section_key')->orderBy('slot_number')->get();

        $sections = [
            'new_arrivals' => [
                'key' => 'new_arrivals',
                'name' => 'New Arrivals Banner',
                'subtitle' => 'Promotional banner around the New Arrivals section',
                'slots' => 1,
                'col_layout' => '1 Full-Width Image (Col-12)',
                'badge' => 'Col-12 Full Width',
                'recommended_size' => '1600 × 450 px (Panoramic)',
                'items' => $banners->where('section_key', 'new_arrivals')->sortBy('slot_number')->values(),
            ],
            'featured_pieces' => [
                'key' => 'featured_pieces',
                'name' => 'Featured Collection Banners',
                'subtitle' => '2 Split banners side-by-side around the Featured Collection section',
                'slots' => 2,
                'col_layout' => '2 Images Grid (Col-6 & Col-6)',
                'badge' => 'Col-6 + Col-6 (50% each)',
                'recommended_size' => '1000 × 550 px each',
                'items' => $banners->where('section_key', 'featured_pieces')->sortBy('slot_number')->values(),
            ],
            'occasion' => [
                'key' => 'occasion',
                'name' => 'Shop By Occasion Banner',
                'subtitle' => 'Full-width banner replacing the old static editorial section',
                'slots' => 1,
                'col_layout' => '1 Full-Width Image (Col-12)',
                'badge' => 'Col-12 Full Width',
                'recommended_size' => '1600 × 450 px (Panoramic)',
                'has_subtitle' => false,
                'items' => $banners->where('section_key', 'occasion')->sortBy('slot_number')->values(),
            ],
            'occasion_cards' => [
                'key' => 'occasion_cards',
                'name' => 'Shop By Occasion — 4 Visual Milestone Cards',
                'subtitle' => '4 Curated Fashion Scenarios (Weddings & Sangeet, Festive Celebrations, Contemporary Luxury, Everyday Royale)',
                'slots' => 4,
                'col_layout' => '4 Columns Grid (Col-3 each)',
                'badge' => '4 Milestone Cards',
                'recommended_size' => '800 × 1060 px (Aspect Ratio 3:4 portrait)',
                'has_subtitle' => true,
                'items' => $banners->where('section_key', 'occasion_cards')->sortBy('slot_number')->values(),
            ],
            'bestsellers' => [
                'key' => 'bestsellers',
                'name' => 'Trending Bestsellers Banners',
                'subtitle' => '3 Banners side-by-side around Trending Bestsellers section',
                'slots' => 3,
                'col_layout' => '3 Images Grid (Col-4, Col-4, Col-4)',
                'badge' => 'Col-4 + Col-4 + Col-4 (33% each)',
                'recommended_size' => '800 × 500 px each',
                'has_subtitle' => false,
                'items' => $banners->where('section_key', 'bestsellers')->sortBy('slot_number')->values(),
            ],
        ];

        return view('admin.banners.sections', compact('sections'));
    }

    public function updateSectionBanner(Request $request, $id)
    {
        $banner = SectionBanner::findOrFail($id);

        $request->validate([
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:8192',
            'image_url' => 'nullable|string',
            'mobile_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:8192',
            'mobile_image_url' => 'nullable|string',
            'link' => 'nullable|string',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string',
        ]);

        $targetDir = public_path('uploads/banners');
        if (!file_exists($targetDir)) {
            @mkdir($targetDir, 0777, true);
        }

        // 1. Desktop Image
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'sec_' . $banner->section_key . '_' . $banner->slot_number . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($targetDir, $filename);
            $banner->image = '/uploads/banners/' . $filename;
        } elseif ($request->filled('image_url')) {
            $banner->image = $request->input('image_url');
        }

        // 2. Mobile Image (Optional / Higher Height)
        if ($request->hasFile('mobile_image_file')) {
            $mFile = $request->file('mobile_image_file');
            $mFilename = 'sec_mob_' . $banner->section_key . '_' . $banner->slot_number . '_' . time() . '.' . $mFile->getClientOriginalExtension();
            $mFile->move($targetDir, $mFilename);
            $banner->mobile_image = '/uploads/banners/' . $mFilename;
        } elseif ($request->filled('mobile_image_url')) {
            $banner->mobile_image = $request->input('mobile_image_url');
        }

        if ($request->filled('title')) {
            $banner->title = $request->input('title');
        }

        if ($request->has('subtitle')) {
            $banner->subtitle = $request->input('subtitle');
        }

        if ($request->has('link')) {
            $banner->link = $request->input('link') ?: '/shop';
        }

        $banner->is_active = $request->boolean('is_active');
        $banner->save();

        return back()->with('success', "Section banner '{$banner->title}' updated successfully!");
    }

    // ==========================================
    // ORDERS & FULFILLMENT
    // ==========================================
    public function orders()
    {
        $orders = Order::with('items')->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function printInvoice($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('admin.orders.invoice', compact('order', 'settings'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $status = $request->input('order_status');
        $trackingNumber = $request->input('tracking_number');
        $courierName = $request->input('courier_name');

        $order->order_status = $status;
        if ($trackingNumber) $order->tracking_number = $trackingNumber;
        if ($courierName) $order->courier_name = $courierName;

        if ($status === 'Delivered') {
            $order->delivered_date = now();
            $order->payment_status = 'Paid';
        }

        $history = $order->status_history ?? [];
        $history[] = [
            'status' => $status,
            'timestamp' => now()->toISOString(),
            'note' => $request->input('note', "Order status updated to {$status}")
        ];
        $order->status_history = $history;
        $order->save();

        // Dispatch status update email to patron
        OrderMailService::sendOrderStatusChanged($order, $request->input('note'));

        return back()->with('success', "Order #{$order->order_number} status updated to '{$status}'!");
    }

    // ==========================================
    // CUSTOMERS, COUPONS, REVIEWS
    // ==========================================
    public function customers()
    {
        $customers = User::where('role', 'customer')->withCount('orders')->latest()->paginate(15);
        return view('admin.customers.index', compact('customers'));
    }

    public function toggleBlockCustomer($id)
    {
        $user = User::findOrFail($id);
        $user->is_blocked = !$user->is_blocked;
        $user->save();

        $action = $user->is_blocked ? 'blocked' : 'unblocked';
        return back()->with('success', "Customer {$user->name} has been {$action}.");
    }

    public function coupons()
    {
        $coupons = Coupon::latest()->get();
        return view('admin.coupons.index', compact('coupons'));
    }

    public function storeCoupon(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:coupons,code',
            'discount_type' => 'required|in:percentage,fixed,free_shipping',
            'discount_value' => 'required|numeric|min:1',
            'min_order_value' => 'required|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'description' => 'nullable|string'
        ]);

        Coupon::create([
            'code' => strtoupper(trim($validated['code'])),
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'min_order_value' => $validated['min_order_value'],
            'max_discount' => $validated['max_discount'],
            'description' => $validated['description'],
            'is_active' => true
        ]);

        return back()->with('success', "Coupon '{$validated['code']}' created successfully.");
    }

    public function deleteCoupon($id)
    {
        Coupon::findOrFail($id)->delete();
        return back()->with('success', 'Coupon deleted.');
    }

    public function reviews()
    {
        $reviews = Review::with('product')->latest()->paginate(20);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function updateReviewStatus(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $review->status = $request->input('status', 'approved');
        $review->save();

        return back()->with('success', "Review marked as {$review->status}.");
    }

    // ==========================================
    // STORE & COMPANY SETTINGS (Logo, Contact, Social, Announcement)
    // ==========================================
    public function settings()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        // 1. Brand Logo File Upload
        if ($request->hasFile('brandLogo_file')) {
            $file = $request->file('brandLogo_file');
            $targetDir = public_path('uploads/settings');
            if (!file_exists($targetDir)) {
                @mkdir($targetDir, 0777, true);
            }
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($targetDir, $filename);
            Setting::set('brandLogo', '/uploads/settings/' . $filename);
        } elseif ($request->filled('brandLogo_url')) {
            Setting::set('brandLogo', $request->input('brandLogo_url'));
        }

        // 2. Favicon Upload
        if ($request->hasFile('brandFavicon_file')) {
            $file = $request->file('brandFavicon_file');
            $targetDir = public_path('uploads/settings');
            if (!file_exists($targetDir)) {
                @mkdir($targetDir, 0777, true);
            }
            $filename = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($targetDir, $filename);
            Setting::set('brandFavicon', '/uploads/settings/' . $filename);
        }

        // 3. Text Fields
        $fields = [
            'brandName',
            'tagline',
            'aboutText',
            'supportEmail',
            'supportPhone',
            'whatsappNumber',
            'companyAddress',
            'companyName',
            'gstNumber',
            'gstState',
            'gstStateCode',
            'gstRate',
            'instagramUrl',
            'facebookUrl',
            'pinterestUrl',
            'youtubeUrl',
            'freeShippingThreshold',
            'defaultShippingFee',
            'announcementText',
            'announcementLink',
            'footerCopyright'
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                Setting::set($field, $request->input($field));
            }
        }

        Setting::set('announcementEnabled', $request->has('announcementEnabled') ? '1' : '0');

        return back()->with('success', 'Store branding and company details saved successfully.');
    }

    public function showMigrations()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $dbDriver = config('database.default');
        $dbName = DB::connection()->getDatabaseName();

        Artisan::call('migrate:status');
        $statusOutput = trim(Artisan::output());
        $pendingCount = substr_count($statusOutput, 'Pending');

        return view('admin.system.migrate', compact('dbDriver', 'dbName', 'statusOutput', 'pendingCount'));
    }

    public function runMigrations(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $action = $request->input('action', 'migrate');
        $lines = [];

        if ($action === 'migrate') {
            Artisan::call('migrate', ['--force' => true]);
            $lines[] = "=== php artisan migrate --force ===";
            $lines[] = trim(Artisan::output()) ?: 'Nothing to migrate.';
        }

        Artisan::call('view:clear');
        $lines[] = trim(Artisan::output());
        Artisan::call('route:clear');
        $lines[] = trim(Artisan::output());
        Artisan::call('config:clear');
        $lines[] = trim(Artisan::output());

        $output = implode("\n", array_filter($lines));
        $msg = $action === 'migrate'
            ? 'Database migrations and cache clear completed.'
            : 'Application caches cleared successfully.';

        return redirect()->route('admin.migrate')
            ->with('success', $msg)
            ->with('migrate_output', $output);
    }
}
