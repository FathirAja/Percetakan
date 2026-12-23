<div>
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-5 space-y-5">

    {{-- HERO: dark charcoal anchors the storefront while red marks the buying action. --}}
    <section class="relative bg-[#383D48] rounded-xl overflow-hidden border-b-4 border-[#F44336] shadow-[0_12px_30px_rgba(56,61,72,0.18)]"
        x-data="{
            i: 0, n: {{ $heroSlides->count() }}, t: null,
            go(k) { this.i = k },
            start() {
                if (this.n < 2 || this.t) return;
                this.t = setInterval(() => { this.i = (this.i + 1) % this.n }, 3000);
            },
            stop() { clearInterval(this.t); this.t = null },
            init() {
                this.start();
                this.$el.addEventListener('alpine:destroy', () => this.stop(), { once: true });
            }
        }"
        x-init="init()">

        <div class="grid grid-cols-1 md:grid-cols-12 items-center md:items-stretch lg:items-center">
            <div class="lg:col-span-6 md:col-span-6 p-6 sm:p-10 space-y-4">
                <span class="inline-flex items-center px-3 py-1 rounded-md bg-[#F44336] text-white text-[11px] font-bold tracking-wide">
                    Cetak untuk bisnis yang bergerak
                </span>
                <h1 class="text-[26px] sm:text-[38px] font-bold text-white leading-[1.15] tracking-tight">
                    Ide siap cetak,<br>langsung jadi<br>produk jualan
                </h1>
                <p class="text-sm text-[#CBD5E1] leading-relaxed max-w-md">
                    Dari stiker sampai kartu nama, pilih bahan, jumlah, dan finishing dengan harga yang jelas. Pesan tanpa bolak-balik chat.
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ route('catalog') }}"
                        class="h-11 px-5 rounded-lg bg-[#EE4D2D] hover:bg-[#D73B1C] text-white text-sm font-semibold inline-flex items-center gap-2">
                        Pesan Sekarang
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    <a href="{{ route('track') }}"
                        class="h-11 px-5 rounded-lg border border-white/25 text-white text-sm font-semibold inline-flex items-center gap-2 hover:bg-white/10">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2"/></svg>
                        Lacak Pesanan
                    </a>
                </div>
            </div>

            <div class="hidden md:block lg:col-span-6 md:col-span-6 h-64 sm:h-80 md:h-auto md:min-h-[340px] lg:h-[340px] relative">
                @foreach($heroSlides as $idx => $src)
                    <img src="{{ $src }}" alt="Contoh hasil cetak ForIT" width="800" height="600"
                         @if($idx === 0) fetchpriority="high" @else loading="lazy" @endif
                        x-show="i === {{ $idx }}" x-transition.opacity.duration.500ms
                        class="absolute inset-0 w-full h-full object-cover object-center">
                @endforeach
                <div class="absolute inset-0 bg-gradient-to-r from-[#383D48] via-[#383D48]/25 to-transparent md:block hidden md:-left-[2px] md:-right-[2px]"></div>
            </div>
        </div>

        @if($heroSlides->count() > 1)
            <div class="hidden md:flex absolute bottom-4 left-0 right-0 justify-center gap-1.5">
                @foreach($heroSlides as $idx => $src)
                    <button type="button" @click="go({{ $idx }})" aria-label="Slide {{ $idx + 1 }}"
                        class="w-1.5 h-1.5 rounded-full transition cursor-pointer"
                        :class="i === {{ $idx }} ? 'bg-[#EE4D2D]' : 'bg-white/40'"></button>
                @endforeach
            </div>
        @endif
    </section>

    {{-- SERVICE PROMISES: concrete buying signals, not decorative statistics. --}}
    <section class="hidden md:grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        @foreach([
            ['Kualitas Terjamin', 'Cetak ulang gratis jika hasil meleset', 'bg-[#DCFCE7] text-[#16A34A]', 'check'],
            ['Harga Bersaing', 'Diskon grosir otomatis di kalkulator', 'bg-[#FFEDD5] text-[#EA580C]', 'tag'],
            ['Mudah & Cepat', 'Upload file langsung, selesai 1 hari', 'bg-[#E0E7FF] text-[#4F46E5]', 'bolt'],
            ['Kirim Seluruh Indonesia', 'JNE, J&amp;T, GoSend, dan kurir lainnya', 'bg-[#FFEDD5] text-[#EA580C]', 'truck'],
        ] as [$title, $sub, $tone, $icon])
            <div class="bg-white border border-[#D4D7D4] rounded-lg px-4 py-3.5 flex items-center gap-3 shadow-[0_2px_8px_rgba(56,61,72,0.04)]">
                <span class="w-9 h-9 rounded-lg {{ $tone }} flex items-center justify-center shrink-0">
                    @if($icon === 'check')
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.6 2A9.6 9.6 0 1112 2.4 9.6 9.6 0 0120.6 12z"/></svg>
                    @elseif($icon === 'tag')
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5a2 2 0 011.4.6l7 7a2 2 0 010 2.8l-7 7a2 2 0 01-2.8 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                    @elseif($icon === 'bolt')
                        <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24"><path d="M13 2L4.5 13.5H11l-1 8.5 8.5-11.5H12l1-8.5z"/></svg>
                    @else
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h11v8H3V7zm11 3h4l3 3v2h-7v-5zM7 19a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z"/></svg>
                    @endif
                </span>
                <div class="min-w-0">
                    <div class="text-sm font-bold text-[#212121] truncate">{{ $title }}</div>
                    <div class="text-xs text-[#757575] leading-snug">{!! $sub !!}</div>
                </div>
            </div>
        @endforeach
    </section>

    {{-- KATEGORI PRODUK — panel + scroll strip + progress line --}}
    <section class="bg-white border border-[#D4D7D4] rounded-xl p-5 space-y-4 shadow-[0_3px_14px_rgba(56,61,72,0.05)]"
        x-data="{
            progress: 0, thumbW: 100,
            update() {
                const el = this.$refs.strip;
                const max = el.scrollWidth - el.clientWidth;
                if (max <= 0) { this.thumbW = 100; this.progress = 0; return; }
                this.thumbW = Math.max(20, Math.round((el.clientWidth / el.scrollWidth) * 100));
                this.progress = Math.round((el.scrollLeft / max) * (100 - this.thumbW));
            }
        }" x-init="$nextTick(() => update())" @resize.window="update()">
        <h2 class="text-xl font-bold text-[#212121]">Kategori Produk</h2>

        <div x-ref="strip" @scroll="update()" class="flex gap-3 overflow-x-auto no-scrollbar snap-x snap-mandatory pb-1">
            @foreach($categories as $cat)
                <a href="{{ route('catalog', ['kategori' => $cat->slug]) }}"
                    class="w-[104px] h-[92px] shrink-0 snap-start bg-white border border-[#E5E5E5] hover:border-[#EE4D2D] rounded-xl flex flex-col items-center justify-center gap-2 transition">
                    <span class="w-9 h-9 rounded-lg bg-[#FFF1EC] text-[#EE4D2D] flex items-center justify-center">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    </span>
                    <span class="text-xs font-medium text-[#212121] whitespace-nowrap overflow-hidden text-ellipsis max-w-[92px] text-center">
                        {{ $cat->name }}
                    </span>
                </a>
            @endforeach
        </div>

        <div class="w-full h-[3px] bg-[#E5E5E5] rounded-full overflow-hidden">
            <div class="h-full bg-[#EE4D2D] rounded-full transition-all duration-75"
                :style="`width: ${thumbW}%; margin-left: ${progress}%;`"></div>
        </div>
    </section>

    {{-- PRODUK TERLARIS — panel --}}
    <section class="bg-white border border-[#D4D7D4] rounded-xl p-5 space-y-4 shadow-[0_3px_14px_rgba(56,61,72,0.05)]">
        <div class="flex items-end justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-[#212121]">Produk Terlaris</h2>
                <p class="text-xs text-[#757575] mt-0.5">Pilihan favorit bisnis dan UMKM seluruh Indonesia</p>
            </div>
            <a href="{{ route('catalog') }}" class="text-sm font-semibold text-[#EE4D2D] hover:underline shrink-0">Lihat Katalog</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>
</div>

{{-- CORPORATE BANNER — dark full-bleed --}}
<section class="bg-[#0F172A] mt-5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-base sm:text-lg font-bold text-white">Butuh Penawaran Korporat atau Ukuran Custom?</h3>
            <p class="text-xs text-[#CBD5E1] mt-0.5">Tim CS percetakan kami siap membantu cek file dan hitung harga khusus untuk partai besar.</p>
        </div>
        <a href="https://wa.me/{{ config('forit.sales_wa') }}?text={{ urlencode('Halo ForIT, saya mau minta penawaran korporat / ukuran custom.') }}"
            target="_blank" rel="noopener"
            class="h-10 px-5 rounded-lg bg-[#16A34A] hover:bg-[#15803D] text-white text-sm font-semibold inline-flex items-center gap-2 shrink-0 self-start md:self-auto">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.03 2a9.97 9.97 0 00-8.49 15.22L2 22l4.9-1.48A9.97 9.97 0 1012.03 2z"/></svg>
            Hubungi via WhatsApp
        </a>
    </div>
</section>
</div>
