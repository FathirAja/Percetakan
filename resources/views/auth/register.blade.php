<x-layouts.app title="Daftar Akun — ForIT">
    <div class="min-h-[calc(100vh-140px)] grid grid-cols-1 lg:grid-cols-2 bg-[#F5F5F4]">
        <div class="hidden lg:flex flex-col justify-between p-10 bg-gradient-to-br from-[#FF4D2D] to-[#EE4D2D] text-white">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-white text-[#EE4D2D] font-bold text-lg flex items-center justify-center">F</span>
                <span class="font-bold text-xl">ForIT</span>
            </a>
            <div class="space-y-3 max-w-md">
                <h2 class="text-3xl font-bold leading-tight">Partner Cetak Cepat untuk Bisnis Anda</h2>
                <p class="text-sm text-white/90">Simpan alamat pengiriman, histori desain, dan pesan ulang dengan sekali klik.</p>
            </div>
        </div>

        <div class="flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-[420px] bg-white border border-[#E5E5E5] rounded-2xl p-8 space-y-5">
                <div>
                    <h1 class="text-2xl font-bold text-[#212121]">Daftar</h1>
                    <p class="text-sm text-[#757575] mt-1">Buat akun untuk riwayat & status pesanan</p>
                </div>

                @if($errors->any())
                    <div class="bg-[#FEF2F2] border border-[#FECACA] text-[#DC2626] text-xs font-medium px-3.5 py-2.5 rounded-xl">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-[13px] font-semibold text-[#212121] mb-1">Nama Lengkap / Perusahaan</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full h-11 px-3.5 rounded-xl border border-[#E5E5E5] text-sm">
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-[#212121] mb-1">Nomor WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="08xx atau +62"
                            class="w-full h-11 px-3.5 rounded-xl border border-[#E5E5E5] text-sm">
                        <div class="text-xs text-[#757575] mt-1">08xx atau +62</div>
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-[#212121] mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                            class="w-full h-11 px-3.5 rounded-xl border border-[#E5E5E5] text-sm">
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-[#212121] mb-1">Password</label>
                        <input type="password" name="password" required
                            class="w-full h-11 px-3.5 rounded-xl border border-[#E5E5E5] text-sm">
                        <div class="text-xs text-[#757575] mt-1">Minimal 8 karakter</div>
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-[#212121] mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full h-11 px-3.5 rounded-xl border border-[#E5E5E5] text-sm">
                    </div>
                    <label class="flex items-center gap-2.5 text-[13px] text-[#212121] py-1">
                        <input type="checkbox" name="terms" value="1" required class="w-[18px] h-[18px] rounded accent-[#EE4D2D]">
                        <span>Saya menyetujui <span class="text-[#2563EB] font-medium">Syarat & Ketentuan</span></span>
                    </label>
                    <button type="submit" class="w-full h-11 rounded-xl bg-[#EE4D2D] hover:bg-[#D73B1C] text-white text-[15px] font-semibold cursor-pointer">
                        Buat Akun
                    </button>
                </form>

                <div class="text-center space-y-2 pt-2 border-t border-[#F3F4F6] text-[13px] text-[#757575]">
                    <div>Sudah punya akun? <a href="{{ route('login') }}" class="text-[#EE4D2D] font-semibold hover:underline">Masuk</a></div>
                    <div>Belanja tanpa akun? <a href="{{ route('catalog') }}" class="text-[#EE4D2D] font-semibold hover:underline">Lanjut sebagai tamu</a></div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
