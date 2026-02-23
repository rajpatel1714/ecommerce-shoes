@extends('layouts.app')

@section('content')

<!-- HERO SECTION -->
<section class="bg-gray-50">
    <div class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
        
        <!-- Left -->
        <div>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight">
                Shoes you'll love. <br>
                Comfort you'll feel.
            </h1>

            <p class="mt-4 text-gray-600 text-lg">
                Discover top brands, latest sneakers & everyday comfort.
            </p>

            <div class="mt-6 flex gap-4">
                <a href="#" class="px-6 py-3 bg-black text-white rounded-lg hover:bg-gray-800">
                    Shop Men
                </a>
                <a href="#" class="px-6 py-3 bg-white border border-gray-300 rounded-lg hover:bg-gray-100">
                    Shop Women
                </a>
            </div>
        </div>

        <!-- Right -->
        <div>
            <img 
                src="https://images.unsplash.com/photo-1542291026-7eec264c27ff"
                class="rounded-xl shadow-lg w-full"
                alt="Shoes"
            >
        </div>

    </div>
</section>

<!-- CATEGORY STRIP -->
<section class="bg-white border-t">
    <div class="max-w-7xl mx-auto px-6 py-8 flex gap-6 overflow-x-auto">
        @foreach(['Women','Men','Kids','Sneakers','Sale'] as $cat)
            <a href="#" class="flex-shrink-0 px-6 py-3 bg-gray-100 rounded-full text-gray-700 hover:bg-black hover:text-white transition">
                {{ $cat }}
            </a>
        @endforeach
    </div>
</section>

<!-- PRODUCT GRID (PLACEHOLDER) -->
<section class="max-w-7xl mx-auto px-6 py-16">
    <h2 class="text-2xl font-bold mb-8">Trending Now</h2>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        @for($i = 1; $i <= 8; $i++)
            <div class="bg-white rounded-xl shadow hover:shadow-lg transition">
                <img 
                    src="https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77"
                    class="rounded-t-xl h-48 w-full object-cover"
                >
                <div class="p-4">
                    <h3 class="font-semibold">Running Shoes</h3>
                    <p class="text-gray-500 text-sm">Nike</p>
                    <p class="mt-2 font-bold">₹4,999</p>
                </div>
            </div>
        @endfor
    </div>
</section>

@endsection
