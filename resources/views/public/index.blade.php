@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<!-- Full-Width Hero Section with Background Image -->
<div class="relative bg-slate-900 rounded-[3rem] overflow-hidden shadow-2xl mb-16 h-[500px] md:h-[600px] flex items-center">
    <!-- Background HD Image -->
    <div class="absolute inset-0 z-0">
        <img 
            src="https://images.unsplash.com/photo-1558449028-b53a39d100fc?q=80&w=1600&auto=format&fit=crop" 
            alt="Hydroponic Background" 
            class="w-full h-full object-cover opacity-60 scale-105"
        >
        <!-- Sophisticated Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-green-950/90 via-green-900/60 to-transparent"></div>
    </div>

    <!-- Hero Content -->
    <div class="relative z-10 px-8 md:px-20 max-w-4xl w-full">
        <!-- Badge: Smaller and cleaner on mobile -->
        <div class="inline-flex items-center space-x-2 bg-green-500/20 backdrop-blur-md border border-green-400/30 px-3 py-1.5 md:px-4 md:py-2 rounded-full mb-6 md:mb-8">
            <span class="w-1.5 h-1.5 md:w-2 md:h-2 rounded-full bg-green-400 animate-pulse"></span>
            <span class="text-green-100 text-[9px] md:text-xs font-black uppercase tracking-[0.15em] md:tracking-widest">Inovasi Pertanian Inklusif</span>
        </div>
        
        <!-- Title: Left aligned, optimized line height -->
        <h1 class="text-[2.6rem] md:text-7xl font-black text-white leading-[1.05] mb-6 md:mb-8 tracking-tighter">
            Tanam Sayur <br/> 
            Lebih <span class="text-green-400">Mudah</span> <br class="md:hidden"/> 
            & <span class="text-green-400">Pintar</span>
        </h1>
        
        <!-- Description: Adjusted width and opacity -->
        <p class="text-green-50/70 text-base md:text-2xl font-medium mb-10 leading-relaxed max-w-[280px] md:max-w-2xl">
            Monitor sistem hidroponik otomatis dengan teknologi IoT yang ramah disabilitas.
        </p>
        
        <!-- Buttons: Full width on mobile, side-by-side on desktop -->
        <div class="flex flex-col md:flex-row space-y-3 md:space-y-0 md:space-x-6 w-full md:w-auto">
            <a href="{{ route('tutorial') }}" class="w-full md:w-auto px-10 py-4 md:py-5 bg-green-600 text-white font-black uppercase tracking-[0.2em] rounded-2xl shadow-xl shadow-green-900/30 hover:bg-green-700 transition transform active:scale-95 text-center text-xs md:text-base">
                Mulai Belajar
            </a>
            <a href="{{ route('plant-status') }}" class="w-full md:w-auto px-10 py-4 md:py-5 bg-white/10 backdrop-blur-md border border-white/20 text-white font-black uppercase tracking-[0.2em] rounded-2xl hover:bg-white/20 transition transform active:scale-95 text-center text-xs md:text-base">
                Cek Status
            </a>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
    <div class="bg-white p-10 rounded-[2.5rem] shadow-xl border border-slate-100 hover:shadow-2xl transition group">
        <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mb-8 text-green-600 group-hover:rotate-6 transition">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
        </div>
        <h2 class="text-2xl font-black text-slate-800 mb-4 tracking-tight">Video Isyarat</h2>
        <p class="text-slate-500 mb-8 font-medium leading-relaxed">Tutorial menanam lengkap dengan penjelasan bahasa isyarat untuk kemudahan akses bagi siswa istimewa.</p>
        <a href="{{ route('tutorial') }}" class="text-green-600 font-black inline-flex items-center hover:translate-x-2 transition uppercase tracking-widest text-xs">
            Lihat Video <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>
    </div>

    <div class="bg-white p-10 rounded-[2.5rem] shadow-xl border border-slate-100 hover:shadow-2xl transition group">
        <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-8 text-blue-600 group-hover:rotate-6 transition">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
        </div>
        <h2 class="text-2xl font-black text-slate-800 mb-4 tracking-tight">Panduan Sistem</h2>
        <p class="text-slate-500 mb-8 font-medium leading-relaxed">Informasi teknis mendalam mengenai cara kerja sistem hidroponik pintar dan pemeliharaan alat.</p>
        <a href="{{ route('guide') }}" class="text-blue-600 font-black inline-flex items-center hover:translate-x-2 transition uppercase tracking-widest text-xs">
            Baca Panduan <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>
    </div>

    <div class="bg-white p-10 rounded-[2.5rem] shadow-xl border border-slate-100 hover:shadow-2xl transition group">
        <div class="w-16 h-16 bg-yellow-100 rounded-2xl flex items-center justify-center mb-8 text-yellow-600 group-hover:rotate-6 transition">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2m0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
        </div>
        <h2 class="text-2xl font-black text-slate-800 mb-4 tracking-tight">Status Kebun</h2>
        <p class="text-slate-500 mb-8 font-medium leading-relaxed">Pantau kesehatan tanaman harian secara publik untuk transparansi dan edukasi seluruh siswa.</p>
        <a href="{{ route('plant-status') }}" class="text-yellow-600 font-black inline-flex items-center hover:translate-x-2 transition uppercase tracking-widest text-xs">
            Cek Kondisi <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>
    </div>
</div>
@endsection
