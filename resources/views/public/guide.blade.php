@extends('layouts.public')

@section('title', 'Panduan Sistem')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white p-8 md:p-16 rounded-3xl shadow-xl border border-blue-50 mb-12">
        <div class="flex items-center mb-12 justify-center text-center flex-col">
            <div class="w-20 h-20 bg-blue-600 rounded-3xl flex items-center justify-center mb-6 shadow-xl shadow-blue-200">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">Panduan Penggunaan Sistem</h1>
            <p class="text-gray-500 max-w-lg">Segala hal yang perlu Anda ketahui mengenai operasional sistem hidroponik pintar HydroAssist.</p>
        </div>
        
        <div class="space-y-12">
            @forelse($guides as $guide)
                <div class="relative group">
                    <div class="absolute -left-4 top-0 bottom-0 w-1 bg-blue-500 rounded-full group-hover:w-2 transition-all"></div>
                    <div class="pl-8">
                        <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4 group-hover:text-blue-600 transition-colors">{{ $guide->title }}</h2>
                        <div class="text-gray-600 leading-relaxed text-lg prose prose-blue max-w-none">
                            {!! nl2br(e($guide->content)) !!}
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center">
                    <p class="text-gray-500 italic">Belum ada panduan yang diterbitkan.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
