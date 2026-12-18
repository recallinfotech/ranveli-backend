<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Brand;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with(['subCategories' => function ($q) {
                $q->where('is_active', true)->orderBy('sort_order');
            }])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($c) {
                return [
                    'id' => (string)$c->id,
                    'name' => $c->name,
                    'slug' => $c->slug,
                    'description' => $c->description,
                    'image' => $c->image,
                    'bannerImage' => $c->banner_image,
                    'subcategories' => $c->subcategories ?? [],
                    'subCategoriesList' => $c->subCategories->map(function ($sub) {
                        return [
                            'id' => (string)$sub->id,
                            'name' => $sub->name,
                            'slug' => $sub->slug,
                            'image' => $sub->image,
                            'description' => $sub->description,
                            'sortOrder' => (int)$sub->sort_order,
                            'itemCount' => $sub->products()->count(),
                        ];
                    }),
                    'sortOrder' => (int)$c->sort_order,
                    'itemCount' => $c->products()->count()
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Categories retrieved successfully',
            'data' => $categories
        ]);
    }

    public function subcategories(Request $request)
    {
        $query = SubCategory::with('category')->where('is_active', true);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        } elseif ($request->filled('category')) {
            $catSlug = $request->category;
            $query->whereHas('category', function ($q) use ($catSlug) {
                $q->where('slug', $catSlug)->orWhere('id', $catSlug);
            });
        }

        $subcategories = $query->orderBy('sort_order')->get()->map(function ($s) {
            return [
                'id' => (string)$s->id,
                'categoryId' => (string)$s->category_id,
                'categoryName' => $s->category ? $s->category->name : null,
                'categorySlug' => $s->category ? $s->category->slug : null,
                'name' => $s->name,
                'slug' => $s->slug,
                'image' => $s->image,
                'description' => $s->description,
                'sortOrder' => (int)$s->sort_order,
                'itemCount' => $s->products()->count()
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Sub-categories retrieved successfully',
            'data' => $subcategories
        ]);
    }

    public function brands(Request $request)
    {
        $brands = Brand::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($b) {
                return [
                    'id' => (string)$b->id,
                    'name' => $b->name,
                    'slug' => $b->slug,
                    'logo' => $b->logo,
                    'description' => $b->description,
                    'website' => $b->website,
                    'isFeatured' => (bool)$b->is_featured,
                    'sortOrder' => (int)$b->sort_order,
                    'itemCount' => $b->products()->count()
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Brands retrieved successfully',
            'data' => $brands
        ]);
    }
}
