<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        $totalProducts = $products->total();
        $stockAvailable = $products->getCollection()->sum('stock');
        $stockValue = $products->getCollection()->sum(fn ($item) => $item->price * $item->stock);

        return view('products.index', compact('products', 'totalProducts', 'stockAvailable', 'stockValue'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $defaultCategory = Category::firstOrCreate(['name' => 'Umum']);

        Product::create(array_merge($validated, ['category_id' => $defaultCategory->id]));

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambah');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $defaultCategory = Category::firstOrCreate(['name' => 'Umum']);

        $product->update(array_merge($validated, ['category_id' => $defaultCategory->id]));

        return redirect()->route('products.index')->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
    }
}