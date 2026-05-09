<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * Store a newly created order. (Checkout)
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'shipping_address' => 'required|string|max:500',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            throw ValidationException::withMessages([
                'quantity' => ['Stok tidak mencukupi. Stok tersisa: ' . $product->stock],
            ]);
        }

        // Kalkulasi harga total
        $total_price = $product->price * $request->quantity;

        // Kurangi Stok Secara Otomatis
        $product->stock -= $request->quantity;
        $product->save();

        // Buat Pesanan
        $order = Order::create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'shipping_address' => $request->shipping_address,
            'status' => 'pending',
            'total_price' => $total_price,
        ]);

        return response()->json($order, 201);
    }

    /**
     * Display the specified user's orders.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            // Admin can see all orders
            return response()->json(Order::with('product', 'user')->get());
        }

        // Buyer can only see their own orders
        return response()->json(Order::with('product')->where('user_id', $user->id)->get());
    }
}
