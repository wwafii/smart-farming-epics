@extends('layouts.public')

@section('title', 'Tutorial Video')

@section('content')
<div class="bg-white p-8 md:p-12 rounded-[3rem] shadow-xl border border-green-50 mb-12">
    <div class="flex items-center mb-10 md:mb-12">
        <div class="w-12 h-12 md:w-16 md:h-16 bg-green-600 rounded-xl md:rounded-2xl flex-shrink-0 flex items-center justify-center mr-4 md:mr-6 shadow-xl shadow-green-200">
            <svg class="w-6 h-6 md:w-8 md:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
            </svg>
        </div>
        <div>
            <h1 class="text-2xl md:text-4xl font-black text-gray-900 tracking-tight">Tutorial Hidroponik</h1>
            <p class="text-slate-500 text-xs md:text-base font-medium mt-1">Klik video untuk menonton layar besar.</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @forelse($tutorials as $tutorial)
            <div 
                onclick="openVideoModal('{{ $tutorial->video_url }}', '{{ $tutorial->title }}')"
                class="group cursor-pointer bg-slate-50 rounded-[2.5rem] overflow-hidden border border-slate-100 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2"
            >
                <div class="aspect-video bg-slate-900 relative flex items-center justify-center overflow-hidden">
                    <!-- Thumbnail Placeholder with Play Icon -->
                    <img src="https://img.youtube.com/vi/{{ Str::afterLast($tutorial->video_url, '/') }}/0.jpg" class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:scale-110 transition-transform duration-700" alt="thumbnail">
                    <div class="relative z-10 w-16 h-16 bg-green-600 rounded-full flex items-center justify-center shadow-2xl group-hover:scale-125 transition-transform duration-500">
                        <svg class="w-8 h-8 text-white ml-1" fill="currentColor" viewBox="0 0 20 20"><path d="M4.5 3.5v13L16.5 10l-12-6.5z"/></svg>
                    </div>
                </div>
                <div class="p-8">
                    <h2 class="text-xl font-black text-gray-800 group-hover:text-green-600 transition-colors mb-2 leading-tight">{{ $tutorial->title }}</h2>
                    <p class="text-slate-500 text-sm leading-relaxed line-clamp-2 font-medium">{{ $tutorial->description }}</p>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center">
                <p class="text-slate-400 font-bold italic">Belum ada tutorial tersedia.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- LARGE VIDEO MODAL (70-80% Screen) -->
<div id="videoModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 md:p-10">
    <!-- Backdrop -->
    <div onclick="closeVideoModal()" class="absolute inset-0 bg-slate-900/95 backdrop-blur-sm cursor-pointer"></div>
    
    <!-- Modal Content -->
    <div class="relative w-full md:max-w-5xl h-auto aspect-video bg-black md:rounded-[2rem] overflow-hidden shadow-2xl shadow-green-500/10 transform transition-all duration-500 scale-95 opacity-0" id="modalBox">
        <button onclick="closeVideoModal()" class="absolute top-4 right-4 md:top-6 md:right-6 z-50 p-2 md:p-3 bg-white/10 hover:bg-white/20 text-white rounded-full backdrop-blur-md transition">
            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        
        <iframe 
            id="modalIframe"
            class="w-full h-full" 
            src="" 
            frameborder="0" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
            allowfullscreen>
        </iframe>

        <div class="absolute bottom-0 inset-x-0 p-8 bg-gradient-to-t from-black/80 to-transparent hidden md:block">
            <h3 id="modalTitle" class="text-white text-2xl font-black tracking-tight"></h3>
        </div>
    </div>
</div>

<script>
    function openVideoModal(url, title) {
        const modal = document.getElementById('videoModal');
        const modalBox = document.getElementById('modalBox');
        const iframe = document.getElementById('modalIframe');
        const titleEl = document.getElementById('modalTitle');

        iframe.src = url + "?autoplay=1&rel=0";
        titleEl.innerText = title;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        setTimeout(() => {
            modalBox.classList.remove('scale-95', 'opacity-0');
            modalBox.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeVideoModal() {
        const modal = document.getElementById('videoModal');
        const modalBox = document.getElementById('modalBox');
        const iframe = document.getElementById('modalIframe');

        modalBox.classList.remove('scale-100', 'opacity-100');
        modalBox.classList.add('scale-95', 'opacity-0');
        
        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            iframe.src = "";
        }, 300);
    }
</script>
@endsection
