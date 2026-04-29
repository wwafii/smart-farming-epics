<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-green-800 leading-tight">
            {{ __('Manajemen Penjualan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 shadow-sm rounded-r-lg">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Form Input Penjualan -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-[1.5rem] border border-green-100">
                        <div class="p-8">
                            <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Catat Penjualan
                            </h3>
                            
                            <form action="{{ route('admin.sales.store') }}" method="POST" class="space-y-5">
                                @csrf
                                <div>
                                    <label for="product_id" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Pilih Produk</label>
                                    <select name="product_id" id="product_id" class="w-full border-slate-200 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 transition" required>
                                        <option value="">-- Pilih Produk --</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}">{{ $product->name }} (Rp {{ number_format($product->price, 0, ',', '.') }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="quantity" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Jumlah (Kg/Ikat/Pack)</label>
                                    <input type="number" name="quantity" id="quantity" min="1" class="w-full border-slate-200 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 transition" required>
                                </div>

                                <div>
                                    <label for="sale_date" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Tanggal Penjualan</label>
                                    <input type="date" name="sale_date" id="sale_date" value="{{ date('Y-m-d') }}" class="w-full border-slate-200 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 transition" required>
                                </div>

                                <button type="submit" class="w-full py-4 bg-green-600 hover:bg-green-700 text-white font-black uppercase tracking-widest rounded-xl shadow-lg shadow-green-100 transition transform hover:-translate-y-1">
                                    Simpan Penjualan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Penjualan -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-[1.5rem] border border-slate-100">
                        <div class="p-8">
                            <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                Riwayat Transaksi
                            </h3>

                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-slate-100">
                                    <thead>
                                        <tr>
                                            <th class="px-6 py-4 bg-slate-50 text-left text-xs font-black text-slate-500 uppercase tracking-[0.2em]">Tanggal</th>
                                            <th class="px-6 py-4 bg-slate-50 text-left text-xs font-black text-slate-500 uppercase tracking-[0.2em]">Produk</th>
                                            <th class="px-6 py-4 bg-slate-50 text-left text-xs font-black text-slate-500 uppercase tracking-[0.2em]">Jumlah</th>
                                            <th class="px-6 py-4 bg-slate-50 text-left text-xs font-black text-slate-500 uppercase tracking-[0.2em]">Total Harga</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-slate-50">
                                        @forelse($sales as $sale)
                                        <tr class="hover:bg-green-50/30 transition">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-600">
                                                {{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">
                                                    {{ $sale->product->name }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-700">
                                                {{ $sale->quantity }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-black text-green-600">
                                                Rp {{ number_format($sale->total_price, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-10 text-center text-slate-400 font-medium">
                                                Belum ada data penjualan.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
