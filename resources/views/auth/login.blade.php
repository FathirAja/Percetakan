<x-layouts.app title="Masuk — ForIT">
    <div class="min-h-[calc(100vh-140px)] grid grid-cols-1 lg:grid-cols-2 bg-[#F5F5F4]">
        <div class="hidden lg:flex flex-col justify-between p-10 bg-gradient-to-br from-[#FF4D2D] to-[#EE4D2D] text-white">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-white text-[#EE4D2D] font-bold text-lg flex items-center justify-center">F</span>
                <span class="font-bold text-xl">ForIT</span>
            </a>
            <div class="space-y-3 max-w-md">
                <h2 class="text-3xl font-bold leading-tight">Partner Cetak Cepat untuk Bisnis Anda</h2>
                <p class="text-sm text-white/90">Pantau status file desain, histori order ulang, dan nota pajak lebih rapi dalam satu akun.</p>
            </div>
        </div>

        <div class="flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-[420px] bg-white border border-[#E5E5E5] rounded-2xl p-8 space-y-6">
                <div>
                    <h1 class="text-2xl font-bold text-[#212121]">Masuk</h1>
                    <p class="text-sm text-[#757575] mt-1">Masuk untuk melanjutkan pesananmu</p>
                </div>

                @if($errors->any())
                    <div class="bg-[#FEF2F2] border border-[#FECACA] text-[#DC2626] text-xs font-medium px-3.5 py-2.5 rounded-xl">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[13px] font-semibold text-[#212121] mb-1.5">Email atau Nomor WhatsApp</label>
                        <input type="text" name="login" value="{{ old('login') }}" required placeholder="nama@email.com atau 08xx"
                            class="w-full h-11 px-3.5 rounded-xl border border-[#E5E5E5] text-sm text-[#212121] placeholder-[#9CA3AF] focus:outline-none focus:border-[#EE4D2D]">
                    </div>
                    <div>
                        <label class="block text-[13px] font-semibold text-[#212121] mb-1.5">Password</label>
                        <input type="password" name="password" required
                            class="w-full h-11 px-3.5 rounded-xl border border-[#E5E5E5] text-sm text-[#212121] focus:outline-none focus:border-[#EE4D2D]">
                    </div>
                    <label class="flex items-center gap-2 text-[13px] text-[#212121]">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded accent-[#EE4D2D]">
                        <span>Ingat saya</span>
                    </label>
                    <button type="submit" class="w-full h-11 rounded-xl bg-[#EE4D2D] hover:bg-[#D73B1C] text-white text-[15px] font-semibold cursor-pointer">
                        Masuk
                    </button>
                </form>

                <div class="text-center space-y-2 pt-2 border-t border-[#F3F4F6] text-[13px] text-[#757575]">
                    <div>Belum punya akun? <a href="{{ route('register') }}" class="text-[#EE4D2D] font-semibold hover:underline">Daftar</a></div>
                    <div>Belanja tanpa akun? <a href="{{ route('catalog') }}" class="text-[#EE4D2D] font-semibold hover:underline">Lanjut sebagai tamu</a></div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
