<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Payment;
use App\Models\Chat;
use Midtrans\Config;
use Midtrans\Snap;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class OrderController extends Controller
{

    // ================= USER =================

    // LIST PESANAN USER
    public function index()
{
    $orders = Order::where('user_id', Auth::id())
        ->latest()
        ->paginate(10);

    return view('orders.index', compact('orders'));
}


    // ================= CHECKOUT =================
    public function checkout()
    {
        $cart = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $total = $cart->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('orders.checkout', compact('cart', 'total'));
    }


    // ================= STORE ORDER =================
    public function store(Request $request)
    {
        $request->validate([
        'name' => 'required',
        'phone' => 'required|min:10',
        'pickup_date' => 'required|date',
        'payment' => 'required'
    ]);

        // ================= AMBIL CART =================
        $cart = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cart->isEmpty()) {
            return back()->with('error', 'Keranjang kosong');
        }

        // ================= TOTAL =================
        $total = $cart->sum(fn($i) =>
            $i->product->price * $i->quantity
        );


        // ================= CREATE ORDER =================
            $order = new Order();

            $order->invoice = 'INV-' . now()->format('YmdHis') . rand(1000,9999);
            $order->user_id = Auth::id();
            $order->name = $request->name;
            $order->phone = $request->phone;

            $order->pickup_date = $request->pickup_date;

            $order->address = 'Ambil di toko';
            $order->total_price = $total;
            $order->status = 'pending';

            $order->save();

        // ================= CREATE PAYMENT =================
        Payment::create([

            'order_id' => $order->id,

            'payment_method' => $request->payment,

            'payment_status' => 'pending',
        ]);


        // ================= SIMPAN ITEM =================
        foreach ($cart as $item) {

            OrderItem::create([

                'order_id' => $order->id,

                'product_id' => $item->product_id,

                'quantity' => $item->quantity,

                'price' => $item->product->price,

                'request' => $item->request

            ]);


            // ================= UPDATE STOK =================
            $product = $item->product;

            if ($product) {

                $product->stock -= $item->quantity;

                $product->save();
            }
        }


        // ================= HAPUS CART =================
        Cart::where('user_id', Auth::id())->delete();


        /*
        |--------------------------------------------------------------------------
        | COD
        |--------------------------------------------------------------------------
        */

        if ($request->payment == 'COD') {

            return redirect()
                ->route('pelanggan.orders')
                ->with('success', 'Pesanan COD berhasil dibuat');
        }


        /*
        |--------------------------------------------------------------------------
        | PAYMENT GATEWAY
        |--------------------------------------------------------------------------
        */

        Config::$serverKey = config('midtrans.serverKey');
        Config::$isProduction = config('midtrans.isProduction');
        Config::$isSanitized = config('midtrans.isSanitized');
        Config::$is3ds = config('midtrans.is3ds');


        // ================= TRANSACTION =================
        $params = [

            'transaction_details' => [
                'order_id' => (string) $order->invoice,
                'gross_amount' => (int) $order->total_price,
            ],

            'customer_details' => [
                'first_name' => $order->name,
                'phone' => $order->phone,
            ],

        ];


        if (!$order->invoice) {
            dd('Invoice kosong', $order);
        }

        // ================= SNAP TOKEN =================
        $snapToken = Snap::getSnapToken($params);

        // ================= SIMPAN TOKEN =================
        $order->snap_token = $snapToken;
        $order->save();


        // ================= PAYMENT PAGE =================
        return view('orders.payment', compact(
            'snapToken',
            'order'
        ));
    }


    // ================= DETAIL PESANAN =================
    public function show($id)
    {
        $order = Order::with([
            'items.product',
            'payment'
        ])
        ->where('user_id', Auth::id())
        ->findOrFail($id);

        return view('orders.show', compact('order'));
    }


    // ================= BATALKAN PESANAN =================
    public function destroy($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->findOrFail($id);

        $order->delete();

        return redirect()->route('pelanggan.orders')
            ->with('success', 'Pesanan dibatalkan');
    }


    // ================= ADMIN =================

    // DATA PEMBAYARAN
    public function payments()
{
    $orders = Order::with([
        'user',
        'payment'
    ])
    ->where('status', 'selesai')
    ->latest()
    ->paginate(10);

    $totalOrder = Order::count();

    $totalRevenue = Order::whereIn('status', [
        'paid',
        'selesai'
    ])->sum('total_price');

    $pending = Order::where('status', 'pending')->count();

    $success = Order::whereIn('status', [
        'paid',
        'selesai'
    ])->count();

    return view('admin.payments.index', compact(
        'orders',
        'totalOrder',
        'totalRevenue',
        'pending',
        'success'
    ));
}


    // ================= COD SUCCESS =================
    public function codSuccess($id)
    {
        $order = Order::findOrFail($id);

        // UPDATE STATUS ORDER
        $order->status = 'selesai';
        $order->save();

        // UPDATE STATUS PAYMENT
        if ($order->payment) {

            $order->payment->payment_status = 'paid';
            $order->payment->save();
        }

        return redirect()->back()
            ->with('success', 'Pembayaran COD berhasil diselesaikan');
    }


    // ================= DETAIL PEMBAYARAN =================
    public function showPayment($id)
    {
        $order = Order::with([
            'user',
            'payment',
            'items.product.category'
        ])->findOrFail($id);

        return view('admin.payments.show', compact('order'));
    }


    // ================= UPDATE STATUS =================
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $order->status = $request->status;

        $order->save();

        return back()->with('success', 'Status pesanan berhasil diperbarui');
    }


    // ================= LAPORAN =================
    public function report()
    {
        $orders = Order::with([
            'user',
            'payment',
            'items.product.category'
        ])->latest()->get();

        $total = $orders->sum('total_price');

        return view('admin.report.index', compact(
            'orders',
            'total'
        ));
    }


    // ================= DOWNLOAD PDF =================
    public function downloadReport()
    {
        $orders = Order::with([
            'user',
            'payment',
            'items.product.category'
        ])->latest()->get();

        $total = $orders->sum('total_price');

        $pdf = Pdf::loadView(
            'admin.report.pdf',
            compact('orders', 'total')
        );

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('laporan-bulanan-missky.pdf');
    }


    // ================= WHATSAPP ADMIN/KARYAWAN =================
    public function whatsapp($id)
{
    $order = Order::with([
        'items.product',
        'payment'
    ])->findOrFail($id);

    $message = "🌸 MISSKY FLORIST 🌸\n\n";

    $message .= "Halo Kak 👋\n\n";

    $message .= "Pesanan Anda sedang diproses ✅\n\n";

    $message .= "📄 Invoice : {$order->invoice}\n";

    $message .= "👤 Nama : {$order->name}\n\n";

    $message .= "📦 Detail Pesanan\n";

    foreach ($order->items as $item) {

        $message .= "━━━━━━━━━━━━━━\n";

        $message .= "• {$item->product->name}\n";

        $message .= "Qty : {$item->quantity}\n";

        $message .= "Subtotal : Rp "
            . number_format(
                $item->price * $item->quantity,
                0,
                ',',
                '.'
            );

        $message .= "\n";

        $message .= "Request : "
            . ($item->request ?: '-');

        $message .= "\n\n";
    }

    $message .= "━━━━━━━━━━━━━━\n";

    $message .= "💰 Total : Rp "
        . number_format(
            $order->total_price,
            0,
            ',',
            '.'
        );

    $message .= "\n";

    $message .= "💳 Pembayaran : "
        . ($order->payment->payment_method ?? '-');

    $message .= "\n";

    $message .= "📌 Status : "
        . strtoupper($order->status);

    $message .= "\n\n";

    $message .= "Terima kasih telah berbelanja di Missky Florist 💖";

    $phone = '62' . ltrim($order->phone, '0');

    $response = Http::withHeaders([
        'Authorization' => config('services.fonnte.token')
    ])->post(
        'https://api.fonnte.com/send',
        [
            'target'  => $phone,
            'message' => $message
        ]
    );

    if ($response->successful()) {

        $order->update([
            'is_contacted' => true
        ]);

        return back()->with(
            'success',
            'Pesan WhatsApp berhasil dikirim'
        );
    }

    return back()->with(
        'error',
        'Gagal mengirim WhatsApp'
    );
}
}