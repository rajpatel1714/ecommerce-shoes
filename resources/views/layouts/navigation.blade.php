<nav x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 50)"
     :class="scrolled ? 'bg-black/95 backdrop-blur-md shadow-xl' : 'bg-gradient-to-b from-black/80 via-black/40 to-transparent'"
     class="fixed top-0 z-50 w-full transition-all duration-500 pb-4">
    
    <!-- Top Row: Logo & Symbols -->
    <div class="max-w-[1440px] mx-auto px-8 h-16 flex items-center justify-between relative">
        <!-- Empty left to balance -->
        <div class="flex-1"></div>

        <!-- Center: Logo -->
        <div class="absolute left-1/2 -translate-x-1/2 top-5">
            <a href="{{ route('home') }}" class="block group">
                <span class="text-2xl md:text-[32px] font-black tracking-[0.2em] text-white uppercase transition-all duration-300 group-hover:tracking-[0.25em]">Superkicks</span>
            </a>
        </div>

        <!-- Right: Symbols -->
        <div class="flex-1 flex items-center justify-end gap-6 pt-1">
            <button class="text-white/90 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
            </button>
            <button class="text-white/90 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" /></svg>
            </button>
            <a href="{{ route('dashboard') }}" class="text-white/90 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
            </a>
            <a href="{{ route('cart.index') }}" class="text-white/90 hover:text-white transition-colors relative group">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" /></svg>
                @php
                    $navCartCount = auth()->check()
                        ? count(auth()->user()->cart_json ?? [])
                        : count(session('cart', []));
                @endphp
                @if($navCartCount > 0)
                    <span class="absolute -top-1 -right-1 bg-red-600 text-[9px] font-black px-1.5 rounded-full ring-2 ring-black group-hover:scale-110 transition-transform">
                        {{ $navCartCount }}
                    </span>
                @endif
            </a>
        </div>
    </div>

    <!-- Bottom Row: Navigation Attributes -->
    <div class="max-w-[1440px] mx-auto px-8 mt-6 flex items-center justify-center overflow-x-auto no-scrollbar">
        <div class="flex items-center gap-10 md:gap-16">
            @php
                $links = [
                    ['label' => 'New Arrivals', 'url' => route('products.index')],
                    ['label' => 'Footwear', 'url' => route('products.index', ['category' => 'footwear'])],
                    ['label' => 'Apparel', 'url' => route('products.index', ['category' => 'apparel'])],
                    ['label' => 'Accessories', 'url' => route('products.index', ['category' => 'accessories'])],
                    ['label' => 'Brands', 'url' => route('products.index')],
                    ['label' => 'Blogs', 'url' => '#'],
                    ['label' => 'Sale', 'url' => route('products.index', ['category' => 'sale']), 'class' => 'text-red-600 font-black'],
                ];
            @endphp
            @foreach($links as $link)
                <a href="{{ $link['url'] }}" 
                   class="text-[11px] md:text-[13px] font-bold uppercase tracking-[0.15em] transition-all duration-300 hover:text-white text-white/70 whitespace-nowrap {{ $link['class'] ?? '' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</nav>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
