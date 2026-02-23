<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function home()
    {
        $products = Product::with(['brand', 'category', 'images'])
            ->where('is_active', true)
            ->latest()
            ->take(16)
            ->get();

        $featuredCategories = Category::whereNull('parent_id')
            ->whereIn('slug', ['men', 'women', 'kids'])
            ->get();
        $brands = Brand::all();

        return view('home', compact('products', 'featuredCategories', 'brands'));
    }

    public function index(Request $request)
    {
        $categories = Category::whereNull('parent_id')->with('children')->get();
        $selectedCategory = null;
        $selectedSubcategory = null;
        $subcategories = collect();

        if ($request->filled('category')) {
            $selectedCategory = $categories->firstWhere('slug', $request->category);
        }

        if ($request->filled('subcategory')) {
            $selectedSubcategory = Category::where('slug', $request->subcategory)
                ->whereNotNull('parent_id')
                ->first();

            if ($selectedSubcategory && (!$selectedCategory || $selectedCategory->id !== $selectedSubcategory->parent_id)) {
                $selectedCategory = $categories->firstWhere('id', $selectedSubcategory->parent_id);
            }
        }

        if ($selectedCategory) {
            $subcategories = $selectedCategory->children;
        }

        $query = Product::with(['brand', 'category', 'images', 'variants'])
            ->where('is_active', true);

        if ($request->filled('brand')) {
            $query->whereHas('brand', function ($q) use ($request) {
                $q->where('slug', $request->brand);
            });
        }

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        if ($selectedSubcategory) {
            $query->where('category_id', $selectedSubcategory->id);
        } elseif ($selectedCategory) {
            $categoryIds = $selectedCategory->children->pluck('id')->push($selectedCategory->id);
            $query->whereIn('category_id', $categoryIds);
        }

        if ($request->has('size')) {
            $query->whereHas('variants', function ($q) use ($request) {
                $q->where('size', $request->size);
            });
        }

        if ($request->has('color')) {
            $query->whereHas('variants', function ($q) use ($request) {
                $q->where('color', $request->color);
            });
        }

        if ($request->has('min_price')) {
            $query->where('base_price', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('base_price', '<=', $request->max_price);
        }

        switch ($request->sort) {
            case 'price_asc':
                $query->orderBy('base_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('base_price', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $products = $query->paginate(12);

        $brandQuery = Product::query()->where('is_active', true);

        if ($selectedSubcategory) {
            $brandQuery->where('category_id', $selectedSubcategory->id);
        } elseif ($selectedCategory) {
            $categoryIds = $selectedCategory->children->pluck('id')->push($selectedCategory->id);
            $brandQuery->whereIn('category_id', $categoryIds);
        }

        $brandIds = $brandQuery->whereNotNull('brand_id')->distinct()->pluck('brand_id');
        $brands = Brand::whereIn('id', $brandIds)->orderBy('name')->get();

        $sizes = \App\Models\ProductVariant::distinct()->pluck('size')->sort();
        $colors = \App\Models\ProductVariant::distinct()->pluck('color')->sort();

        $category = $selectedSubcategory ?? $selectedCategory;
        if ($category) {
            $category->load('images');
        }

        return view('products.index', compact(
            'products',
            'brands',
            'categories',
            'sizes',
            'colors',
            'category',
            'selectedCategory',
            'selectedSubcategory',
            'subcategories'
        ));
    }

    public function show($slug)
    {
        $product = Product::with(['brand', 'category', 'images', 'variants'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $imageCount = $product->images->count();

        return view('products.show', compact('product', 'imageCount'));
    }
}
