@php
    $displayImages = collect();
    if ($product->images->count() > 0) {
        $primary = $product->images->firstWhere('is_primary', true);
        $orderedImages = collect();

        if ($primary) {
            $orderedImages->push($primary->image_path);
        }

        foreach ($product->images as $img) {
            if (!$primary || $img->id !== $primary->id) {
                $orderedImages->push($img->image_path);
            }
        }

        $displayImages = $orderedImages->filter()->values();
    } elseif ($product->image) {
        $displayImages = collect([$product->image]);
    } else {
        $displayImages = collect(['images/item-1.jpg']);
    }
    $totalImages = $displayImages->count();
    $hasVariants = $product->variants->count() > 0;
@endphp

@extends('layouts.app')

@section('content')
@if(session('error'))
    <div class="container mt-3">
        <div class="stock-alert stock-alert-danger">
            {{ session('error') }}
        </div>
    </div>
@endif

<div class="breadcrumbs">
    <div class="container">
        <div class="row">
            <div class="col">
                <p class="bread"><span><a href="{{ route('home') }}">Home</a></span> / <span><a href="{{ route('products.index') }}">Products</a></span> / <span>Product Details</span></p>
            </div>
        </div>
    </div>
</div>

<div class="colorlib-product">
    <div id="product-toast" class="product-toast d-none" role="status" aria-live="polite"></div>
    <div class="container">
        <div class="row row-pb-lg product-detail-wrap">
            <div class="col-sm-8">
                <div class="product-gallery" id="product-gallery">
                    <div class="product-gallery-track" id="product-gallery-track">
                        @foreach($displayImages as $imagePath)
                            <div class="product-gallery-slide">
                                <div class="product-entry border">
                                    <a href="javascript:void(0)" class="prod-img">
                                        <img src="{{ asset($imagePath) }}" class="img-fluid" alt="{{ $product->name }}">
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($totalImages > 1)
                        <button type="button" class="gallery-nav gallery-nav-prev" id="gallery-prev" aria-label="Previous image">
                            &#10094;
                        </button>
                        <button type="button" class="gallery-nav gallery-nav-next" id="gallery-next" aria-label="Next image">
                            &#10095;
                        </button>

                        <div class="gallery-dots" id="gallery-dots">
                            @foreach($displayImages as $imagePath)
                                <button type="button" class="gallery-dot {{ $loop->first ? 'is-active' : '' }}" data-index="{{ $loop->index }}" aria-label="Go to image {{ $loop->iteration }}"></button>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>
            <div class="col-sm-4">
                <div class="product-desc">
                    <h3>{{ $product->name }}</h3>
                    @php
                        $discount = (float) ($product->discount_percent ?? 0);
                        $discounted = $product->discounted_price ?? $product->base_price;
                    @endphp
                    <div class="price-row">
                        <div class="price-group">
                            <span class="price-new">₹{{ number_format($discounted, 2) }}</span>
                            @if($discount > 0)
                                <span class="price-old">₹{{ number_format($product->base_price, 2) }}</span>
                            @endif
                        </div>
                        @if($discount > 0)
                            <span class="price-badge">{{ rtrim(rtrim(number_format($discount, 2), '0'), '.') }}% OFF</span>
                        @endif
                    </div>
                    <div class="rating-row">
                        <span class="rate">
                            <i class="icon-star-full"></i>
                            <i class="icon-star-full"></i>
                            <i class="icon-star-full"></i>
                            <i class="icon-star-full"></i>
                            <i class="icon-star-half"></i>
                            (74 Rating)
                        </span>
                    </div>
                    <p>{{ $product->description }}</p>
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="size-wrap">
                            <div class="block-26 mb-2">
                                <h4>Size</h4>
                                <ul id="size-list">
                                    @php
                                        $sizes = $product->variants->pluck('size')->unique();
                                    @endphp
                                    @foreach($sizes as $size)
                                        <li><a href="javascript:void(0)" class="size-option" data-size="{{ $size }}">{{ $size }}</a></li>
                                    @endforeach
                                </ul>
                                <input type="hidden" name="size" id="selected-size" required>
                                <small id="size-error" class="text-danger d-none">Please select a size.</small>
                            </div>
                            @if(!$hasVariants)
                                <p class="text-muted mb-3">No size options available for this product.</p>
                            @endif
                        </div>
                        <div class="block-26 mb-4">
                            <h4>Quantity</h4>
                        </div>
                        <div class="input-group mb-4">
                            <span class="input-group-btn">
                                <button type="button" class="quantity-left-minus btn" data-type="minus" data-field="">
                                    <i class="icon-minus2"></i>
                                </button>
                            </span>
                            <input type="text" id="quantity" name="quantity" class="form-control input-number" value="1" min="1" max="10">
                            <span class="input-group-btn ml-1">
                                <button type="button" class="quantity-right-plus btn" data-type="plus" data-field="">
                                    <i class="icon-plus2"></i>
                                </button>
                            </span>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 text-center">
                                <p class="addtocart">
                                    <button type="submit" class="btn btn-primary btn-addtocart" {{ $hasVariants ? '' : 'disabled' }} aria-disabled="{{ $hasVariants ? 'false' : 'true' }}">
                                        <i class="icon-shopping-cart"></i> Add to Cart
                                    </button>
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-md-12 pills">
                        <div class="bd-example bd-example-tabs">
                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="pills-description-tab" data-toggle="pill" href="#pills-description" role="tab" aria-controls="pills-description" aria-expanded="true">Description</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-manufacturer-tab" data-toggle="pill" href="#pills-manufacturer" role="tab" aria-controls="pills-manufacturer" aria-expanded="true">Manufacturer</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-review-tab" data-toggle="pill" href="#pills-review" role="tab" aria-controls="pills-review" aria-expanded="true">Review</a>
                                </li>
                            </ul>

                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane border fade show active" id="pills-description" role="tabpanel" aria-labelledby="pills-description-tab">
                                    <p>{{ $product->description }}</p>
                                </div>

                                <div class="tab-pane border fade" id="pills-manufacturer" role="tabpanel" aria-labelledby="pills-manufacturer-tab">
                                    <p>Brand: {{ $product->brand->name }}</p>
                                    <p>Category: {{ $product->category->name }}</p>
                                </div>

                                <div class="tab-pane border fade" id="pills-review" role="tabpanel" aria-labelledby="pills-review-tab">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <h3 class="head">0 Reviews</h3>
                                            <p>Be the first to review this product!</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function(){
        var quantitiy=0;
        $('.quantity-right-plus').click(function(e){
            e.preventDefault();
            var quantity = parseInt($('#quantity').val());
            if (quantity < 10) {
                $('#quantity').val(quantity + 1);
            }
        });

        $('.quantity-left-minus').click(function(e){
            e.preventDefault();
            var quantity = parseInt($('#quantity').val());
            if(quantity>1){
                $('#quantity').val(quantity - 1);
            }
        });

        $('.size-option').click(function(){
            $('.size-option').parent().removeClass('active');
            $(this).parent().addClass('active');
            $('#selected-size').val($(this).data('size'));
        });

        $('form[action="{{ route('cart.add') }}"]').on('submit', function(e){
            const sizeMissing = !$('#selected-size').val();
            if (sizeMissing) {
                e.preventDefault();
                if (sizeMissing) {
                    $('#size-error').removeClass('d-none');
                } else {
                    $('#size-error').addClass('d-none');
                }
                return;
            }

            e.preventDefault();
            $('#size-error').addClass('d-none');

            const form = $(this);
            const submitBtn = form.find('.btn-addtocart');
            submitBtn.prop('disabled', true);

            fetch(form.attr('action'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    product_id: form.find('input[name="product_id"]').val(),
                    size: form.find('input[name="size"]').val(),
                    quantity: form.find('input[name="quantity"]').val()
                })
            })
            .then(async (response) => {
                const data = await response.json().catch(() => ({}));
                if (!response.ok) throw new Error(data.message || 'Unable to add product.');

                const badge = document.querySelector('a[title="Cart"] .neo-badge');
                if (badge && typeof data.cart_count !== 'undefined') {
                    badge.textContent = data.cart_count;
                }

                showProductToast(data.message || 'Product added to cart successfully!', false);
            })
            .catch((err) => {
                showProductToast(err.message || 'Unable to add product.', true);
            })
            .finally(() => {
                submitBtn.prop('disabled', false);
            });
        });
    });

    let productToastTimer = null;
    function showProductToast(message, isError) {
        const toast = document.getElementById('product-toast');
        if (!toast) return;

        toast.textContent = message;
        toast.classList.remove('d-none', 'toast-success', 'toast-error');
        toast.classList.add(isError ? 'toast-error' : 'toast-success');

        clearTimeout(productToastTimer);
        productToastTimer = setTimeout(() => {
            toast.classList.add('d-none');
        }, 2200);
    }

    function initProductGallery() {
        const gallery = document.getElementById('product-gallery');
        const track = document.getElementById('product-gallery-track');
        if (!gallery || !track) return;

        const slides = Array.from(track.querySelectorAll('.product-gallery-slide'));
        if (slides.length <= 1) return;

        const prevBtn = document.getElementById('gallery-prev');
        const nextBtn = document.getElementById('gallery-next');
        const dots = Array.from(document.querySelectorAll('.gallery-dot'));
        let currentIndex = 0;
        let touchStartX = 0;
        let touchEndX = 0;

        const render = () => {
            track.style.transform = `translateX(-${currentIndex * 100}%)`;
            dots.forEach((dot, idx) => {
                dot.classList.toggle('is-active', idx === currentIndex);
            });
        };

        const goTo = (index) => {
            currentIndex = (index + slides.length) % slides.length;
            render();
        };

        prevBtn?.addEventListener('click', () => goTo(currentIndex - 1));
        nextBtn?.addEventListener('click', () => goTo(currentIndex + 1));

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                goTo(parseInt(dot.dataset.index || '0', 10));
            });
        });

        track.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].clientX;
        }, { passive: true });

        track.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].clientX;
            const delta = touchStartX - touchEndX;
            if (Math.abs(delta) < 45) return;
            if (delta > 0) {
                goTo(currentIndex + 1);
            } else {
                goTo(currentIndex - 1);
            }
        }, { passive: true });
    }

    document.addEventListener('DOMContentLoaded', initProductGallery);
