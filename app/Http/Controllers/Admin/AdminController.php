<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Order;
use App\Models\CategoryImage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'products_count' => Product::count(),
            'users_count' => User::count(),
            'brands_count' => Brand::count(),
            'categories_count' => Category::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function products(Request $request)
    {
        $query = Product::with(['category', 'brand', 'images', 'variants']);

        // Filter by Main Category (Parent)
        if ($request->has('parent_id') && $request->parent_id != '') {
            $parentCategory = Category::find($request->parent_id);
            if ($parentCategory) {
                $categoryIds = $parentCategory->children->pluck('id')->push($parentCategory->id);
                $query->whereIn('category_id', $categoryIds);
            }
        }

        // Filter by Sub Category
        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        
        $mainCategories = Category::whereNull('parent_id')->get();
        
        $subCategories = collect();
        if ($request->has('parent_id') && $request->parent_id != '') {
            $subCategories = Category::where('parent_id', $request->parent_id)->get();
        } else {
            $subCategories = Category::whereNotNull('parent_id')->get();
        }

        return view('admin.products.index', compact('products', 'mainCategories', 'subCategories'));
    }

    public function productCreate()
    {
        $categories = Category::whereNotNull('parent_id')->get();
        $brands = Brand::all();
        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function productStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'base_price' => 'required|numeric',
            'discount_percent' => 'nullable|numeric|min:0|max:90',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'description' => 'nullable|string',
            'images.*' => 'required|file|mimes:jpeg,png,jpg,webp,gif,svg,bmp,tiff,jfif,avif|max:20480',
            'variant_size' => 'required|array|min:1',
            'variant_size.*' => 'required|string|max:50',
            'variant_stock_quantity.*' => 'nullable|integer|min:0',
        ]);

        $product = null;
        DB::transaction(function () use ($request, &$product) {
            $product = Product::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'base_price' => $request->base_price,
                'discount_percent' => $request->discount_percent ?? 10,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
                'description' => $request->description,
                'is_active' => true,
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $imageName = time() . '_' . $index . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('images/products'), $imageName);
                    
                    $imagePath = 'images/products/' . $imageName;
                    
                    // Set first image as main product image
                    if ($index === 0) {
                        $product->update(['image' => $imagePath]);
                    }

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $imagePath,
                        'is_primary' => $index === 0,
                    ]);
                }
            }

            $sizes = $request->input('variant_size', []);
            $stocks = $request->input('variant_stock_quantity', []);
            $mergedVariants = [];

            foreach ($sizes as $i => $size) {
                $normalizedSize = trim((string) $size);
                if ($normalizedSize === '') {
                    continue;
                }
                if (!array_key_exists($normalizedSize, $mergedVariants)) {
                    $mergedVariants[$normalizedSize] = ($stocks[$i] !== null && $stocks[$i] !== '') ? (int) $stocks[$i] : 0;
                }
            }

            $variantIndex = 1;
            foreach ($mergedVariants as $size => $stockQuantity) {
                $skuBase = 'P' . $product->id . '-' . Str::slug($size);
                ProductVariant::create([
                    'product_id' => $product->id,
                    'size' => $size,
                    'sku' => $skuBase . '-' . $variantIndex,
                    'additional_price' => 0,
                    'stock_quantity' => $stockQuantity,
                ]);
                $variantIndex++;
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function productEdit(Product $product)
    {
        $product->load(['images', 'category', 'variants']);
        $mergedVariants = $product->variants
            ->groupBy(fn ($variant) => trim((string) $variant->size))
            ->map(function ($variantsBySize) {
                $variant = $variantsBySize->first();
                return $variant;
            })
            ->values();
        $product->setRelation('variants', $mergedVariants);
        $parentId = $product->category?->parent_id ?? $product->category_id;
        $categories = Category::where('parent_id', $parentId)->get();
        $brands = Brand::all();
        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function productUpdate(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'base_price' => 'required|numeric',
            'discount_percent' => 'nullable|numeric|min:0|max:90',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'description' => 'nullable|string',
            'images.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,svg,bmp,tiff,jfif,avif|max:20480',
            'variant_size' => 'required|array|min:1',
            'variant_size.*' => 'required|string|max:50',
            'variant_stock_quantity.*' => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $product) {
            $product->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'base_price' => $request->base_price,
                'discount_percent' => $request->discount_percent ?? $product->discount_percent ?? 10,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
                'description' => $request->description,
            ]);

            if ($request->hasFile('images')) {
                $hasPrimary = $product->images()->where('is_primary', true)->exists();
                foreach ($request->file('images') as $index => $image) {
                    $imageName = time() . '_' . $index . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('images/products'), $imageName);
                    
                    $imagePath = 'images/products/' . $imageName;

                    // Update main image if no primary exists or it's the first new one
                    if (!$product->image || (!$hasPrimary && $index === 0)) {
                        $product->update(['image' => $imagePath]);
                    }

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $imagePath,
                        'is_primary' => !$hasPrimary && $index === 0,
                    ]);
                }
            }

            $sizes = $request->input('variant_size', []);
            $stocks = $request->input('variant_stock_quantity', []);
            $mergedVariants = [];

            $product->variants()->delete();
            foreach ($sizes as $i => $size) {
                $normalizedSize = trim((string) $size);
                if ($normalizedSize === '') {
                    continue;
                }
                if (!array_key_exists($normalizedSize, $mergedVariants)) {
                    $mergedVariants[$normalizedSize] = ($stocks[$i] !== null && $stocks[$i] !== '') ? (int) $stocks[$i] : 0;
                }
            }

            $variantIndex = 1;
            foreach ($mergedVariants as $size => $stockQuantity) {
                $skuBase = 'P' . $product->id . '-' . Str::slug($size);
                ProductVariant::create([
                    'product_id' => $product->id,
                    'size' => $size,
                    'sku' => $skuBase . '-' . $variantIndex,
                    'additional_price' => 0,
                    'stock_quantity' => $stockQuantity,
                ]);
                $variantIndex++;
            }
        });

        $filters = [
            'parent_id' => $request->input('parent_id'),
            'category_id' => $request->input('category_id_filter'),
            'page' => $request->input('page'),
        ];
        $filters = array_filter($filters, fn ($value) => $value !== null && $value !== '');

        return redirect()->route('admin.products.index', $filters)->with('success', 'Product updated successfully.');
    }

    public function setPrimaryImage(ProductImage $image)
    {
        ProductImage::where('product_id', $image->product_id)->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        Product::where('id', $image->product_id)->update([
            'image' => $image->image_path,
        ]);

        return back()->with('success', 'Primary image updated.');
    }

    public function productImageDestroy(ProductImage $image)
    {
        $productId = $image->product_id;

        if ($image->is_primary) {
            return back()->with('error', 'Primary image cannot be deleted. Set another image as primary first.');
        }

        $remainingCount = ProductImage::where('product_id', $productId)->count();
        if ($remainingCount <= 1) {
            return back()->with('error', 'At least one product image is required.');
        }
        
        // Delete file from public folder
        if (file_exists(public_path($image->image_path))) {
            unlink(public_path($image->image_path));
        }

        $image->delete();

        $primaryImage = ProductImage::where('product_id', $productId)
            ->where('is_primary', true)
            ->first();

        if (!$primaryImage) {
            $primaryImage = ProductImage::where('product_id', $productId)->first();
            if ($primaryImage) {
                $primaryImage->update(['is_primary' => true]);
            }
        }

        Product::where('id', $productId)->update([
            'image' => $primaryImage?->image_path,
        ]);

        return back()->with('success', 'Image deleted successfully.');
    }

    public function productDestroy(Request $request, Product $product)
    {
        $product->delete();
        $filters = [
            'parent_id' => $request->input('parent_id'),
            'category_id' => $request->input('category_id'),
            'page' => $request->input('page'),
        ];
        $filters = array_filter($filters, fn ($value) => $value !== null && $value !== '');

        return redirect()->route('admin.products.index', $filters)->with('success', 'Product deleted successfully.');
    }

    public function categories(Request $request)
    {
        $query = Category::with('parent');

        if ($request->has('main_only') && $request->main_only == '1') {
            $query->whereNull('parent_id');
        }

        $categories = $query->latest()->paginate(10)->withQueryString();
        return view('admin.categories.index', compact('categories'));
    }

    public function categoryCreate()
    {
        $parentCategories = Category::whereNull('parent_id')->get();
        return view('admin.categories.create', compact('parentCategories'));
    }

    public function categoryStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'images.*' => 'nullable|mimes:jpg,jpeg,png,webp,avif|max:5120'
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'parent_id' => $request->parent_id
        ]);

        if ($request->hasFile('images')) {
            $isFirst = true;
            foreach ($request->file('images') as $index => $image) {
                $filename = time() . '_' . $index . '_' . $image->getClientOriginalName();
                $path = 'uploads/categories/' . $filename;
                $image->move(public_path('uploads/categories'), $filename);
                CategoryImage::create([
                    'category_id' => $category->id,
                    'image_path' => $path,
                    'is_primary' => $isFirst,
                    'sort_order' => $index
                ]);
                $isFirst = false;
            }
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function categoryEdit(Category $category)
    {
        $parentCategories = Category::whereNull('parent_id')->where('id', '!=', $category->id)->get();
        $category->load('images');
        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    public function categoryUpdate(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'images.*' => 'nullable|mimes:jpg,jpeg,png,webp,avif|max:5120',
            'remove_images' => 'array',
            'remove_images.*' => 'integer',
            'primary_image' => 'nullable|integer'
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'parent_id' => $request->parent_id
        ]);

        if ($request->filled('remove_images')) {
            $toRemove = CategoryImage::where('category_id', $category->id)
                ->whereIn('id', $request->remove_images)
                ->get()->each(function (CategoryImage $img) {
                $full = public_path($img->image_path);
                if (File::exists($full)) {
                    File::delete($full);
                }
                $img->delete();
            });
        }

        if ($request->hasFile('images')) {
            $existingCount = $category->images()->count();
            foreach ($request->file('images') as $index => $image) {
                $filename = time() . '_' . $index . '_' . $image->getClientOriginalName();
                $path = 'uploads/categories/' . $filename;
                $image->move(public_path('uploads/categories'), $filename);
                CategoryImage::create([
                    'category_id' => $category->id,
                    'image_path' => $path,
                    'is_primary' => $existingCount === 0 && $index === 0,
                    'sort_order' => $existingCount + $index
                ]);
            }
        }

        if ($request->filled('primary_image')) {
            CategoryImage::where('category_id', $category->id)->update(['is_primary' => false]);
            CategoryImage::where('id', $request->primary_image)
                ->where('category_id', $category->id)
                ->update(['is_primary' => true]);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function categoryDestroy(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }

    public function brands()
    {
        $brands = Brand::latest()->paginate(10)->withQueryString();
        return view('admin.brands.index', compact('brands'));
    }

    public function brandCreate()
    {
        return view('admin.brands.create');
    }

    public function brandStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Brand::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->route('admin.brands.index')->with('success', 'Brand created successfully.');
    }

    public function brandEdit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function brandUpdate(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $brand->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->route('admin.brands.index')->with('success', 'Brand updated successfully.');
    }

    public function brandDestroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('admin.brands.index')->with('success', 'Brand deleted successfully.');
    }

    public function orders()
    {
        $orders = Order::with('user')
            ->whereNotIn('order_status', ['canceled', 'cancelled'])
            ->latest()
            ->paginate(10)
            ->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function users()
    {
        $users = User::latest()->paginate(10)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function userDestroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    public function profile()
    {
        $user = auth('admin')->user();
        return view('admin.auth.profile', compact('user'));
    }

    public function userCreate()
    {
        return view('admin.users.create');
    }

    public function userStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }
}
