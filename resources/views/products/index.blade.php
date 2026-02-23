@extends('layouts.app')

@section('content')
<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread"><span><a href="{{ route('home') }}">Home</a></span> / <span>Products</span></p>
            </div>
        </div>
    </div>
</div>

<div class="breadcrumbs-two">
    <div class="container">
        <div class="row">
            <div class="col">
                @php
                    $categoryImages = $category?->images ?? collect();
                @endphp
                @if($categoryImages->count() > 1)
                    <div id="categoryCarousel" class="carousel slide breadcrumbs-carousel" data-ride="carousel">
                        <div class="carousel-inner">
                            @foreach($categoryImages as $idx => $img)
                                <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                    <div class="breadcrumbs-img" style="background-image: url('{{ asset($img->image_path) }}');">
                                        <h2>{{ $category->name ?? 'All Products' }}</h2>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <a class="carousel-control-prev" href="#categoryCarousel" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#categoryCarousel" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                @else
                    @php
                        $fallbackImage = $categoryImages->first()?->image_path ?? 'images/cover-img-1.jpg';
                    @endphp
                    <div class="breadcrumbs-img" style="background-image: url('{{ asset($fallbackImage) }}');">
                        <h2>{{ $category->name ?? 'All Products' }}</h2>
                    </div>
                @endif
                
                <div class="menu text-center">
                    <p>
                        <a href="{{ route('products.index') }}" class="{{ !request('category') ? 'active' : '' }}">New Arrivals</a>
                        @foreach(\App\Models\Category::whereNull('parent_id')->get() as $cat)
                            <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="{{ request('category') == $cat->slug ? 'active' : '' }}">{{ $cat->name }}</a>
                        @endforeach
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="colorlib-product">
    <div class="container products-shell">
        <div class="row">
            <div class="col-lg-3 col-xl-3">
                <aside class="filters-panel">
                    @php
                        /** @var \Illuminate\Support\Collection<int, \App\Models\Brand> $brands */
                        $baseParams = request()->except(['page', 'category', 'subcategory', 'brand']);
                        $priceBaseParams = request()->except(['page', 'min_price', 'max_price']);
                        $selectedMinPrice = request('min_price');
                        $selectedMaxPrice = request('max_price');
                    @endphp
                    <div class="filters-header">
                        <div>
                            <p class="filters-kicker">Filters</p>
                            <h3 class="filters-title">Refine</h3>
                        </div>
                    </div>

                    <div class="filter-card">
                        <h4>Price</h4>
                        <div class="filter-list">
                            <a class="filter-chip {{ !$selectedMinPrice && !$selectedMaxPrice ? 'active' : '' }}"
                                href="{{ route('products.index', $priceBaseParams) }}">
                                All
                            </a>
                            <a class="filter-chip {{ !$selectedMinPrice && (string) $selectedMaxPrice === '1000' ? 'active' : '' }}"
                                href="{{ route('products.index', array_merge($priceBaseParams, ['max_price' => 1000])) }}">
                                Below 1000
                            </a>
                            <a class="filter-chip {{ (string) $selectedMinPrice === '1000' && (string) $selectedMaxPrice === '2000' ? 'active' : '' }}"
                                href="{{ route('products.index', array_merge($priceBaseParams, ['min_price' => 1000, 'max_price' => 2000])) }}">
                                1000 - 2000
                            </a>
                            <a class="filter-chip {{ (string) $selectedMinPrice === '2000' && (string) $selectedMaxPrice === '3000' ? 'active' : '' }}"
                                href="{{ route('products.index', array_merge($priceBaseParams, ['min_price' => 2000, 'max_price' => 3000])) }}">
                                2000 - 3000
                            </a>
                            <a class="filter-chip {{ (string) $selectedMinPrice === '3000' && (string) $selectedMaxPrice === '4000' ? 'active' : '' }}"
                                href="{{ route('products.index', array_merge($priceBaseParams, ['min_price' => 3000, 'max_price' => 4000])) }}">
                                3000 - 4000
                            </a>
                            <a class="filter-chip {{ (string) $selectedMinPrice === '4000' && !$selectedMaxPrice ? 'active' : '' }}"
                                href="{{ route('products.index', array_merge($priceBaseParams, ['min_price' => 4000])) }}">
                                4000+
                            </a>
                        </div>
                    </div>

                    <div class="filter-card">
                        <h4>Category</h4>
                        <div class="filter-list">
                            <a class="filter-chip {{ !$selectedCategory ? 'active' : '' }}"
                                href="{{ route('products.index', $baseParams) }}">
                                All
                            </a>
                            @foreach($categories as $parent)
                                <a class="filter-chip {{ optional($selectedCategory)->id === $parent->id ? 'active' : '' }}"
                                    href="{{ route('products.index', array_merge($baseParams, ['category' => $parent->slug])) }}">
                                    {{ $parent->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="filter-card">
                        <h4>Subcategory</h4>
                        @if($selectedCategory && $subcategories->count())
                            <div class="filter-list">
                                <a class="filter-chip {{ !$selectedSubcategory ? 'active' : '' }}"
                                    href="{{ route('products.index', array_merge($baseParams, ['category' => $selectedCategory->slug])) }}">
                                    All {{ $selectedCategory->name }}
                                </a>
                                @foreach($subcategories as $child)
                                    <a class="filter-chip small {{ optional($selectedSubcategory)->id === $child->id ? 'active' : '' }}"
                                        href="{{ route('products.index', array_merge($baseParams, ['category' => $selectedCategory->slug, 'subcategory' => $child->slug])) }}">
                                        {{ $child->name }}
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="filter-empty">Select a category to view subcategories.</p>
                        @endif
                    </div>

                    <div class="filter-card">
                        <h4>Brand</h4>
                        @if($brands->count())
                            <div class="filter-list">
                                <a class="filter-chip {{ !request('brand') ? 'active' : '' }}"
                                    href="{{ route('products.index', array_merge($baseParams, array_filter(['category' => request('category'), 'subcategory' => request('subcategory')]))) }}">
                                    All Brands
                                </a>
                                @foreach($brands as $brand)
                                    <a class="filter-chip {{ request('brand') == $brand->slug ? 'active' : '' }}"
                                        href="{{ route('products.index', array_merge($baseParams, array_filter(['category' => request('category'), 'subcategory' => request('subcategory'), 'brand' => $brand->slug]))) }}">
                                        {{ $brand->name }}
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="filter-empty">No brands available for selected filters.</p>
                        @endif
                    </div>
                </aside>
            </div>
            <div class="col-lg-9 col-xl-9">
                <div class="row row-pb-md products-grid">
                    
                    @forelse($products as $product)
                    <div class="col-lg-4 mb-4 text-center">
                        <div class="product-entry border">
                            <a href="{{ route('products.show', $product->slug) }}" class="prod-img">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" class="img-fluid" alt="{{ $product->name }}">
                                @elseif($product->images->where('is_primary', true)->first())
                                    <img src="{{ asset($product->images->where('is_primary', true)->first()->image_path) }}" class="img-fluid" alt="{{ $product->name }}">
                                @else
                                    <img src="{{ asset('images/item-1.jpg') }}" class="img-fluid" alt="{{ $product->name }}">
                                @endif
                            </a>
                            <div class="desc">
                                <h2><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h2>
                                @php
                                    $discount = (float) ($product->discount_percent ?? 0);
                                    $discounted = $product->discounted_price ?? $product->base_price;
                                @endphp
                                <span class="price">
                                    <span class="price-new">₹{{ number_format($discounted, 2) }}</span>
                                    @if($discount > 0)
                                        <span class="price-old">₹{{ number_format($product->base_price, 2) }}</span>
                                        <span class="price-badge">{{ rtrim(rtrim(number_format($discount, 2), '0'), '.') }}% OFF</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center">
                        <p>No products found.</p>
                    </div>
                    @endforelse
                </div>
                <div class="row">
                    <div class="col-md-12 text-center">
                        @php /** @var \Illuminate\Pagination\LengthAwarePaginator $products */ @endphp
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




@push('styles')
<style>

    .filter-chip.small {
        font-size: 12px;
        padding: 6px 12px;
        background: #ffffff;
        border-style: dashed;
    }
    .filter-empty {
        margin: 0;
        font-size: 13px;
        color: #64748b;
        line-height: 1.5;
    }

    .products-shell {
        max-width: 1500px;
    }
    .filters-panel {
        background: #eff6ff;
        border-radius: 22px;
        padding: 22px;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        position: sticky;
        top: 110px;
    }
    .filters-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }
    .filters-kicker {
        margin: 0;
        font-size: 11px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #6b7280;
        font-weight: 700;
    }
    .filters-title {
        margin: 4px 0 0;
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
    }
    .filter-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 18px;
        margin-bottom: 16px;
        border: 1px solid #e2e8f0;
    }
    .filter-card h4 {
        margin: 0 0 12px;
        font-size: 14px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #475569;
        font-weight: 700;
    }
    .filter-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .filter-chip {
        display: inline-flex;
        align-items: center;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 13px;
        color: #0f172a;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .filter-chip:hover {
        border-color: #0f172a;
        transform: translateY(-1px);
        text-decoration: none;
    }
    .filter-chip.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .product-entry .prod-img img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        display: block;
    }
    .product-entry .desc {
        padding-left: 0.75em;
        padding-right: 0.75em;
    }
    .price {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .price-new {
        font-weight: 700;
        color: #0f172a;
    }
    .price-old {
        color: #94a3b8;
        text-decoration: line-through;
        font-size: 0.92em;
    }
    .price-badge {
        background: #e0f2fe;
        color: #0f172a;
        font-weight: 700;
        font-size: 0.78em;
        padding: 2px 8px;
        border-radius: 999px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .products-grid {
        row-gap: 32px;
    }
    .products-grid > [class*="col-"] {
        padding-left: 14px;
        padding-right: 14px;
    }
    .breadcrumbs-img {
        border-radius: 18px;
        overflow: hidden;
        min-height: 360px;
    }
    .breadcrumbs-carousel .breadcrumbs-img {
        border-radius: 18px;
        overflow: hidden;
        min-height: 360px;
    }
    @media (min-width: 992px) {
        .colorlib-product > .container {
            max-width: 1500px;
            padding-left: 4px;
            padding-right: 4px;
        }
        .colorlib-product .col-lg-9 {
            padding-left: 4px;
            padding-right: 4px;
        }
        .colorlib-product .col-lg-3 {
            padding-left: 4px;
            padding-right: 4px;
        }
    }
    @media (max-width: 991px) {
        .filters-panel {
            position: static;
            margin-bottom: 24px;
        }
    }
</style>
@endpush
