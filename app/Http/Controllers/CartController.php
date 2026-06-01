<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\BouquetProduct;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // ================= INDEX =================
    public function index()
    {
        // HAPUS CART YANG PRODUKNYA SUDAH TIDAK ADA
        Cart::where('user_id', Auth::id())
            ->whereDoesntHave('product')
            ->delete();

        // AMBIL CART VALID
        $cart = Cart::with('product')
            ->where('user_id', Auth::id())
            ->whereHas('product')
            ->get();

        // HITUNG TOTAL
        $total = $cart->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('cart.index', compact('cart', 'total'));
    }

    // ================= ADD =================
    public function add(Request $request, $id)
    {
        // CEK PRODUK
        $product = BouquetProduct::find($id);

        if (!$product) {
            return back()->with('error', 'Produk tidak ditemukan');
        }

        // CEK CART
        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->first();

        if ($cart) {

            // JIKA SUDAH ADA DI CART
            $cart->quantity += $request->quantity ?? 1;

            // UPDATE REQUEST/CATATAN
           $cart->request = $request->input('request');

            $cart->save();

        } else {

            // CREATE CART BARU
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $id,
                'quantity' => $request->quantity ?? 1,
                'request' => $request->input('request')
            ]);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk ditambahkan ke keranjang');
    }

    // ================= INCREASE =================
    public function increase($id)
    {
        $cart = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // CEK PRODUK MASIH ADA
        if (!$cart->product) {
            $cart->delete();

            return back()->with('error', 'Produk sudah tidak tersedia');
        }

        $cart->quantity += 1;
        $cart->save();

        return back();
    }

    // ================= DECREASE =================
    public function decrease($id)
    {
        $cart = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($cart->quantity > 1) {

            $cart->quantity -= 1;
            $cart->save();

        } else {

            $cart->delete();
        }

        return back();
    }

    // ================= REMOVE =================
    public function remove($id)
    {
        Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return back()->with('success', 'Produk dihapus');
    }

    // ================= CLEAR =================
    public function clear()
    {
        Cart::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Keranjang dikosongkan');
    }

    public function updateRequest(Request $request, $id)
{
    $cart = Cart::findOrFail($id);

    $cart->request = $request->input('request');
    $cart->save();

    return back()->with('success', 'Request berhasil diperbarui');
}
}