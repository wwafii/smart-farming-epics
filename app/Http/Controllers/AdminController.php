<?php

namespace App\Http\Controllers;

use App\Models\SensorData;
use App\Models\User;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $latest = SensorData::latest()->first();
        
        $ph = $latest->ph ?? 0;
        $temp = $latest->temperature ?? 0;
        $tds = $latest->tds ?? 0;
        $water = $latest->water_level ?? 0;

        $stats = [
            'latest_ph' => $ph,
            'ph_status' => ($ph >= 5.5 && $ph <= 6.5) ? 'Optimal' : (($ph < 5.5) ? 'Terlalu Asam' : 'Terlalu Basa'),
            'ph_color' => ($ph >= 5.5 && $ph <= 6.5) ? 'text-green-600' : 'text-red-600',
            
            'latest_temp' => $temp,
            'temp_status' => ($temp >= 20 && $temp <= 28) ? 'Ideal' : (($temp < 20) ? 'Terlalu Dingin' : 'Terlalu Panas'),
            'temp_color' => ($temp >= 20 && $temp <= 28) ? 'text-blue-600' : 'text-red-600',
            
            'latest_tds' => $tds,
            'tds_status' => ($tds >= 800 && $tds <= 1200) ? 'Nutrisi Cukup' : (($tds < 800) ? 'Kurang Nutrisi' : 'Nutrisi Berlebih'),
            'tds_color' => ($tds >= 800 && $tds <= 1200) ? 'text-purple-600' : 'text-red-600',
            
            'latest_water' => $water,
            'water_status' => ($water > 70) ? 'Penuh' : (($water > 30) ? 'Cukup' : 'Kritis (Isi Ulang)'),
            'water_color' => ($water > 70) ? 'text-green-600' : (($water > 30) ? 'text-orange-600' : 'text-red-600'),
            
            'total_products' => Product::count(),
            'total_sales' => Sale::sum('total_price'),
        ];
        return view('admin.dashboard', compact('stats'));
    }

    public function sensors()
    {
        $data = SensorData::latest()->take(20)->get();
        return view('admin.sensors', compact('data'));
    }

    public function control()
    {
        return view('admin.control');
    }

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function products()
    {
        $products = Product::all();
        return view('admin.products', compact('products'));
    }

    public function sales()
    {
        $sales = Sale::with('product')->latest()->get();
        $products = Product::all();
        return view('admin.sales', compact('sales', 'products'));
    }

    public function storeSale(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'sale_date' => 'required|date',
        ]);

        $product = Product::findOrFail($request->product_id);
        
        Sale::create([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'total_price' => $product->price * $request->quantity,
            'sale_date' => $request->sale_date,
        ]);

        // Optional: Reduce stock
        if ($product->stock >= $request->quantity) {
            $product->decrement('stock', $request->quantity);
        }

        return redirect()->back()->with('success', 'Penjualan berhasil dicatat.');
    }

    public function exportMonthlyReport()
    {
        $sales = Sale::with('product')
            ->where('sale_date', '>=', now()->subMonth())
            ->orderBy('sale_date', 'desc')
            ->get();

        $totalRevenue = $sales->sum('total_price');
        $totalTransactions = $sales->count();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.pdf', compact('sales', 'totalRevenue', 'totalTransactions'));
        return $pdf->download('laporan-penjualan-' . now()->format('Y-m') . '.pdf');
    }

    public function reports()
    {
        $totalSales = Sale::sum('total_price');
        $salesCount = Sale::count();
        $salesByProduct = Sale::selectRaw('product_id, sum(quantity) as total_qty, sum(total_price) as total_revenue')
            ->groupBy('product_id')
            ->with('product')
            ->get();
            
        // Data for Chart (Last 30 days)
        $dailySales = Sale::selectRaw('DATE(sale_date) as date, sum(total_price) as total')
            ->where('sale_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Monthly Reports (Compatible with MySQL & SQLite)
        if (config('database.default') === 'mysql') {
            $monthlySales = Sale::selectRaw('YEAR(sale_date) as year, MONTH(sale_date) as month, sum(total_price) as total_revenue, count(*) as total_transactions')
                ->groupBy('year', 'month')
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->get();
        } else {
            $monthlySales = Sale::selectRaw("strftime('%Y', sale_date) as year, strftime('%m', sale_date) as month, sum(total_price) as total_revenue, count(*) as total_transactions")
                ->groupBy('year', 'month')
                ->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->get();
        }

        return view('admin.reports', compact('totalSales', 'salesCount', 'salesByProduct', 'dailySales', 'monthlySales'));
    }
}
