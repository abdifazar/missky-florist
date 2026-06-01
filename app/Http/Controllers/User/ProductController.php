<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BouquetProduct;
use App\Models\Order;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
{
    $categories = Category::all();

    $products = BouquetProduct::query();

    // FILTER KATEGORI
    if ($request->category) {
        $products->where('category_id', $request->category);
    }

    // SEARCH PRODUK
    if ($request->search) {
        $products->where('name', 'like', '%' . $request->search . '%');
    }

    // AMBIL DATA
    $products = $products->latest()->get();

    return view('products.index', compact('products', 'categories'));
}

    public function home()
{
    $latestProducts = \App\Models\BouquetProduct::latest()
        ->take(6)
        ->get();

    $totalProduk = \App\Models\BouquetProduct::count();

    $totalPesanan = \App\Models\Order::count();

    $totalPelanggan = \App\Models\User::where('role', 'user')->count();

    return view('home', compact(
        'latestProducts',
        'totalProduk',
        'totalPesanan',
        'totalPelanggan'
    ));
}

public function show($slug)
{
    $product = \App\Models\BouquetProduct::where('slug', $slug)->firstOrFail();

    return view('products.show', compact('product'));
}
}