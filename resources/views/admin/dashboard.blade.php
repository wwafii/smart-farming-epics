<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-green-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <!-- pH Card -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center">
                                 <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            </div>
                            <span class="text-slate-400 text-xs font-black uppercase tracking-[0.2em]">pH Air</span>
                        </div>
                        <p class="text-4xl font-black text-slate-800 mb-4">{{ number_format($stats['latest_ph'], 1) }}</p>
                    </div>
                    
                    <div class="px-4 py-3 rounded-2xl text-center {{ str_contains($stats['ph_color'], 'green') ? 'bg-green-50' : 'bg-red-50' }}">
                        <p class="text-sm font-black uppercase tracking-widest {{ $stats['ph_color'] }}">
                            {{ $stats['ph_status'] }}
                        </p>
                    </div>
                </div>

                <!-- Suhu Card -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center">
                                 <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            </div>
                            <span class="text-slate-400 text-xs font-black uppercase tracking-[0.2em]">Suhu</span>
                        </div>
                        <p class="text-4xl font-black text-slate-800 mb-4">{{ number_format($stats['latest_temp'], 1) }}°C</p>
                    </div>

                    <div class="px-4 py-3 rounded-2xl text-center {{ str_contains($stats['temp_color'], 'blue') ? 'bg-blue-50' : 'bg-red-50' }}">
                        <p class="text-sm font-black uppercase tracking-widest {{ $stats['temp_color'] }}">
                            {{ $stats['temp_status'] }}
                        </p>
                    </div>
                </div>

                <!-- Nutrisi Card -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center">
                                 <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                            </div>
                            <span class="text-slate-400 text-xs font-black uppercase tracking-[0.2em]">Nutrisi</span>
                        </div>
                        <p class="text-4xl font-black text-slate-800 mb-4">{{ number_format($stats['latest_tds'], 0) }} <span class="text-sm font-bold text-slate-400">PPM</span></p>
                    </div>

                    <div class="px-4 py-3 rounded-2xl text-center {{ str_contains($stats['tds_color'], 'purple') ? 'bg-purple-50' : 'bg-red-50' }}">
                        <p class="text-sm font-black uppercase tracking-widest {{ $stats['tds_color'] }}">
                            {{ $stats['tds_status'] }}
                        </p>
                    </div>
                </div>

                <!-- Water Level Card -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <div class="w-12 h-12 bg-orange-100 rounded-2xl flex items-center justify-center">
                                 <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                            </div>
                            <span class="text-slate-400 text-xs font-black uppercase tracking-[0.2em]">Air</span>
                        </div>
                        <p class="text-4xl font-black text-slate-800 mb-4">{{ number_format($stats['latest_water'], 0) }}%</p>
                    </div>

                    <div class="px-4 py-3 rounded-2xl text-center {{ str_contains($stats['water_color'], 'green') ? 'bg-green-50' : (str_contains($stats['water_color'], 'orange') ? 'bg-orange-50' : 'bg-red-50') }}">
                        <p class="text-sm font-black uppercase tracking-widest {{ $stats['water_color'] }}">
                            {{ $stats['water_status'] }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <h3 class="text-lg font-bold text-slate-700 mb-6 px-2">Menu Navigasi Cepat</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <a href="{{ route('admin.control') }}" class="group bg-green-600 p-8 rounded-3xl shadow-xl shadow-green-100 hover:bg-green-700 transition transform hover:-translate-y-1">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center group-hover:rotate-12 transition">
                             <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        </div>
                        <div class="text-white">
                            <h4 class="text-xl font-bold">Kontrol Sistem</h4>
                            <p class="text-white/70 text-sm">Pompa, Lampu, Nutrisi</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.sales') }}" class="group bg-blue-600 p-8 rounded-3xl shadow-xl shadow-blue-100 hover:bg-blue-700 transition transform hover:-translate-y-1">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center group-hover:rotate-12 transition">
                             <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </div>
                        <div class="text-white">
                            <h4 class="text-xl font-bold">Kelola Dagang</h4>
                            <p class="text-white/70 text-sm">Produk & Transaksi</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.reports') }}" class="group bg-purple-600 p-8 rounded-3xl shadow-xl shadow-purple-100 hover:bg-purple-700 transition transform hover:-translate-y-1">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center group-hover:rotate-12 transition">
                             <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <div class="text-white">
                            <h4 class="text-xl font-bold">Laporan</h4>
                            <p class="text-white/70 text-sm">Keuangan & Analitik</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
