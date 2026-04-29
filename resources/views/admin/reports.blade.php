<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-green-800 leading-tight">
                {{ __('Laporan Keuangan & Analitik') }}
            </h2>
            <a href="{{ route('admin.reports.export') }}" class="px-6 py-2.5 bg-green-600 text-white text-sm font-bold rounded-2xl shadow-xl shadow-green-200 hover:bg-green-700 transition flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Ekspor PDF
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-green-900/5 border border-green-50 flex items-center space-x-6">
                    <div class="w-16 h-16 bg-green-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-green-200">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] mb-1">Total Pendapatan</h3>
                        <p class="text-2xl font-black text-slate-800 tracking-tight">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-blue-900/5 border border-blue-50 flex items-center space-x-6">
                    <div class="w-16 h-16 bg-blue-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] mb-1">Total Transaksi</h3>
                        <p class="text-2xl font-black text-slate-800 tracking-tight">{{ $salesCount }} <span class="text-sm font-medium text-slate-400">Pesanan</span></p>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[2rem] shadow-xl shadow-orange-900/5 border border-orange-50 flex items-center space-x-6">
                    <div class="w-16 h-16 bg-orange-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-orange-200">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] mb-1">Avg. Per Transaksi</h3>
                        <p class="text-2xl font-black text-slate-800 tracking-tight">
                            Rp {{ number_format($salesCount > 0 ? $totalSales / $salesCount : 0, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Monthly Summary -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-100">
                    <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Laporan Bulanan
                    </h3>
                    <div class="space-y-4">
                        @foreach($monthlySales as $report)
                        <div class="flex items-center justify-between p-5 bg-slate-50 rounded-2xl hover:bg-green-50 transition border border-transparent hover:border-green-100">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-white rounded-xl shadow-sm flex flex-col items-center justify-center border border-slate-100">
                                    <span class="text-[10px] font-black uppercase text-slate-400 leading-none">{{ Carbon\Carbon::create()->month($report->month)->format('M') }}</span>
                                    <span class="text-sm font-black text-slate-700">{{ $report->year }}</span>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ $report->total_transactions }} Transaksi</p>
                                    <p class="text-lg font-black text-slate-800">Rp {{ number_format($report->total_revenue, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <div class="text-green-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Product Summary -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-100">
                    <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        Performa Produk
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Produk</th>
                                    <th class="px-4 py-3 text-center text-[10px] font-black text-slate-400 uppercase tracking-widest">Terjual</th>
                                    <th class="px-4 py-3 text-right text-[10px] font-black text-slate-400 uppercase tracking-widest">Revenue</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($salesByProduct as $item)
                                <tr class="hover:bg-blue-50/30 transition">
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <p class="text-sm font-bold text-slate-700">{{ $item->product->name }}</p>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-center">
                                        <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-xs font-bold rounded-lg">{{ $item->total_qty }} Unit</span>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-right">
                                        <p class="text-sm font-black text-blue-600">Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</p>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="bg-white p-10 rounded-[2.5rem] shadow-xl border border-slate-100">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-black text-slate-800 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                        Tren Penjualan (30 Hari Terakhir)
                    </h3>
                    <span class="px-4 py-2 bg-green-100 text-green-700 text-xs font-black uppercase tracking-widest rounded-full">Real-time Data</span>
                </div>
                <div class="h-[400px]">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        const labels = @json($dailySales->pluck('date'));
        const data = @json($dailySales->pluck('total'));

        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(16, 185, 129, 0.4)');
        gradient.addColorStop(1, 'rgba(16, 185, 129, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels.map(d => {
                    const date = new Date(d);
                    return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
                }),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: data,
                    borderColor: '#10b981',
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#10b981',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        titleFont: { size: 14, weight: 'bold' },
                        bodyFont: { size: 14 },
                        callbacks: {
                            label: function(context) {
                                return ' Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [8, 8], color: '#f1f5f9', drawBorder: false },
                        ticks: { 
                            color: '#94a3b8', 
                            font: { size: 11, weight: 'bold' },
                            callback: function(value) {
                                return 'Rp ' + (value / 1000) + 'k';
                            }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94a3b8', font: { size: 11, weight: 'bold' } }
                    }
                }
            }
        });
    </script>
</x-app-layout>
