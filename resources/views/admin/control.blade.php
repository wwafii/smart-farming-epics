<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-green-800 leading-tight">
            {{ __('Kontrol Perangkat Real-time') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-10 rounded-3xl shadow-xl border border-slate-100">
                <div class="flex items-center space-x-4 mb-10">
                    <div class="w-2 h-8 bg-green-500 rounded-full"></div>
                    <h3 class="text-xl font-extrabold text-slate-800">Panel Kendali Manual</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <!-- Water Pump -->
                    <div class="relative overflow-hidden group bg-slate-50 p-10 rounded-[3rem] border-2 border-transparent hover:border-green-500/20 transition-all duration-500">
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-24 h-24 bg-white rounded-[2rem] flex items-center justify-center mb-8 shadow-xl shadow-slate-200/50 group-hover:scale-110 transition-transform duration-500">
                                <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <h4 class="text-2xl font-black text-slate-800 mb-6 tracking-tight">Pompa Air</h4>
                            
                            <label class="relative inline-flex items-center cursor-pointer scale-125">
                                <input type="checkbox" class="sr-only peer" checked>
                                <div class="w-16 h-8 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-1 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-600"></div>
                            </label>
                            
                            <div class="mt-8 flex items-center space-x-2">
                                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                <span class="text-xs font-black uppercase tracking-[0.2em] text-green-600">System Online</span>
                            </div>
                        </div>
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-green-500/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                    </div>

                    <!-- Nutrients -->
                    <div class="relative overflow-hidden group bg-slate-50 p-10 rounded-[3rem] border-2 border-transparent hover:border-yellow-500/20 transition-all duration-500">
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-24 h-24 bg-white rounded-[2rem] flex items-center justify-center mb-8 shadow-xl shadow-slate-200/50 group-hover:scale-110 transition-transform duration-500">
                                <svg class="w-12 h-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.054.585l-1.835 1.835a2 2 0 01-3.162-2.261l1.117-2.793a2 2 0 00-.012-1.424L.265 8.76a2 2 0 012.353-2.654l3.162.79a2 2 0 001.424-.012l2.793-1.117a2 2 0 012.261 3.162l-1.835 1.835z"></path>
                                </svg>
                            </div>
                            <h4 class="text-2xl font-black text-slate-800 mb-6 tracking-tight">Nutrisi AB</h4>
                            
                            <label class="relative inline-flex items-center cursor-pointer scale-125">
                                <input type="checkbox" class="sr-only peer">
                                <div class="w-16 h-8 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-1 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-yellow-500"></div>
                            </label>

                            <div class="mt-8 flex items-center space-x-2">
                                <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                                <span class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">Standby Mode</span>
                            </div>
                        </div>
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-yellow-500/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                    </div>

                    <!-- Grow Light -->
                    <div class="relative overflow-hidden group bg-slate-50 p-10 rounded-[3rem] border-2 border-transparent hover:border-blue-500/20 transition-all duration-500">
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-24 h-24 bg-white rounded-[2rem] flex items-center justify-center mb-8 shadow-xl shadow-slate-200/50 group-hover:scale-110 transition-transform duration-500">
                                <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                            <h4 class="text-2xl font-black text-slate-800 mb-6 tracking-tight">Grow Light</h4>
                            
                            <label class="relative inline-flex items-center cursor-pointer scale-125">
                                <input type="checkbox" class="sr-only peer" checked>
                                <div class="w-16 h-8 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-1 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>

                            <div class="mt-8 flex items-center space-x-2">
                                <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                                <span class="text-xs font-black uppercase tracking-[0.2em] text-blue-600">Auto Optimized</span>
                            </div>
                        </div>
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-blue-500/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
