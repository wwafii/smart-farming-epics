<x-guest-layout>
    <!-- Left Side: Clean Branding (Consistent with Login) -->
    <div class="hidden md:flex md:w-1/2 bg-green-600 items-center justify-center p-20 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute top-0 left-0 w-64 h-64 bg-white/5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white/5 rounded-full translate-x-1/3 translate-y-1/3"></div>

        <div class="relative z-10 w-full max-w-sm">
            <!-- Simplified Logo Area -->
            <div class="mb-12">
                <div class="text-white scale-[1.5] origin-left brightness-0 invert">
                    <x-application-logo />
                </div>
            </div>
            
            <!-- Clean Typography Hierarchy -->
            <div class="space-y-6">
                <h1 class="text-5xl font-black text-white tracking-tight leading-tight">
                    Mulai Perjalanan <br/>
                    Inklusif Anda.
                </h1>
                <p class="text-green-50 text-lg font-medium leading-relaxed opacity-90">
                    Daftar sekarang untuk mulai mengelola sistem hidroponik pintar dengan kemudahan akses penuh.
                </p>
            </div>

            <!-- Minimal Detail -->
            <div class="mt-8 pt-8 border-t border-white/20 flex items-center space-x-3">
                <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                <span class="text-white text-[10px] font-black uppercase tracking-[0.4em] opacity-70">Powered by IoT</span>
            </div>
        </div>
    </div>

    <!-- Right Side: Register Form -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 md:p-16 bg-white">
        <div class="w-full max-w-[420px]">
            <!-- Mobile Logo -->
            <div class="md:hidden mb-12 flex justify-center text-green-600">
                <x-application-logo />
            </div>

            <div class="mb-10">
                <h2 class="text-3xl font-black text-slate-800 tracking-tight">Buat Akun Baru</h2>
                <p class="text-slate-400 text-sm mt-2 font-medium">Lengkapi data untuk bergabung sebagai pengelola.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Name -->
                <div class="space-y-2">
                    <label for="name" class="text-sm font-bold text-slate-700 ml-1">Nama Lengkap</label>
                    <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                        class="block w-full px-5 py-4 bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-600 transition-all outline-none"
                        placeholder="Nama lengkap Anda">
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-xs font-bold" />
                </div>

                <!-- Email Address -->
                <div class="space-y-2">
                    <label for="email" class="text-sm font-bold text-slate-700 ml-1">Email</label>
                    <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                        class="block w-full px-5 py-4 bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-600 transition-all outline-none"
                        placeholder="nama@email.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs font-bold" />
                </div>

                <!-- Password -->
                <div class="space-y-2">
                    <label for="password" class="text-sm font-bold text-slate-700 ml-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        class="block w-full px-5 py-4 bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-600 transition-all outline-none"
                        placeholder="Min. 8 karakter">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs font-bold" />
                </div>

                <!-- Confirm Password -->
                <div class="space-y-2">
                    <label for="password_confirmation" class="text-sm font-bold text-slate-700 ml-1">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        class="block w-full px-5 py-4 bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-600 transition-all outline-none"
                        placeholder="Ulangi kata sandi">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-xs font-bold" />
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-green-600 text-white font-bold py-4 rounded-2xl hover:bg-green-700 transition-all active:scale-[0.98] shadow-xl shadow-green-600/10">
                        Daftar Akun
                    </button>
                </div>

                <!-- Login Link -->
                <div class="text-center pt-8 border-t border-slate-50 mt-4">
                    <p class="text-sm text-slate-400 font-medium">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-green-600 font-bold hover:underline ml-1">Masuk</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>