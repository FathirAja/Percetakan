<footer class="bg-[#383D48] text-white mt-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

        {{-- Brand + contact --}}
        <div class="space-y-3">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-[#F44336] text-white font-bold flex items-center justify-center">F</span>
                <span class="font-bold text-lg text-white">ForIT</span>
            </div>
            <div class="text-xs font-semibold text-[#F9B5AD] uppercase tracking-wide">Kontak</div>
            <ul class="space-y-1 text-[13px] text-[#F1F1EF]">
                <li>Sales: {{ config('forit.sales_phone') }}</li>
                <li>Customer Support: {{ config('forit.support_phone') }}</li>
                <li><a href="mailto:{{ config('forit.email') }}" class="hover:text-[#EE4D2D]">{{ config('forit.email') }}</a></li>
                <li><a href="https://wa.me/{{ config('forit.sales_wa') }}" target="_blank" class="hover:text-[#EE4D2D]">Instagram</a></li>
            </ul>
            <div class="text-xs font-semibold text-[#F9B5AD] uppercase tracking-wide pt-2">Alamat Workshop</div>
            <p class="text-[13px] text-[#F1F1EF] leading-relaxed">{{ config('forit.address') }}</p>
        </div>

        {{-- Menu --}}
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-white">Menu Pelanggan</h3>
            <ul class="space-y-2 text-[13px] text-[#F1F1EF]">
                <li><a href="{{ route('catalog') }}" class="hover:text-[#EE4D2D]">Semua Produk</a></li>
                <li><a href="{{ route('track') }}" class="hover:text-[#EE4D2D]">Lacak Pesanan</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-[#EE4D2D]">Masuk / Daftar</a></li>
                <li><a href="#" class="hover:text-[#EE4D2D]">Syarat &amp; Ketentuan</a></li>
            </ul>
        </div>

        {{-- Payment --}}
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-white">Metode Pembayaran</h3>
            <div class="flex flex-wrap gap-2">
                @foreach(['QRIS', 'BCA VA', 'Mandiri', 'GoPay', 'OVO'] as $method)
                    <span class="px-2.5 py-1 rounded-md border border-white/25 bg-white bg-white text-[11px] font-semibold text-[#383D48]">{{ $method }}</span>
                @endforeach
            </div>
            <p class="text-xs text-[#D4D7D4] leading-relaxed pt-1">Pembayaran diverifikasi otomatis. Invoice tersedia di halaman lacak pesanan.</p>
        </div>

        {{-- Social --}}
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-white">Ikuti Kami</h3>
            <div class="flex items-center gap-2">
                <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-full border border-white/25 bg-white text-[#383D48] hover:border-[#F44336] hover:text-[#F44336] flex items-center justify-center">
                    <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.2c3.2 0 3.6 0 4.85.07 1.17.05 1.8.25 2.22.42.56.22.96.48 1.38.9.42.42.68.82.9 1.38.17.42.37 1.05.42 2.22.06 1.25.07 1.64.07 4.81s-.01 3.56-.07 4.81c-.05 1.17-.25 1.8-.42 2.22-.22.56-.48.96-.9 1.38-.42.42-.82.68-1.38.9-.42.17-1.05.37-2.22.42-1.25.06-1.64.07-4.85.07s-3.6-.01-4.85-.07c-1.17-.05-1.8-.25-2.22-.42a3.8 3.8 0 01-1.38-.9 3.8 3.8 0 01-.9-1.38c-.17-.42-.37-1.05-.42-2.22C2.21 15.56 2.2 15.17 2.2 12s.01-3.56.07-4.81c.05-1.17.25-1.8.42-2.22.22-.56.48-.96.9-1.38.42-.42.82-.68 1.38-.9.42-.17 1.05-.37 2.22-.42C8.4 2.21 8.8 2.2 12 2.2zm0 1.8c-3.14 0-3.5.01-4.73.07-.94.04-1.4.2-1.72.33-.43.17-.74.37-1.06.69-.32.32-.52.63-.69 1.06-.13.32-.29.78-.33 1.72C3.41 8.5 3.4 8.86 3.4 12s.01 3.5.07 4.73c.04.94.2 1.4.33 1.72.17.43.37.74.69 1.06.32.32.63.52 1.06.69.32.13.78.29 1.72.33 1.23.06 1.59.07 4.73.07s3.5-.01 4.73-.07c.94-.04 1.4-.2 1.72-.33.43-.17.74-.37 1.06-.69.32-.32.52-.63.69-1.06.13-.32.29-.78.33-1.72.06-1.23.07-1.59.07-4.73s-.01-3.5-.07-4.73c-.04-.94-.2-1.4-.33-1.72a2.85 2.85 0 00-.69-1.06 2.85 2.85 0 00-1.06-.69c-.32-.13-.78-.29-1.72-.33C15.5 4.01 15.14 4 12 4zm0 3.1a4.9 4.9 0 110 9.8 4.9 4.9 0 010-9.8zm0 1.8a3.1 3.1 0 100 6.2 3.1 3.1 0 000-6.2zm5.1-2.3a1.15 1.15 0 110 2.3 1.15 1.15 0 010-2.3z"/></svg>
                </a>
                <a href="#" aria-label="Facebook" class="w-9 h-9 rounded-full border border-white/25 bg-white text-[#383D48] hover:border-[#F44336] hover:text-[#F44336] flex items-center justify-center">
                    <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5 21v-7.2h2.4l.36-2.8H13.5V9.3c0-.81.22-1.36 1.38-1.36h1.47V5.44c-.25-.03-1.12-.1-2.13-.1-2.1 0-3.55 1.28-3.55 3.64v2.02H8.25v2.8h2.42V21h2.83z"/></svg>
                </a>
                <a href="#" aria-label="TikTok" class="w-9 h-9 rounded-full border border-white/25 bg-white text-[#383D48] hover:border-[#F44336] hover:text-[#F44336] flex items-center justify-center">
                    <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24"><path d="M16.5 3h-2.6v11.2a2.6 2.6 0 11-2.6-2.6c.24 0 .47.03.7.09V9.1a5.2 5.2 0 105 5.2V8.6a6 6 0 003.4 1.05V7.05A3.6 3.6 0 0116.5 3z"/></svg>
                </a>
            </div>
            <p class="text-xs text-[#D4D7D4]">{{ config('forit.instagram') }}</p>
        </div>
    </div>

    <div class="border-t border-white/15 bg-[#2B2F38]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#D4D7D4]">
            <span>© {{ date('Y') }} {{ config('forit.company') }}. Hak cipta dilindungi.</span>
            <span>Harga transparan · Cetak berkualitas · Kirim tepat waktu</span>
        </div>
    </div>
</footer>