</script>
<style>
    .stock-alert {
        font-size: 24px;
        font-weight: 800;
        line-height: 1.35;
        border-radius: 12px;
        padding: 14px 18px;
    }
    .stock-alert-danger {
        color: #fff;
        background: #dc2626;
        border: 2px solid #991b1b;
    }
    .product-gallery {
        position: relative;
        overflow: hidden;
        border-radius: 14px;
    }
    .product-gallery-track {
        display: flex;
        transition: transform .32s ease;
        will-change: transform;
    }
    .product-gallery-slide {
        min-width: 100%;
    }
    .product-gallery-slide .product-entry {
        height: auto !important;
        min-height: 0 !important;
        margin-bottom: 0;
        padding: 0;
        border-radius: 14px;
        overflow: hidden;
    }
    .product-gallery-slide .prod-img {
        display: block;
        height: auto !important;
        background: transparent !important;
    }
    .product-gallery-slide img {
        width: 100%;
        height: 620px;
        object-fit: cover;
        display: block;
    }
    .gallery-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 42px;
        height: 42px;
        border-radius: 999px;
        border: 1px solid rgba(15, 23, 42, 0.14);
        background: rgba(255, 255, 255, 0.92);
        color: #0f172a;
        font-size: 22px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
        cursor: pointer;
    }
    .gallery-nav-prev {
        left: 14px;
    }
    .gallery-nav-next {
        right: 14px;
    }
    .gallery-dots {
        position: absolute;
        left: 50%;
        bottom: 14px;
        transform: translateX(-50%);
        display: inline-flex;
        gap: 8px;
        z-index: 2;
    }
    .gallery-dot {
        width: 9px;
        height: 9px;
        border-radius: 999px;
        border: 0;
        background: rgba(255, 255, 255, 0.65);
        cursor: pointer;
        padding: 0;
    }
    .gallery-dot.is-active {
        background: #ffffff;
        width: 24px;
    }
    .single-product-image img {
        width: 100%;
        height: auto;
    }
    .btn-addtocart:disabled,
    .btn-addtocart[aria-disabled="true"] {
        opacity: 1;
        cursor: not-allowed;
        filter: none;
    }
    .block-26 ul li.active a {
        background: #111827;
        color: #ffffff;
        border: 1px solid #111827;
    }
    .block-26 ul li a:hover {
        background: #111827;
        color: #fff;
        border: 1px solid #111827;
    }
    .product-desc .block-26 {
        margin-bottom: 14px;
    }
    .product-desc .input-group {
        margin-bottom: 18px;
    }
    .price-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 6px;
    }
    .price-group {
        display: inline-flex;
        align-items: baseline;
        gap: 10px;
    }
    .price-new {
        font-weight: 700;
        color: #0f172a;
        font-size: 1.2rem;
    }
    .price-old {
        color: #b6c0d0;
        text-decoration: line-through;
        font-size: 0.78rem;
        font-weight: 500;
    }
    .price-badge {
        background: #111827;
        color: #e2e8f0;
        font-weight: 700;
        font-size: 0.68rem;
        padding: 4px 12px;
        border-radius: 999px;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }
    .rating-row .rate {
        color: #475569;
        font-size: 0.9rem;
    }
    .product-toast {
        position: fixed;
        top: 88px;
        right: 20px;
        z-index: 2200;
        min-width: 280px;
        max-width: 360px;
        border-radius: 12px;
        padding: 12px 14px;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.24);
        animation: toastIn .2s ease;
    }
    .product-toast.toast-success {
        background: #16a34a;
    }
    .product-toast.toast-error {
        background: #dc2626;
    }
    @keyframes toastIn {
        from {
            transform: translateY(-8px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
</style>
@endpush
