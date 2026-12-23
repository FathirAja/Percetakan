@php
    $navCategories = \App\Models\Category::orderBy('sort_order')->get();
    $cartCount = \App\Support\CartStore::count();
    $waHref = 'https://wa.me/' . config('forit.sales_wa') . '?text=' . urlencode('Halo Admin ForIT, saya mau tanya cetak.');
@endphp

<header class="sticky top-0 z-40 bg-[#383D48] shadow-[0_6px_18px_rgba(56,61,72,0.22)]" x-data="{ catOpen: false, count: {{ $cartCount }} }" @cart-updated.window="count = $event.detail.count">
    {{-- Desktop single row --}}
    <div class="hidden lg:flex max-w-7xl mx-auto px-6 h-16 items-center gap-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
            <span class="w-9 h-9 rounded-lg bg-[#F44336] text-white font-bold text-lg flex items-center justify-center">F</span>
            <span class="font-bold text-[19px] tracking-tight text-white">ForIT</span>
        </a>

        <div class="relative shrink-0" @click.outside="catOpen = false">
            <button type="button" @click="catOpen = !catOpen"
                class="h-10 px-3 rounded-lg border border-white/25 bg-white/10 text-sm font-medium text-white hover:bg-white/20 flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <span>Kategori</span>
                <svg class="w-4 h-4 text-white/70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="catOpen" x-transition class="absolute left-0 mt-2 w-56 bg-white border border-[#E5E5E5] rounded-xl shadow-lg py-2 z-50" style="display: none;">
                <a href="{{ route('catalog') }}" class="block px-4 py-2 text-sm text-[#212121] hover:bg-[#FFF1EC] hover:text-[#EE4D2D] font-medium">Semua Produk</a>
                @foreach($navCategories as $cat)
                    <a href="{{ route('catalog', ['kategori' => $cat->slug]) }}" class="block px-4 py-2 text-sm text-[#212121] hover:bg-[#FFF1EC] hover:text-[#EE4D2D]">{{ $cat->name }}</a>
                @endforeach
            </div>
        </div>

        <form action="{{ route('catalog') }}" method="GET" class="flex-1">
            <div class="relative">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari stiker vinyl, kartu nama, brosur A5..."
                    class="w-full h-10 pl-4 pr-11 rounded-lg border border-white bg-white text-sm text-[#212121] placeholder-[#6B7280] focus:outline-none focus:border-[#F44336]">
                <button type="submit" aria-label="Cari"
                    class="absolute right-1.5 top-1/2 -translate-y-1/2 w-7 h-7 rounded-md text-[#212121] hover:text-[#F44336] flex items-center justify-center cursor-pointer">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/></svg>
                </button>
            </div>
        </form>

        {{-- Right order: WhatsApp -> Cart -> Masuk --}}
        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ $waHref }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp" title="Chat WhatsApp"
                class="w-9 h-9 rounded-full bg-[#16A34A] hover:bg-[#15803D] text-white flex items-center justify-center">
                <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24"><path d="M12.03 2a9.97 9.97 0 00-8.49 15.22L2 22l4.9-1.48A9.97 9.97 0 1012.03 2zm5.82 14.12c-.25.7-1.43 1.33-1.97 1.4-.52.07-1.18.1-1.9-.12-.44-.14-1-.33-1.72-.64-3.03-1.31-5-4.37-5.15-4.57-.15-.2-1.23-1.64-1.23-3.13 0-1.5.78-2.23 1.06-2.53.28-.3.61-.38.82-.38h.59c.19 0 .45-.07.7.53.26.62.88 2.15.96 2.3.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.53-.15.15-.3.31-.13.61.18.3.78 1.28 1.67 2.08 1.15 1.02 2.12 1.34 2.42 1.49.3.15.48.13.66-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.23.58.36.07.13.07.75-.18 1.45z"/></svg>
            </a>

            <a href="{{ route('cart') }}" aria-label="Keranjang Belanja"
                class="relative w-9 h-9 text-white hover:text-[#F9B5AD] flex items-center justify-center">
                <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span x-show="count > 0" x-text="count" style="display: none;"
                    class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#EE4D2D] text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white"></span>
            </a>

            @auth
                <form action="{{ route('logout') }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    <span class="text-sm font-medium text-white max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                    <button type="submit" class="h-10 px-3.5 rounded-lg border border-white/25 text-sm font-medium text-white hover:bg-white/10 hover:border-[#F9B5AD] cursor-pointer">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="h-10 px-4 rounded-lg border border-white/25 text-sm font-medium text-white hover:bg-white/10 hover:border-[#F9B5AD] flex items-center justify-center">
                    Masuk
                </a>
            @endauth
        </div>
    </div>

    {{-- Mobile header --}}
    <div class="md:hidden bg-[#383D48]">
        <div class="px-4 pt-2 pb-1 flex items-center gap-2 border-b border-white/10">
            <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0 mr-auto">
                <span class="w-9 h-9 rounded-lg bg-[#F44336] text-white font-bold text-base flex items-center justify-center">F</span>
                <span class="font-bold text-lg text-white">ForIT</span>
            </a>

            @auth
                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="h-11 px-3.5 rounded-lg border border-white/25 text-sm font-medium text-white hover:bg-white/10 hover:border-[#F9B5AD] cursor-pointer">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="h-11 px-3.5 rounded-lg border border-white/25 text-sm font-medium text-white hover:bg-white/10 hover:border-[#F9B5AD] flex items-center justify-center shrink-0">
                    Masuk
                </a>
            @endauth

            <a href="{{ $waHref }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp" title="Chat WhatsApp"
                class="w-11 h-11 rounded-lg bg-[#16A34A] hover:bg-[#15803D] text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.03 2a9.97 9.97 0 00-8.49 15.22L2 22l4.9-1.48A9.97 9.97 0 1012.03 2zm5.82 14.12c-.25.7-1.43 1.33-1.97 1.4-.52.07-1.18.1-1.9-.12-.44-.14-1-.33-1.72-.64-3.03-1.31-5-4.37-5.15-4.57-.15-.2-1.23-1.64-1.23-3.13 0-1.5.78-2.23 1.06-2.53.28-.3.61-.38.82-.38h.59c.19 0 .45-.07.7.53.26.62.88 2.15.96 2.3.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.53-.15.15-.3.31-.13.61.18.3.78 1.28 1.67 2.08 1.15 1.02 2.12 1.34 2.42 1.49.3.15.48.13.66-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.23.58.36.07.13.07.75-.18 1.45z"/></svg>
            </a>

            <a href="{{ route('cart') }}" aria-label="Keranjang Belanja"
                class="relative w-11 h-11 rounded-lg border border-white/25 bg-white/10 text-white hover:bg-white/20 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span x-show="count > 0" x-text="count" style="display: none;"
                    class="absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 rounded-full bg-[#EE4D2D] text-white text-[11px] font-bold flex items-center justify-center ring-2 ring-[#383D48]"></span>
            </a>
        </div>

        <div class="px-4 pt-1 pb-2 flex items-center gap-2">
            <form action="{{ route('catalog') }}" method="GET" class="w-full min-w-0">
                <div class="flex h-11 rounded-lg overflow-hidden border border-white bg-white focus-within:border-[#F44336]">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari stiker, kartu nama..."
                        class="flex-1 min-w-0 h-full pl-3.5 text-sm text-[#212121] placeholder-[#6B7280] bg-white focus:outline-none">
                    <button type="submit" aria-label="Cari"
                        class="w-11 h-full bg-[#F44336] hover:bg-[#D73B1C] text-white flex items-center justify-center shrink-0 cursor-pointer">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tablet 2-row header --}}
    <div class="hidden md:block lg:hidden bg-[#383D48]">
        <div class="px-4 sm:px-6 h-16 flex items-center gap-3 border-b border-[#F3F4F6]">
            <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                <span class="w-8 h-8 rounded-lg bg-[#F44336] text-white font-bold text-base flex items-center justify-center">F</span>
                <span class="font-bold text-lg text-white">ForIT</span>
            </a>

            <form action="{{ route('catalog') }}" method="GET" class="flex-1">
                <div class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari stiker, kartu nama..."
                        class="w-full h-10 pl-3.5 pr-10 rounded-lg border border-white/25 bg-white text-sm text-[#212121] placeholder-[#6B7280] focus:outline-none focus:border-[#F44336]">
                    <button type="submit" aria-label="Cari"
                        class="absolute right-1.5 top-1/2 -translate-y-1/2 w-7 h-7 rounded-md text-[#757575] flex items-center justify-center">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/></svg>
                    </button>
                </div>
            </form>

            <a href="{{ route('cart') }}" aria-label="Keranjang"
                class="relative w-10 h-10 shrink-0 rounded-lg border border-white/25 bg-white/10 text-white hover:bg-white/20 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span x-show="count > 0" x-text="count" style="display: none;"
                    class="absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 rounded-full bg-[#EE4D2D] text-white text-[11px] font-bold flex items-center justify-center ring-2 ring-white"></span>
            </a>
        </div>

        <div class="px-4 sm:px-6 h-12 flex items-center justify-between gap-2">
            <div class="flex items-center gap-3">
                <a href="{{ route('catalog') }}" class="h-10 px-3 rounded-lg border border-white/25 text-sm font-medium text-white hover:bg-white/10 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span>Kategori</span>
                </a>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ $waHref }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp" title="Chat WhatsApp"
                    class="w-11 h-11 rounded-lg bg-[#16A34A] hover:bg-[#15803D] text-white flex items-center justify-center">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.03 2a9.97 9.97 0 00-8.49 15.22L2 22l4.9-1.48A9.97 9.97 0 1012.03 2zm5.82 14.12c-.25.7-1.43 1.33-1.97 1.4-.52.07-1.18.1-1.9-.12-.44-.14-1-.33-1.72-.64-3.03-1.31-5-4.37-5.15-4.57-.15-.2-1.23-1.64-1.23-3.13 0-1.5.78-2.23 1.06-2.53.28-.3.61-.38.82-.38h.59c.19 0 .45-.07.7.53.26.62.88 2.15.96 2.3.08.15.13.33.03.53-.1.2-.15.33-.3.5-.15.18-.32.4-.45.53-.15.15-.3.31-.13.61.18.3.78 1.28 1.67 2.08 1.15 1.02 2.12 1.34 2.42 1.49.3.15.48.13.66-.08.18-.2.76-.88.96-1.18.2-.3.4-.25.68-.15.28.1 1.77.83 2.07.98.3.15.5.23.58.36.07.13.07.75-.18 1.45z"/></svg>
                </a>
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="h-10 px-3 rounded-lg border border-white/25 text-sm font-medium text-white hover:bg-white/10">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="h-10 px-3.5 rounded-lg border border-white/25 text-sm font-medium text-white hover:bg-white/10 flex items-center">Masuk</a>
                @endauth
            </div>
        </div>
    </div>
</header>
