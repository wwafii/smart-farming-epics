<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - HydroAssist</title>
    <style>
        @page { margin: 0.8cm; }
        body { 
            font-family: 'Helvetica', sans-serif; 
            color: #334155; 
            line-height: 1.4;
            margin: 0;
        }
        
        .header { 
            padding-bottom: 20px; 
            margin-bottom: 25px;
            border-bottom: 2px solid #f1f5f9;
        }
        
        .logo-section { float: left; width: 60%; }
        .meta-info { float: right; width: 35%; text-align: right; }
        
        /* The Correct Drop-Leaf Logo Icon */
        .logo-container {
            float: left;
            width: 45px;
            height: 45px;
            margin-right: 12px;
        }
        .brand-text-wrapper {
            float: left;
            margin-top: 4px;
        }
        .brand-name {
            font-size: 26px;
            font-weight: bold;
            color: #1e293b;
            margin: 0;
            line-height: 1;
        }
        .brand-accent { color: #059669; }
        .brand-tagline {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #94a3b8;
            font-weight: bold;
            display: block;
            margin-top: 4px;
        }

        .report-label { 
            font-size: 14px; 
            font-weight: bold; 
            color: #059669;
            margin: 0;
            text-transform: uppercase;
        }
        .report-period { font-size: 9px; color: #64748b; margin-top: 5px; }
        .clear { clear: both; }

        /* Summary Table - Forced Full Width with 33.33% split */
        .summary-table {
            width: 100%;
            margin-bottom: 35px;
            border-collapse: separate;
            border-spacing: 15px 0;
            table-layout: fixed; /* Ensures 33.33% is strictly followed */
            margin-left: -15px;
        }
        .summary-card {
            width: 33.33%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 18px;
            text-align: left;
            vertical-align: middle;
        }
        .label { 
            font-size: 11px; 
            font-weight: 900; 
            text-transform: uppercase; 
            color: #475569; 
            margin-bottom: 5px;
            display: block;
        }
        .value { 
            font-size: 18px; 
            font-weight: bold; 
            color: #1e293b; 
        }
        .value-accent { color: #059669; }

        /* Data Table */
        h3 { 
            font-size: 14px; 
            color: #1e293b; 
            margin-bottom: 12px; 
            padding-left: 10px;
            border-left: 4px solid #059669;
        }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th { 
            background-color: #f8fafc; 
            color: #64748b; 
            font-weight: bold; 
            text-transform: uppercase; 
            font-size: 9px; 
            padding: 12px 10px;
            text-align: left;
            border-bottom: 2px solid #e2e8f0;
        }
        .data-table td { 
            padding: 12px 10px; 
            font-size: 11px; 
            border-bottom: 1px solid #f1f5f9;
        }
        .row-even { background-color: #fafafa; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        
        .total-row td { 
            border-top: 2px solid #059669; 
            padding-top: 15px;
            font-size: 14px;
            color: #1e293b;
        }

        .footer { 
            position: fixed; 
            bottom: 20px; 
            width: 100%; 
            text-align: center; 
            font-size: 9px; 
            color: #cbd5e1;
            border-top: 1px solid #f1f5f9;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-section">
            <div class="logo-container">
                <!-- Correct Logo Icon (Drop-Leaf) from /login and /admin/dashboard -->
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 22C12 22 22 22 22 12C22 7 19 4 19 4L17 6C17 6 20 8 20 12C20 17 12 17 12 17V22Z" fill="#b4e3d5" />
                    <path d="M12 2C12 2 6 8.5 6 13.5C6 16.8137 8.68629 19.5 12 19.5C15.3137 19.5 18 16.8137 18 13.5C18 8.5 12 2 12 2ZM12 17C10.3431 17 9 15.6569 9 14C9 12.3431 10.3431 11 12 11C13.6569 11 15 12.3431 15 14C15 15.6569 13.6569 17 12 17Z" fill="#059669" />
                </svg>
            </div>
            <div class="brand-text-wrapper">
                <p class="brand-name">Hydro<span class="brand-accent">Assist</span></p>
                <span class="brand-tagline">Smart Farming Inklusif</span>
            </div>
        </div>
        <div class="meta-info">
            <p class="report-label">LAPORAN PENJUALAN</p>
            <p class="report-period">Dicetak: {{ now()->translatedFormat('d F Y, H:i') }}</p>
        </div>
        <div class="clear"></div>
    </div>

    <!-- Summary Table Melebar 100% dengan 33.33% per kotak -->
    <table class="summary-table">
        <tr>
            <td class="summary-card">
                <span class="label">Total Transaksi</span>
                <span class="value">{{ $totalTransactions }}</span>
            </td>
            <td class="summary-card">
                <span class="label">Total Pendapatan</span>
                <span class="value value-accent">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
            </td>
            <td class="summary-card">
                <span class="label">Rata-Rata</span>
                <span class="value">Rp {{ number_format($totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0, 0, ',', '.') }}</span>
            </td>
        </tr>
    </table>

    <h3>Rincian Transaksi Sebulan Terakhir</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th width="15%">Tanggal</th>
                <th width="45%">Nama Produk</th>
                <th width="15%">Jumlah</th>
                <th width="25%" class="text-right">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $index => $sale)
            <tr class="{{ $index % 2 == 0 ? '' : 'row-even' }}">
                <td>{{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y') }}</td>
                <td class="font-bold">{{ $sale->product->name }}</td>
                <td>{{ $sale->quantity }} Unit</td>
                <td class="text-right font-bold">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3" class="text-right font-bold">TOTAL KESELURUHAN</td>
                <td class="text-right font-bold" style="color: #059669;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} HydroAssist • Inclusive Excellence in Smart Farming
    </div>
</body>
</html>