<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Chat;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    // DASHBOARD
    public function dashboard()
{
    $pending = Order::where('status', 'pending')->count();

    $diproses = Order::where('status', 'diproses')->count();

    $selesai = Order::where('status', 'selesai')->count();

    // BULAN SEKARANG
    $bulan = Carbon::now()->month;
    $tahun = Carbon::now()->year;

    $labels = [];
    $pendingData = [];
    $diprosesData = [];
    $selesaiData = [];

    for ($i = 1; $i <= now()->daysInMonth; $i++) {

        $tanggal = Carbon::create($tahun, $bulan, $i);

        $labels[] = $tanggal->format('d');

        $pendingData[] = Order::whereDate('created_at', $tanggal)
            ->where('status', 'pending')
            ->count();

        $diprosesData[] = Order::whereDate('created_at', $tanggal)
            ->where('status', 'diproses')
            ->count();

        $selesaiData[] = Order::whereDate('created_at', $tanggal)
            ->where('status', 'selesai')
            ->count();

            $chatBaru = Chat::where('is_read_employee', 0)->count();

$totalChat = Chat::count();

$chatTerbaru = Chat::with([
    'user',
    'product',
    'messages'
])
->latest()
->take(5)
->get();
    }

    return view('karyawan.dashboard', compact(
        'pending',
        'diproses',
        'selesai',
        'labels',
        'pendingData',
        'diprosesData',
        'selesaiData',
        'chatBaru',
        'totalChat',
        'chatTerbaru'
    ));
}

    // ================= LIST ORDER =================
public function orders()
{
    $orders = Order::with([
        'items.product',
        'payment'
    ])
    ->whereIn('status', [
        'pending',
        'diproses'
    ])
    ->latest()
    ->paginate(10);

    return view(
        'karyawan.orders.index',
        compact('orders')
    );
}

// ================= RIWAYAT PESANAN =================
public function riwayat(Request $request)
{
    $query = Order::with([
        'items.product',
        'payment'
    ])
    ->where('status', 'selesai');

    // FILTER TANGGAL
    if ($request->filled('tanggal')) {
        $query->whereDate(
            'updated_at',
            $request->tanggal
        );
    }

    // FILTER BULAN
    if ($request->filled('bulan')) {

        $bulan = explode('-', $request->bulan);

        $query->whereYear(
            'updated_at',
            $bulan[0]
        );

        $query->whereMonth(
            'updated_at',
            $bulan[1]
        );
    }

    $orders = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view(
        'karyawan.riwayat.index',
        compact('orders')
    );
}

   // ================= CHAT PELANGGAN =================
public function chat()
{
    $chats = Chat::with([
        'user',
        'product',
        'messages'
    ])
    ->latest()
    ->get();

    return view(
        'karyawan.chat',
        compact('chats')
    );
}

// ================= PROSES PESANAN =================
public function updateStatus(Request $request, $id)
{
    $order = Order::findOrFail($id);

    $order->update([
        'status' => 'diproses'
    ]);

    return back()->with(
        'success',
        'Pesanan berhasil diproses'
    );
}

// ================= SELESAI PESANAN =================
public function selesai(Request $request, $id)
{
    $order = Order::findOrFail($id);

    // wajib isi tunai
    $request->validate([
        'tunai' => 'required|numeric|min:1'
    ]);

    // uang kurang
    if ($request->tunai < $order->total_price) {

        return back()->with(
            'error',
            'Nominal tunai kurang dari total tagihan'
        );
    }

    $order->update([
        'status' => 'selesai'
    ]);

    return back()->with(
        'success',
        'Pesanan berhasil diselesaikan'
    );
}
}