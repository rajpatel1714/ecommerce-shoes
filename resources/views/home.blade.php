@extends('layouts.app')

@section('content')
<aside id="colorlib-hero">
    <div class="flexslider">
        <ul class="slides">
            <li style="background-image: url({{ asset('images/img_bg_1.jpg') }});">
                <div class="overlay"></div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6 offset-sm-3 text-center slider-text">
                            <div class="slider-text-inner">
                                <div class="desc">
                                    <h1 class="head-1">Men's</h1>
                                    <h2 class="head-2">Shoes</h2>
                                    <h2 class="head-3">Collection</h2>
                                    <p class="category"><span>New trending shoes</span></p>
                                    <p><a href="{{ route('products.index', ['category' => 'men']) }}" class="btn btn-primary">Shop Collection</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
            <li style="background-image: url({{ asset('images/img_bg_2.jpg') }});">
                <div class="overlay"></div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6 offset-sm-3 text-center slider-text">
                            <div class="slider-text-inner">
                                <div class="desc">
                                    <h1 class="head-1">Huge</h1>
                                    <h2 class="head-2">Sale</h2>
                                    <h2 class="head-3"><strong class="font-weight-bold">50%</strong> Off</h2>
                                    <p class="category"><span>Big sale sandals</span></p>
                                    <p><a href="{{ route('products.index') }}" class="btn btn-primary">Shop Collection</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
            <li style="background-image: url({{ asset('images/img_bg_3.jpg') }});">
                <div class="overlay"></div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6 offset-sm-3 text-center slider-text">
                            <div class="slider-text-inner">
                                <div class="desc">
                                    <h1 class="head-1">New</h1>
                                    <h2 class="head-2">Arrival</h2>
                                    <h2 class="head-3">up to <strong class="font-weight-bold">30%</strong> off</h2>
                                    <p class="category"><span>New stylish shoes for men</span></p>
                                    <p><a href="{{ route('products.index') }}" class="btn btn-primary">Shop Collection</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</aside>
<div class="colorlib-intro">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 text-center">
                <h2 class="intro">It started with a simple idea: Create quality, well-designed products that I wanted myself.</h2>
            </div>
        </div>
    </div>
</div>
<div class="colorlib-product">
    <div class="container-fluid">
        <div class="row">
            @foreach($featuredCategories as $category)
            <div class="col-sm-4 text-center">
                <div class="featured">
                    @php
                        $imagePath = 'images/' . strtolower($category->name) . '.jpg';
                        $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : asset('images/cover-img-1.jpg');
                    @endphp
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="featured-img" style="background-image: url({{ $imageUrl }});"></a>
                    <div class="desc">
                        <h2><a href="{{ route('products.index', ['category' => $category->slug]) }}">Shop {{ $category->name }}'s Collection</a></h2>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="colorlib-product">
    <div class="container">
        <div class="row">
            <div class="col-sm-8 offset-sm-2 text-center colorlib-heading">
                <h2>Best Sellers</h2>
            </div>
        </div>
        <div class="row row-pb-md">
            @foreach($products as $product)
            <div class="col-lg-3 mb-4 text-center">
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
            @endforeach
        </div>
        <div class="row">
            <div class="col-md-12 text-center">
                <p><a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Shop All Products</a></p>
            </div>
        </div>
    </div>
</div>

<div class="colorlib-partner">
    <div class="container">
        <div class="row">
            <div class="col-sm-8 offset-sm-2 text-center colorlib-heading colorlib-heading-sm">
                <h2>Trusted Partners</h2>
            </div>
        </div>
        <div class="row">
            @foreach(collect($brands)->take(5) as $index => $brand)
            <div class="col partner-col text-center">
                @php
                    $brandImage = 'images/brand-' . ($index + 1) . '.jpg';
                    $brandImageUrl = file_exists(public_path($brandImage)) ? asset($brandImage) : asset('images/brand-1.jpg');
                @endphp
                <img src="{{ $brandImageUrl }}" class="img-fluid" alt="{{ $brand->name }}">
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .colorlib-product .featured {
        max-width: 420px;
        margin: 0 auto;
    }
    .colorlib-product .featured .featured-img {
        display: block;
        width: 100%;
        height: 320px;
        background-size: cover;
        background-position: center;
        border-radius: 8px;
    }
    .colorlib-product .featured .desc h2 {
        text-align: center;
    }
    .price {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: center;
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
</style>
@endpush
