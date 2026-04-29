<x-guest-layout>
    <!-- Left Side: Clean Branding -->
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
                    Membangun Masa Depan <br/>
                    Pertanian Inklusif.
                </h1>
                <p class="text-green-50 text-lg font-medium leading-relaxed opacity-90">
                    Sistem pemantauan hidroponik pintar yang dirancang untuk kemudahan akses bagi semua.
                </p>
            </div>

            <!-- Minimal Detail -->
            <div class="mt-8 pt-8 border-t border-white/20 flex items-center space-x-3">
                <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                <span class="text-white text-[10px] font-black uppercase tracking-[0.4em] opacity-70">Powered by IoT</span>
            </div>
        </div>
    </div>

    <!-- Right Side: Login Form -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 md:p-16 bg-white">
        <div class="w-full max-w-[380px]">
            <!-- Mobile Logo -->
            <div class="md:hidden mb-12 flex justify-center text-green-600">
                <x-application-logo />
            </div>

            <div class="mb-10">
                <h2 class="text-3xl font-black text-slate-800 tracking-tight">Selamat Datang</h2>
                <p class="text-slate-400 text-sm mt-2 font-medium">Masuk ke akun pengelola HydroAssist.</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email -->
                <div class="space-y-2">
                    <label for="email" class="text-sm font-bold text-slate-700 ml-1">Email</label>
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                        class="block w-full px-5 py-4 bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-600 transition-all outline-none"
                        placeholder="nama@email.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs font-bold" />
                </div>

                <!-- Password -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center px-1">
                        <label for="password" class="text-sm font-bold text-slate-700">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a class="text-xs font-bold text-green-600 hover:underline" href="{{ route('password.request') }}">
                                Lupa sandi?
                            </a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="block w-full px-5 py-4 bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:bg-white focus:ring-4 focus:ring-green-500/10 focus:border-green-600 transition-all outline-none"
                        placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs font-bold" />
                </div>

                <div class="flex items-center">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer ml-1">
                        <input id="remember_me" type="checkbox" class="rounded-md border-slate-300 text-green-600 shadow-sm focus:ring-0 w-4 h-4 transition" name="remember">
                        <span class="ms-2 text-sm font-medium text-slate-400">Ingat saya</span>
                    </label>
                </div>

                <!-- Login Button -->
                <div class="pt-2">
                    <button type="submit" class="w-full bg-green-600 text-white font-bold py-4 rounded-2xl hover:bg-green-700 transition-all active:scale-[0.98] shadow-xl shadow-green-600/10">
                        Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
