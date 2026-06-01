<?php

namespace App\Http\Controllers;

use App\Models\BouquetProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;

class BouquetProductController extends Controller
{
    // ================== INDEX ==================
    public function index(Request $request)
{
    $categories = Category::all();

    $products = BouquetProduct::when($request->category, function ($query) use ($request) {
        $query->where('category_id', $request->category);
    })->latest()->get();

    return view('products.index', compact('products', 'categories'));
}

    // ================== CREATE ==================
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // ================== STORE ==================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 🔥 SLUG UNIK
        $slug = Str::slug($request->name);
        $count = BouquetProduct::where('slug', 'like', "$slug%")->count();
        $validated['slug'] = $count ? $slug . '-' . ($count + 1) : $slug;

        $validated['is_active'] = true;

        // upload gambar
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        BouquetProduct::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil disimpan!');
    }

    // ================== SHOW ==================
    public function show(BouquetProduct $product)
    {
        return view('admin.products.show', compact('product'));
    }

    // ================== EDIT ==================
    public function edit(BouquetProduct $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // ================== UPDATE ==================
    public function update(Request $request, BouquetProduct $product)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 🔥 SLUG UNIK (kecuali produk sendiri)
        $slug = Str::slug($request->name);
        $count = BouquetProduct::where('slug', 'like', "$slug%")
            ->where('id', '!=', $product->id)
            ->count();

        $validated['slug'] = $count ? $slug . '-' . ($count + 1) : $slug;

        // upload gambar baru
        if ($request->hasFile('image')) {

            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    // ================== DELETE ==================
    public function destroy(BouquetProduct $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    // ================== USER VIEW ==================
    public function userIndex()
    {
        $products = BouquetProduct::where('is_active', true)->latest()->get();
        return view('home', compact('products'));
    }
}