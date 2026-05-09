<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return response()->json($products);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang bisa menambah produk.');
        }

        // Periksa apakah input berbentuk Array Multidimensi (Bulk Insert)
        // Indikasi: index '0' ada dan tipe datanya array
        if (is_array($request->all()) && isset($request->all()[0]) && is_array($request->all()[0])) {
            $validatedData = $request->validate([
                '*' => 'required|array',
                '*.name' => 'required|string|max:100',
                '*.description' => 'nullable|string',
                '*.price' => 'required|numeric|min:0',
                '*.stock' => 'required|integer|min:0',
            ]);

            $products = collect($validatedData)->map(function ($item) {
                return Product::create($item);
            });

            return response()->json($products, 201);
        }

        // Single Insert Standar
        $validatedData = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB Max
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $validatedData['image'] = $path;
        }

        $product = Product::create($validatedData);

        return response()->json($product, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        if ($request->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang bisa mengedit produk.');
        }

        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('products', 'public');
            $validatedData['image'] = $path;
        }

        $product->update($validatedData);

        return response()->json($product);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Product $product)
    {
        if ($request->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang bisa menghapus produk.');
        }

        // Delete image if exists
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return response()->json(null, 204);
    }

    /**
     * Tampilkan gambar produk.
     */
    public function showImage($filename)
    {
        $path = 'products/' . $filename;
        if (!Storage::disk('public')->exists($path)) {
            return response()->json(['message' => 'Image not found'], 404);
        }
        return Storage::disk('public')->response($path);
    }
}
