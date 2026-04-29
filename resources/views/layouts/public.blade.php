<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HydroAssist - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-primary { background-color: #059669; }
        .text-primary { color: #059669; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 selection:bg-green-100 selection:text-green-900">
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-200">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                <div class="flex-shrink-0 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-10 h-10 text-green-600" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C12 2 6 8.5 6 13.5C6 16.8137 8.68629 19.5 12 19.5C15.3137 19.5 18 16.8137 18 13.5C18 8.5 12 2 12 2ZM12 17C10.3431 17 9 15.6569 9 14C9 12.3431 10.3431 11 12 11C13.6569 11 15 12.3431 15 14C15 15.6569 13.6569 17 12 17Z" />
                        <path d="M12 22C12 22 22 22 22 12C22 7 19 4 19 4L17 6C17 6 20 8 20 12C20 17 12 17 12 17V22Z" opacity="0.3"/>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="text-2xl font-bold tracking-tight text-slate-800 leading-none">Hydro<span class="text-green-600">Assist</span></span>
                    <span class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-400 mt-1">Smart Farming</span>
                </div>
            </a>
            
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-sm font-semibold hover:text-green-600 transition {{ request()->routeIs('home') ? 'text-green-600' : 'text-slate-600' }}">Beranda</a>
                <a href="{{ route('tutorial') }}" class="text-sm font-semibold hover:text-green-600 transition {{ request()->routeIs('tutorial') ? 'text-green-600' : 'text-slate-600' }}">Tutorial</a>
                <a href="{{ route('guide') }}" class="text-sm font-semibold hover:text-green-600 transition {{ request()->routeIs('guide') ? 'text-green-600' : 'text-slate-600' }}">Panduan</a>
                <a href="{{ route('plant-status') }}" class="text-sm font-semibold hover:text-green-600 transition {{ request()->routeIs('plant-status') ? 'text-green-600' : 'text-slate-600' }}">Status</a>
            </div>

            <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-7 py-2.5 bg-slate-900 text-white text-sm font-bold rounded-2xl shadow-xl shadow-slate-200 hover:bg-slate-800 hover:-translate-y-0.5 transition-all duration-200">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-7 py-2.5 bg-green-600 text-white text-sm font-bold rounded-2xl shadow-xl shadow-green-200 hover:bg-green-700 hover:-translate-y-0.5 transition-all duration-200">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-6 py-12">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-12">
        <div class="container mx-auto px-6 text-center">
            <p class="text-slate-500 font-medium">&copy; 2026 HydroAssist. Built for Inclusive Excellence.</p>
        </div>
    </footer>
</body>
</html>
