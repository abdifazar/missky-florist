<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BouquetProduct;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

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

    $products = $products->latest()->get();

    return view('admin.products.index', compact('products', 'categories'));
}

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required',
        'description' => 'nullable',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
        'category_id' => 'required',
        'image' => 'nullable|image',
    ]);

    // ================= SLUG UNIK =================
    $slug = Str::slug($request->name);

    $count = BouquetProduct::where('slug', 'LIKE', "{$slug}%")->count();

    if ($count > 0) {
        $slug = $slug . '-' . ($count + 1);
    }

    $validated['slug'] = $slug;

    // ================= UPLOAD IMAGE =================
    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')
            ->store('products', 'public');
    }

    BouquetProduct::create($validated);

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Produk berhasil ditambahkan');
}

    public function edit(BouquetProduct $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, BouquetProduct $product)
    {
        $validated = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer'
        ]);

        $product->update($validated);

        return redirect()->route('admin.products.index');
    }

    public function destroy(BouquetProduct $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index');
    }

    public function show($id)
{
    $product = BouquetProduct::findOrFail($id);

    return view('admin.products.show', compact('product'));
}
}