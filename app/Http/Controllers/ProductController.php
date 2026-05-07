<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(10);

        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        // validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0|regex:/^[0-9]+$/',
            'stock' => 'required|integer|min:0|regex:/^[0-9]+$/',
            'is_active' => 'boolean'
        ]);

        Product::create($request->all());

        Log::info('Produk berhasil ditambahkan! Product: ' . $request->name);

        // redirect
        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan! Name: ' . $request->name);
    }

    public function edit(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0|regex:/^[0-9]+$/',
            'stock' => 'required|integer|min:0|regex:/^[0-9]+$/',
            'is_active' => 'boolean'
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        $product->update($data);

        Log::info('Produk berhasil diupdate! Product: ' . $request->name);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diupdate! Name: ' . $request->name);
    }

    public function delete(Product $product)
    {
        $product->delete();

        Log::info('Produk berhasil dihapus! Product: ' . $product->name);

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus! Name: ' . $product->name);
    }
}
