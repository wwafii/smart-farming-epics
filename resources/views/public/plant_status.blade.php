@extends('layouts.public')

@section('title', 'Status Sistem')

@section('content')
<div class="mb-12">
    <div class="flex items-center mb-12">
        <div class="w-16 h-16 bg-green-600 rounded-2xl flex items-center justify-center mr-6 shadow-xl shadow-green-200">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
        </div>
        <div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">Sistem Real-time</h1>
            <p class="text-gray-500 mt-1">Kondisi lingkungan hidroponik saat ini.</p>
        </div>
    </div>
    
    <!-- Real-time Parameters Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
        <!-- pH Card -->
        <div class="bg-white p-8 rounded-[2rem] shadow-xl border border-green-50 group hover:bg-green-600 transition-all duration-300">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-white/20 transition-colors">
                <svg class="w-6 h-6 text-green-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
            </div>
            <h3 class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] mb-1 group-hover:text-green-100 transition-colors">Kadar pH</h3>
            <p class="text-4xl font-black text-slate-800 group-hover:text-white transition-colors">{{ number_format($latestData->ph ?? 0, 1) }}</p>
            <p class="text-green-600 text-xs mt-4 font-bold group-hover:text-green-200 transition-colors italic">Optimal (5.5 - 6.5)</p>
        </div>

        <!-- Nutrisi Card -->
        <div class="bg-white p-8 rounded-[2rem] shadow-xl border border-purple-50 group hover:bg-purple-600 transition-all duration-300">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-white/20 transition-colors">
                <svg class="w-6 h-6 text-purple-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <h3 class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] mb-1 group-hover:text-purple-100 transition-colors">Nutrisi (TDS)</h3>
            <p class="text-4xl font-black text-slate-800 group-hover:text-white transition-colors">{{ number_format($latestData->tds ?? 0, 0) }} <span class="text-lg">PPM</span></p>
            <p class="text-purple-600 text-xs mt-4 font-bold group-hover:text-purple-200 transition-colors italic">Kecukupan Nutrisi</p>
        </div>

        <!-- Suhu Card -->
        <div class="bg-white p-8 rounded-[2rem] shadow-xl border border-blue-50 group hover:bg-blue-600 transition-all duration-300">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-white/20 transition-colors">
                <svg class="w-6 h-6 text-blue-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
            <h3 class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] mb-1 group-hover:text-blue-100 transition-colors">Suhu Air</h3>
            <p class="text-4xl font-black text-slate-800 group-hover:text-white transition-colors">{{ number_format($latestData->temperature ?? 0, 1) }}°C</p>
            <p class="text-blue-600 text-xs mt-4 font-bold group-hover:text-blue-200 transition-colors italic">Suhu Ideal</p>
        </div>

        <!-- Water Level Card -->
        <div class="bg-white p-8 rounded-[2rem] shadow-xl border border-orange-50 group hover:bg-orange-600 transition-all duration-300">
            <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mb-6 group-hover:bg-white/20 transition-colors">
                <svg class="w-6 h-6 text-orange-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
            </div>
            <h3 class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] mb-1 group-hover:text-orange-100 transition-colors">Water Level</h3>
            <p class="text-4xl font-black text-slate-800 group-hover:text-white transition-colors">{{ number_format($latestData->water_level ?? 0, 0) }}%</p>
            <p class="text-orange-600 text-xs mt-4 font-bold group-hover:text-orange-200 transition-colors italic">Kapasitas Tandon</p>
        </div>
    </div>

    <!-- Health Plant Status -->
    <h2 class="text-2xl font-black text-gray-800 mb-8">Kesehatan Tanaman</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($plantStatuses as $status)
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-lg hover:shadow-2xl transition-all group">
                <div class="flex justify-between items-start mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">{{ $status->plant_name }}</h2>
                    <div class="px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest
                        {{ $status->status == 'Sehat' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $status->status }}
                    </div>
                </div>
                
                <div class="mb-6">
                    <div class="flex justify-between text-xs font-bold text-gray-400 mb-2 uppercase tracking-tight">
                        <span>Vitalitas</span>
                        <span>{{ $status->status == 'Sehat' ? '95%' : '60%' }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="rounded-full h-2 transition-all duration-1000 {{ $status->status == 'Sehat' ? 'bg-green-500 w-[95%]' : 'bg-red-500 w-[60%]' }}"></div>
                    </div>
                </div>

                <p class="text-gray-600 text-sm leading-relaxed">{{ $status->description }}</p>
                
                <div class="mt-8 pt-6 border-t border-gray-100 flex items-center text-xs text-gray-400 font-medium italic">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Terakhir diperbarui: {{ $status->updated_at->diffForHumans() }}
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center">
                <p class="text-gray-500">Data status tanaman tidak ditemukan.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
