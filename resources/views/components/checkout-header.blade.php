<header class="sticky top-0 z-40 h-14 bg-[#383D48] shadow-[0_6px_18px_rgba(56,61,72,0.22)] px-4 lg:px-8 grid grid-cols-3 items-center">
    <div>
        <a href="{{ route('cart') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-white hover:text-[#F9B5AD] min-h-11">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            <span class="hidden sm:inline">Kembali ke Keranjang</span>
            <span class="sm:hidden">Keranjang</span>
        </a>
    </div>
    <div class="text-center font-semibold text-base text-white truncate">
        Checkout Pesanan
    </div>
    <div class="flex justify-end">
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-[#16A34A] text-white text-xs font-semibold">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 5-3.5 9-7 9s-7-4-7-9V7l7-4z"/></svg>
            Aman
        </span>
    </div>
</header>
