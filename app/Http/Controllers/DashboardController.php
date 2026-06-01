<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BouquetProduct;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // TOTAL PRODUK
        $totalProduk = BouquetProduct::count();

        // TOTAL USER
        $totalUser = User::count();

        // TOTAL ORDER
        $totalOrder = Order::count();

        // TOTAL PENDAPATAN
        $totalPendapatan = Order::whereIn('status', [
            'paid',
            'selesai'
        ])->sum('total_price');



        // =========================
        // DATA GRAFIK ORDER HARIAN
        // =========================
        $chartOrders = Order::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'ASC')
            ->get();

        $labels = $chartOrders->pluck('tanggal');

        $data = $chartOrders->pluck('total');



        return view('admin.dashboard', compact(
            'totalProduk',
            'totalUser',
            'totalOrder',
            'totalPendapatan',
            'labels',
            'data'
        ));
        
    }
    
}

